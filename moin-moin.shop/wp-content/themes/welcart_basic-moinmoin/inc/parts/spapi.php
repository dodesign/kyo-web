<?php
/**
 * ============================================================
 * Amazon SP-API 連携  2026-08-16
 *
 * ご注文番号が実在するかを確認し、商品名を取得します。
 * パーツ保証の申請の 73.3% が Amazon なので、ここから対応します。
 *
 * 【設定方法】
 *   wp-config.php に以下の4行を追加してください（値はご自身で貼ってください）。
 *   値は F:\ネットショップ\250406_自動サンキューメール\.env の
 *   LWA_APP_ID / LWA_CLIENT_SECRET / SP_API_REFRESH_TOKEN と同じものです。
 *
 *     define( 'MM_LWA_CLIENT_ID',     '...' );
 *     define( 'MM_LWA_CLIENT_SECRET', '...' );
 *     define( 'MM_LWA_REFRESH_TOKEN', '...' );
 *     define( 'MM_SPAPI_ENDPOINT',    'https://sellingpartnerapi-fe.amazon.com' ); // 日本
 *
 *   ※ 定数が未設定のあいだ、この機能は何もしません（フォームは通常どおり動きます）。
 *   ※ 2023年10月から AWS 署名（SigV4）は不要になり、LWA トークンだけで叩けます。
 * ============================================================
 */

/**
 * SP-API を使える状態かどうか。
 *
 * @return bool
 */
function mm_spapi_is_configured() {
	return defined( 'MM_LWA_CLIENT_ID' )
		&& defined( 'MM_LWA_CLIENT_SECRET' )
		&& defined( 'MM_LWA_REFRESH_TOKEN' )
		&& MM_LWA_CLIENT_ID
		&& MM_LWA_CLIENT_SECRET
		&& MM_LWA_REFRESH_TOKEN;
}

/**
 * LWA アクセストークンを取得する（55分キャッシュ）。
 *
 * @return string|null 取得できなければ null.
 */
