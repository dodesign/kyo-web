<?php
/**
 * ============================================================
 * 楽天 受注API 連携  2026-08-16
 *
 * ご注文番号が実在するかを確認し、商品名とSKUを取得します。
 * Amazon と違いトークン交換が不要で、Base64 のヘッダ1個で叩けます。
 *
 * 【設定方法】wp-config.php に2行追加してください。
 *   値は .env の RAKUTEN_SERVICE_SECRET / RAKUTEN_LICENSE_KEY と同じです。
 *
 *     define( 'MM_RAKUTEN_SERVICE_SECRET', '...' );
 *     define( 'MM_RAKUTEN_LICENSE_KEY',    '...' );
 *
 *   ※ ライセンスキーには有効期限があります。切れてもフォームは止まりません
 *      （判定できないときは通す設計）。
 * ============================================================
 */

/**
 * 楽天APIを使える状態かどうか。
 *
 * @return bool
 */
function mm_rakuten_is_configured() {
	return defined( 'MM_RAKUTEN_SERVICE_SECRET' )
		&& defined( 'MM_RAKUTEN_LICENSE_KEY' )
		&& MM_RAKUTEN_SERVICE_SECRET
		&& MM_RAKUTEN_LICENSE_KEY;
}

/**
 * 注文番号から商品を取得する。
 *
 * 戻り値:
 *   array  商品の配列（[ 'name' => 商品名, 'sku' => SKU ]）
 *   false  楽天が「その注文は無い」と答えた
 *   null   判定できなかった → お客様は止めない
 *
 * @param string $order_number 注文番号.
 * @return array|false|null
 */
function mm_rakuten_get_order_items( $order_number ) {
	if ( ! mm_rakuten_is_configured() ) {
		return null;
	}

	$cache_key = 'mm_rakuten_order_v2_' . md5( $order_number );
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return ( 'NOTFOUND' === $cached ) ? false : $cached;
	}

	$auth = base64_encode( MM_RAKUTEN_SERVICE_SECRET . ':' . MM_RAKUTEN_LICENSE_KEY );

	$response = wp_remote_post(
		'https://api.rms.rakuten.co.jp/es/2.0/order/getOrder/',
		array(
			'timeout' => 8,
			'headers' => array(
				'Authorization' => 'ESA ' . $auth,
				'Content-Type'  => 'application/json; charset=utf-8',
			),
			'body'    => wp_json_encode(
				array(
					'orderNumberList' => array( $order_number ),
					'version'         => 9,
				)
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return null;
	}

	if ( 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return null;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) ) {
		return null;
	}

	if ( empty( $body['OrderModelList'] ) ) {
		$message_type = isset( $body['MessageModelList'][0]['messageType'] ) ? $body['MessageModelList'][0]['messageType'] : '';
		if ( 'ERROR' === $message_type ) {
			set_transient( $cache_key, 'NOTFOUND', 30 * MINUTE_IN_SECONDS );
			return false;
		}
		return null;
	}

	$items = array();
	foreach ( $body['OrderModelList'] as $order ) {
		if ( empty( $order['PackageModelList'] ) ) {
			continue;
		}
		foreach ( $order['PackageModelList'] as $package ) {
			if ( empty( $package['ItemModelList'] ) ) {
				continue;
			}
			foreach ( $package['ItemModelList'] as $item ) {
				$sku = '';
				if ( ! empty( $item['itemNumber'] ) && $item['itemNumber'] !== ( isset( $item['manageNumber'] ) ? $item['manageNumber'] : '' ) ) {
					$sku = (string) $item['itemNumber'];
				} elseif ( ! empty( $item['manageNumber'] ) ) {
					$sku = (string) $item['manageNumber'];
				}

				$items[] = array(
					'url'  => ! empty( $item['manageNumber'] ) ? 'https://item.rakuten.co.jp/moin-moin/' . rawurlencode( (string) $item['manageNumber'] ) . '/' : '',
					'name' => isset( $item['itemName'] ) ? (string) $item['itemName'] : '',
					'sku'  => $sku,
				);
			}
		}
	}

	if ( ! $items ) {
		return null;
	}

	set_transient( $cache_key, $items, DAY_IN_SECONDS );

	return $items;
}

if ( class_exists( 'MW_WP_Form_Abstract_Validation_Rule' ) ) {

	/**
	 * 楽天の注文番号が実在するかを確認するルール
	 */
	class MM_Validation_Rule_Rakuten_Order_Exists extends MW_WP_Form_Abstract_Validation_Rule {

		/**
		 * バリデーションルール名
		 *
		 * @var string
		 */
		protected $name = 'mm_rakuten_order_exists';

		/**
		 * 検証処理。実在しないと確定した場合のみエラーメッセージを返す。
		 *
		 * @param string $name    フィールド名.
		 * @param array  $options オプション.
		 * @return string
		 */
		public function rule( $name, array $options = array() ) {
			if ( ! function_exists( 'mm_rakuten_is_configured' ) || ! mm_rakuten_is_configured() ) {
				return;
			}

			$shop = $this->Data->get( 'shop' );
			if ( is_array( $shop ) ) {
				$shop = reset( $shop );
			}
			if ( '楽天市場' !== trim( (string) $shop ) ) {
				return;
			}

			$value = $this->Data->get( $name );
			if ( class_exists( 'MWF_Functions' ) && MWF_Functions::is_empty( $value ) ) {
				return;
			}

			$order_number = mm_normalize_order_no( $value );
			if ( ! preg_match( '/\A\d{6}-\d{8}-\d{6,12}\z/', $order_number ) ) {
				return;
			}

			if ( function_exists( 'mm_spapi_rate_ok' ) && ! mm_spapi_rate_ok() ) {
				return;
			}

			$items = mm_rakuten_get_order_items( $order_number );

			if ( false === $items ) {
				return 'このご注文番号が確認できませんでした。番号をもう一度お確かめください。お間違いないようでしたら、ご購入店舗で「その他・覚えていない」をお選びのうえ、そのままお送りください。';
			}

			if ( is_array( $items ) && $items ) {
				$names = array();
				$skus  = array();
				foreach ( $items as $item ) {
					if ( '' !== $item['name'] ) {
						$names[] = $item['name'];
					}
					if ( '' !== $item['sku'] ) {
						$skus[] = $item['sku'];
					}
				}
				$this->Data->set( 'mm_rakuten_items', implode( ' / ', $names ) );
				$this->Data->set( 'mm_rakuten_skus', implode( ' / ', $skus ) );
			}

			return;
		}

		/**
		 * 管理画面には出さない。
		 *
		 * @param int   $key   ID.
		 * @param array $value 値.
		 */
		public function admin( $key, $value ) {
			return;
		}
	}

	add_action(
		'init',
		function () {
			new MM_Validation_Rule_Rakuten_Order_Exists();
		}
	);

	add_filter(
		'mwform_validation_mw-wp-form-215',
		function ( $Validation, $data ) {
			$Validation->set_rule( 'no', 'mm_rakuten_order_exists' );
			return $Validation;
		},
		30,
		2
	);
}