function mm_spapi_access_token() {
	if ( ! mm_spapi_is_configured() ) {
		return null;
	}

	$cached = get_transient( 'mm_spapi_access_token' );
	if ( $cached ) {
		return $cached;
	}

	$response = wp_remote_post(
		'https://api.amazon.com/auth/o2/token',
		array(
			'timeout' => 10,
			'headers' => array( 'Content-Type' => 'application/x-www-form-urlencoded' ),
			'body'    => array(
				'grant_type'    => 'refresh_token',
				'refresh_token' => MM_LWA_REFRESH_TOKEN,
				'client_id'     => MM_LWA_CLIENT_ID,
				'client_secret' => MM_LWA_CLIENT_SECRET,
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return null;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || empty( $body['access_token'] ) ) {
		return null;
	}

	set_transient( 'mm_spapi_access_token', $body['access_token'], 55 * MINUTE_IN_SECONDS );

	return $body['access_token'];
}

/**
 * 注文番号から商品を取得する。
 *
 * 戻り値:
 *   array  商品名の配列（実在する）
 *   false  Amazon が「その注文は無い」と答えた
 *   null   判定できなかった（通信エラー・未設定など）→ お客様は止めない
 *
 * @param string $order_id 注文番号.
 * @return array|false|null
 */
function mm_spapi_get_order_items( $order_id ) {
	if ( ! preg_match( '/\A\d{3}-\d{7}-\d{7}\z/', $order_id ) ) {
		return null;
	}

	$cache_key = 'mm_spapi_order_v2_' . md5( $order_id );
	$cached    = get_transient( $cache_key );
	if ( false !== $cached ) {
		return ( 'NOTFOUND' === $cached ) ? false : $cached;
	}

	$token = mm_spapi_access_token();
	if ( ! $token ) {
		return null;
	}

	$endpoint = defined( 'MM_SPAPI_ENDPOINT' ) ? MM_SPAPI_ENDPOINT : 'https://sellingpartnerapi-fe.amazon.com';
	$url      = trailingslashit( $endpoint ) . 'orders/v0/orders/' . rawurlencode( $order_id ) . '/orderItems';

	$response = wp_remote_get(
		$url,
		array(
			'timeout' => 8,
			'headers' => array(
				'x-amz-access-token' => $token,
				'Accept'             => 'application/json',
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return null;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );

	if ( 404 === $code || 400 === $code ) {
		set_transient( $cache_key, 'NOTFOUND', 30 * MINUTE_IN_SECONDS );
		return false;
	}

	if ( 200 !== $code ) {
		return null;
	}

	$body = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $body ) || empty( $body['payload']['OrderItems'] ) ) {
		return null;
	}

	$items = array();
	foreach ( $body['payload']['OrderItems'] as $item ) {
		if ( empty( $item['Title'] ) ) {
			continue;
		}
		$items[] = array(
			'name' => (string) $item['Title'],
			'asin' => isset( $item['ASIN'] ) ? (string) $item['ASIN'] : '',
			'sku'  => isset( $item['SellerSKU'] ) ? (string) $item['SellerSKU'] : '',
		);
	}

	if ( ! $items ) {
		return null;
	}

	set_transient( $cache_key, $items, DAY_IN_SECONDS );

	return $items;
}

/**
 * 同じIPからの短時間の連打を抑える（注文番号の総当たり対策）。
 *
 * @return bool 実行してよければ true.
 */
function mm_spapi_rate_ok() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( '' === $ip ) {
		return true;
	}

	$key   = 'mm_spapi_rl_' . md5( $ip );
	$count = (int) get_transient( $key );

	if ( $count >= 5 ) {
		return false;
	}

	set_transient( $key, $count + 1, MINUTE_IN_SECONDS );

	return true;
}

/**
 * ============================================================
 * ご注文番号の実在チェック（Amazon）  2026-08-16
 *
 * 形式チェックを通ったあと、Amazon に実在する注文かを確認します。
 * 通信エラーや未設定のときは「判定しない」＝お客様は止めません。
 * ============================================================
 */

if ( class_exists( 'MW_WP_Form_Abstract_Validation_Rule' ) ) {

	/**
	 * Amazon の注文番号が実在するかを確認するルール
	 */
	class MM_Validation_Rule_Order_Exists extends MW_WP_Form_Abstract_Validation_Rule {

		/**
		 * バリデーションルール名
		 *
		 * @var string
		 */
		protected $name = 'mm_order_exists';

		/**
		 * 検証処理。実在しないと確定した場合のみエラーメッセージを返す。
		 *
		 * @param string $name    フィールド名.
		 * @param array  $options オプション.
		 * @return string
		 */
		public function rule( $name, array $options = array() ) {
			if ( ! function_exists( 'mm_spapi_is_configured' ) || ! mm_spapi_is_configured() ) {
				return;
			}

			$shop = $this->Data->get( 'shop' );
			if ( is_array( $shop ) ) {
				$shop = reset( $shop );
			}
			if ( 'Amazon' !== trim( (string) $shop ) ) {
				return;
			}

			$value = $this->Data->get( $name );
			if ( class_exists( 'MWF_Functions' ) && MWF_Functions::is_empty( $value ) ) {
				return;
			}

			$order_id = mm_normalize_order_no( $value );
			if ( ! preg_match( '/\A\d{3}-\d{7}-\d{7}\z/', $order_id ) ) {
				return;
			}

			if ( ! mm_spapi_rate_ok() ) {
				return;
			}

			$items = mm_spapi_get_order_items( $order_id );

			if ( false === $items ) {
				return 'このご注文番号が確認できませんでした。番号をもう一度お確かめください。お間違いないようでしたら、ご購入店舗で「その他・覚えていない」をお選びのうえ、そのままお送りください。';
			}

			if ( is_array( $items ) && $items ) {
				$names = array();
				foreach ( $items as $item ) {
					$names[] = $item['name'];
				}
				$this->Data->set( 'mm_amazon_items', implode( ' / ', $names ) );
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
			new MM_Validation_Rule_Order_Exists();
		}
	);

	add_filter(
		'mwform_validation_mw-wp-form-215',
		function ( $Validation, $data ) {
			$Validation->set_rule( 'no', 'mm_order_exists' );
			return $Validation;
		},
		20,
		2
	);
}
