<?php
/**
 * パーツ保証 申請フォーム（/parts/）の裏側。
 *   もとは別の WordPress（/dh-parts/・MW WP Form 215・子テーマ moinmoin-child）。項目とメールの書式をそのまま移した。
 *   管理者あてメール（parts@）の書式は、あとの自動処理（入口GAS v3 → シート「パーツ」）が読んでいる。1文字も変えないこと。
 *   Amazon・楽天の照会に使う鍵は写さない。同じサーバーの dh-parts/wp-config.php にある MM_* 定数を、その場で読む。
 *   inc/parts/ の3本（spapi.php・rakuten.php・lookup.php）は moinmoin-child からの写し（中身は変えていない）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* 鍵を dh-parts 側の設定ファイルから読む（値は表示しない・保存しない） */
function moinmoin_parts_load_keys() {
	/* 先に、公式サイト側に預けた鍵（08_パーツ保証の鍵を送る.py が送る。Amazon は半年ごとに変わるため）を使う */
	$saved = get_option( 'moinmoin_parts_keys' );
	if ( is_array( $saved ) ) {
		foreach ( $saved as $name => $value ) {
			if ( 0 === strpos( $name, 'MM_' ) && '' !== $value && ! defined( $name ) ) {
				define( $name, $value );
			}
		}
	}
	$file = ABSPATH . 'dh-parts/wp-config.php';
	if ( ! is_readable( $file ) ) {
		return;
	}
	$src = (string) file_get_contents( $file ); // phpcs:ignore
	foreach ( array( 'MM_LWA_CLIENT_ID', 'MM_LWA_CLIENT_SECRET', 'MM_LWA_REFRESH_TOKEN', 'MM_SPAPI_ENDPOINT', 'MM_RAKUTEN_SERVICE_SECRET', 'MM_RAKUTEN_LICENSE_KEY' ) as $name ) {
		if ( defined( $name ) ) {
			continue;
		}
		if ( preg_match( '/^\s*define\(\s*[\'"]' . $name . '[\'"]\s*,\s*([\'"])(.*?)\1\s*\)\s*;/m', $src, $m ) ) {
			define( $name, $m[2] );
		}
	}
}
moinmoin_parts_load_keys();

if ( ! function_exists( 'mm_order_no_rules' ) ) {
	function mm_order_no_rules() {
		return array(
			'Amazon'             => array( 'pattern' => '/\A\d{3}-\d{7}-\d{7}\z/', 'example' => '123-4567891-2345678' ),
			'楽天市場'           => array( 'pattern' => '/\A\d{6}-\d{8}-\d{6,12}\z/', 'example' => '404477-20260815-0123456789' ),
			'Yahoo!ショッピング' => array( 'pattern' => '/\A[0-9a-z][0-9a-z_-]*-\d{7,9}\z/', 'example' => 'moin-moin-12345678' ),
			'Qoo10'              => array( 'pattern' => '/\A\d{8,12}\z/', 'example' => '1200803750' ),
		);
	}
}
if ( ! function_exists( 'mm_normalize_order_no' ) ) {
	function mm_normalize_order_no( $value ) {
		$value = (string) $value;
		if ( function_exists( 'mb_convert_kana' ) ) {
			$value = mb_convert_kana( $value, 'as', 'UTF-8' );
		}
		$value = preg_replace( '/[\p{Z}\s]/u', '', $value );
		$value = str_replace( array( "\xe2\x80\x90", "\xe2\x80\x91", "\xe2\x80\x92", "\xe2\x80\x93", "\xe2\x80\x94", "\xe3\x83\xbc", "\xef\xbc\x8d", "\xe2\x88\x92" ), '-', $value );
		$value = preg_replace( '/_\d+\z/', '', $value );
		return strtolower( $value );
	}
}

require_once get_stylesheet_directory() . '/inc/parts/spapi.php';
require_once get_stylesheet_directory() . '/inc/parts/rakuten.php';
require_once get_stylesheet_directory() . '/inc/parts/lookup.php';
/* 動きをつけるスクリプトは、フォームのページ（page-parts.php）でだけ出す */
remove_action( 'wp_footer', 'mm_lookup_inline_script', 20 );

/* ページを1回だけ作る */
add_action(
	'init',
	function () {
		if ( get_option( 'moinmoin_parts_page_made' ) ) {
			return;
		}
		if ( ! get_page_by_path( 'parts' ) ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => 'parts', 'post_title' => 'パーツ保証 申請フォーム', 'post_content' => '' ) );
		}
		update_option( 'moinmoin_parts_page_made', 1 );
	},
	30
);

/* 送信 */
function moinmoin_parts_send() {
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success();
	}
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'mm_parts' ) ) {
		wp_send_json_error( array( 'message' => 'ページを開いてから時間が経ちました。お手数ですが、ページを読み込み直してからもう一度お送りください。' ) );
	}
	$key = 'mm_parts_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' ); // phpcs:ignore
	$cnt = (int) get_transient( $key );
	if ( $cnt >= 5 ) {
		wp_send_json_error( array( 'message' => '続けて送信されています。少し時間をおいてからお試しください。' ) );
	}

	$line = function ( $k ) {
		return trim( sanitize_text_field( isset( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : '' ) ); // phpcs:ignore
	};
	$area = function ( $k ) {
		return trim( sanitize_textarea_field( isset( $_POST[ $k ] ) ? wp_unslash( $_POST[ $k ] ) : '' ) ); // phpcs:ignore
	};
	$types = array();
	foreach ( (array) ( isset( $_POST['type'] ) ? wp_unslash( $_POST['type'] ) : array() ) as $t ) { // phpcs:ignore
		if ( in_array( $t, array( 'パーツ保証', 'パーツ購入', 'その他' ), true ) ) {
			$types[] = $t;
		}
	}
	$shops = array( 'Amazon', '楽天市場', 'Yahoo!ショッピング', 'Qoo10', '上記以外・贈り物でいただいた' );
	$shop  = $line( 'shop' );
	$no    = $line( 'no' );
	$d     = array(
		'type'               => implode( ',', $types ),
		'shop'               => $shop,
		'no'                 => $no,
		'product-name'       => $area( 'product-name' ),
		'product-parts-name' => $area( 'product-parts-name' ),
		'your-name'          => $line( 'your-name' ),
		'mail'               => sanitize_email( isset( $_POST['mail'] ) ? wp_unslash( $_POST['mail'] ) : '' ), // phpcs:ignore
		'zip'                => $line( 'zip' ),
		'address'            => $area( 'address' ),
		'address2'           => $line( 'address2' ),
		'buy-when'           => $line( 'buy-when' ),
		'buy-how'            => $line( 'buy-how' ),
		'sku'                => $line( 'sku' ),
	);

	$e     = array();
	$rules = mm_order_no_rules();
	if ( ! $types ) {
		$e['type'] = '選択してください';
	}
	if ( ! in_array( $shop, $shops, true ) ) {
		$e['shop'] = 'ご購入いただいた店舗をお選びください';
	}
	if ( '' === $no ) {
		$e['no'] = 'ご注文番号を入力してください。';
	} elseif ( isset( $rules[ $shop ] ) ) {
		$norm = mm_normalize_order_no( $no );
		if ( ! preg_match( $rules[ $shop ]['pattern'], $norm ) ) {
			$e['no'] = sprintf( '%s のご注文番号の形式と異なるようです。もう一度ご確認ください（例：%s）。お探しになっても見つからない場合は、ご購入店舗で「上記以外・贈り物でいただいた」をお選びください。', $shop, $rules[ $shop ]['example'] );
		} elseif ( mm_spapi_rate_ok() ) {
			/* 実在の確認。はっきり「無い」と返ったときだけ止める（通信エラーや鍵切れは通す） */
			$found = null;
			if ( 'Amazon' === $shop && mm_spapi_is_configured() ) {
				$found = mm_spapi_get_order_items( $norm );
			} elseif ( '楽天市場' === $shop && mm_rakuten_is_configured() ) {
				$found = mm_rakuten_get_order_items( $norm );
			}
			if ( false === $found ) {
				$e['no'] = 'このご注文番号が確認できませんでした。番号をもう一度お確かめください。お間違いないようでしたら、ご購入店舗で「上記以外・贈り物でいただいた」をお選びのうえお送りください。';
			}
		}
	} elseif ( '' !== $shop && '' === $d['buy-when'] ) {
		$e['buy-when'] = 'ご購入時期をご記入ください。「2025年3月ごろ」のように、おおよそで結構です。';
	}
	if ( '' === $d['product-parts-name'] ) {
		$e['product-parts-name'] = 'パーツ番号と数量をご記入ください。';
	}
	if ( '' === $d['your-name'] ) {
		$e['your-name'] = 'お名前をご記入ください。';
	}
	if ( ! is_email( $d['mail'] ) ) {
		$e['mail'] = 'メールアドレスをご確認ください。';
	}
	if ( '' === $d['zip'] ) {
		$e['zip'] = '郵便番号をご入力ください。';
	}
	if ( '' === $d['address'] ) {
		$e['address'] = 'ご住所をご入力ください。';
	}
	if ( '' === $d['address2'] ) {
		$e['address2'] = '番地・建物名をご入力ください。番地が抜けているとお届けできません。';
	}

	/* お写真（2枚まで・1枚10MBまで・画像だけ）。添付の名前は今までと同じ「img1-元の名前」 */
	$files = array();
	$dir   = trailingslashit( get_temp_dir() ) . 'mmparts-' . wp_generate_password( 12, false );
	foreach ( array( 'img1', 'img2' ) as $k ) {
		if ( empty( $_FILES[ $k ]['tmp_name'] ) || ! is_uploaded_file( $_FILES[ $k ]['tmp_name'] ) ) { // phpcs:ignore
			continue;
		}
		$f    = $_FILES[ $k ]; // phpcs:ignore
		$type = wp_check_filetype( $f['name'], array( 'jpg|jpeg|jpe' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif', 'webp' => 'image/webp', 'heic' => 'image/heic', 'heif' => 'image/heif' ) );
		if ( ! $type['ext'] ) {
			$e['img'] = 'お写真は、画像ファイル（JPEG・PNG・HEIC など）をお選びください。';
			continue;
		}
		if ( $f['size'] > 10 * MB_IN_BYTES ) {
			$e['img'] = 'お写真は、1枚 10MB までにしてください。';
			continue;
		}
		$files[ $k ] = $f;
	}
	if ( $e ) {
		wp_send_json_error( array( 'message' => '入力内容をご確認ください。', 'errors' => $e ) );
	}
	set_transient( $key, $cnt + 1, 10 * MINUTE_IN_SECONDS );

	$attach = array();
	if ( $files && wp_mkdir_p( $dir ) ) {
		foreach ( $files as $k => $f ) {
			$to = $dir . '/' . $k . '-' . sanitize_file_name( $f['name'] );
			if ( move_uploaded_file( $f['tmp_name'], $to ) ) {
				$attach[] = $to;
			}
		}
	}

	/* 管理者あて。書式は入口GAS v3 が読むので、今までと同じ（行末の空白も同じ） */
	$admin = "種別：{$d['type']} \nご購入店舗：{$d['shop']} \nご注文番号：{$d['no']} \n商品名：{$d['product-name']} \nパーツ番号と数量：\n\n{$d['product-parts-name']} \n\n■発送先\n〒{$d['zip']} \n{$d['address']} {$d['address2']} \n{$d['your-name']}  様 \n\nメールアドレス：{$d['mail']}\nご購入時期：{$d['buy-when']} \nご購入の経緯：{$d['buy-how']}\nSKU：{$d['sku']} ";
	$to    = 'parts@moin-moin.shop';
	$subj  = 'パーツ保証 ' . $d['your-name'] . '  様';
	/* 動作確認：管理者がログインして、お名前に「テスト」を入れて送ったときは、自動処理に拾われない件名で info@ に送る */
	$test = current_user_can( 'manage_options' ) && false !== mb_strpos( $d['your-name'], 'テスト' );
	if ( $test ) {
		$to   = 'info@moin-moin.shop';
		$subj = '【動作確認】新フォームの申請（自動処理には入りません）';
	}
	$from_admin = function ( $n ) use ( $d ) {
		return $d['your-name'] . '  様';
	};
	$from_addr = function () {
		return 'parts@moin-moin.shop';
	};
	add_filter( 'wp_mail_from', $from_addr, 99 );
	add_filter( 'wp_mail_from_name', $from_admin, 99 );
	$ok = wp_mail( $to, $subj, $admin, array( 'Reply-To: ' . $d['mail'] ), $attach );
	remove_filter( 'wp_mail_from_name', $from_admin, 99 );

	foreach ( $attach as $a ) {
		@unlink( $a ); // phpcs:ignore
	}
	if ( $attach ) {
		@rmdir( $dir ); // phpcs:ignore
	}
	if ( ! $ok ) {
		remove_filter( 'wp_mail_from', $from_addr, 99 );
		wp_send_json_error( array( 'message' => '送信できませんでした。お手数ですが、parts@moin-moin.shop までメールでご連絡ください。' ) );
	}

	/* お客様あての自動返信（文面は今までと同じ） */
	$reply = "{$d['your-name']} 様\n\nこのたびはご不便をおかけし、申し訳ございません。\nパーツ保証のお申し込みを承りました。\n\n内容を確認のうえ、2営業日以内に、担当より発送予定日をご連絡いたします。\n（土日祝を除く／営業時間 平日11:00〜18:00）\n\nパーツ代・送料はいただきません。\n作り進めるうちに他にも足りないものが見つかったときは、\nそのときまとめてお知らせください。一度でお届けできます。\n\n\n■ お待ちいただくあいだに\n\nパーツが届くまで、手を止めていただく必要はありません。\nドールハウスは、組み立ての順番を入れ替えられるところがたくさんあります。\n\n　・家具や小物を先に仕上げておく\n　・壁紙や床を貼っておく\n　・塗装やパーツの色づけを済ませておく\n　・接着したパーツをしっかり乾かしておく\n\n先に進めておくと、パーツが届いたその日に、続きから組み立てられます。\nどうぞ、できるところから進めてお待ちください。\n\n\n===================\nご申請内容\n\n種別：{$d['type']}\nご購入店舗：{$d['shop']}\nご注文番号：{$d['no']}\n商品名：{$d['product-name']}\nパーツ番号と数量：\n{$d['product-parts-name']}\n\nお届け先：\n〒{$d['zip']}\n{$d['address']} {$d['address2']}\n{$d['your-name']} 様\n===================\n\n\n追加でお伝えいただくことがございましたら、\nこのメールにそのままご返信ください。";
	$from_shop = function () {
		return 'ドールハウスと雑貨のお店 moin moin（モイン モイン）';
	};
	add_filter( 'wp_mail_from_name', $from_shop, 99 );
	wp_mail( $d['mail'], '【moin moin】パーツ保証のお申し込みを承りました', $reply, array( 'Reply-To: parts@moin-moin.shop' ) );
	remove_filter( 'wp_mail_from_name', $from_shop, 99 );
	remove_filter( 'wp_mail_from', $from_addr, 99 );

	wp_send_json_success();
}
add_action( 'wp_ajax_mm_parts_send', 'moinmoin_parts_send' );
add_action( 'wp_ajax_nopriv_mm_parts_send', 'moinmoin_parts_send' );

/* 鍵が読めているかの診断（管理者だけ。値は出さない。ある・ないだけ） GET /wp-json/moinmoin/v1/partsdiag */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'moinmoin/v1',
			'/partsdiag',
			array(
				'methods'             => 'GET',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => function () {
					$file = ABSPATH . 'dh-parts/wp-config.php';
					$out  = array( 'file_exists' => file_exists( $file ), 'readable' => is_readable( $file ), 'amazon' => mm_spapi_is_configured(), 'rakuten' => mm_rakuten_is_configured() );
					foreach ( array( 'MM_LWA_CLIENT_ID', 'MM_LWA_CLIENT_SECRET', 'MM_LWA_REFRESH_TOKEN', 'MM_SPAPI_ENDPOINT', 'MM_RAKUTEN_SERVICE_SECRET', 'MM_RAKUTEN_LICENSE_KEY' ) as $c ) {
						$out[ $c ] = defined( $c );
					}
					if ( is_readable( $file ) ) {
						$out['define_lines'] = preg_match_all( '/^\s*define\(\s*[\'"]MM_/m', (string) file_get_contents( $file ) ); // phpcs:ignore
					}
					/* つながるかの確認（返ってきた状態だけを出す。鍵やトークンは出さない） */
					$r = wp_remote_post( 'https://api.amazon.com/auth/o2/token', array( 'timeout' => 10, 'body' => array( 'grant_type' => 'refresh_token', 'refresh_token' => MM_LWA_REFRESH_TOKEN, 'client_id' => MM_LWA_CLIENT_ID, 'client_secret' => MM_LWA_CLIENT_SECRET ) ) );
					if ( is_wp_error( $r ) ) {
						$out['amazon_token'] = 'wp_error: ' . $r->get_error_message();
					} else {
						$j                   = json_decode( wp_remote_retrieve_body( $r ), true );
						$out['amazon_token'] = wp_remote_retrieve_response_code( $r ) . ' ' . ( isset( $j['error'] ) ? $j['error'] . ' / ' . ( isset( $j['error_description'] ) ? $j['error_description'] : '' ) : ( empty( $j['access_token'] ) ? 'no token' : 'ok' ) );
					}
					$out['len'] = array( strlen( MM_LWA_CLIENT_ID ), strlen( MM_LWA_CLIENT_SECRET ), strlen( MM_LWA_REFRESH_TOKEN ), strlen( MM_RAKUTEN_SERVICE_SECRET ), strlen( MM_RAKUTEN_LICENSE_KEY ) );
					$r2 = wp_remote_post( 'https://api.rms.rakuten.co.jp/es/2.0/order/getOrder/', array( 'timeout' => 10, 'headers' => array( 'Authorization' => 'ESA ' . base64_encode( MM_RAKUTEN_SERVICE_SECRET . ':' . MM_RAKUTEN_LICENSE_KEY ), 'Content-Type' => 'application/json; charset=utf-8' ), 'body' => wp_json_encode( array( 'orderNumberList' => array( '404477-20260805-0647846408' ), 'version' => 7 ) ) ) );
					$out['rakuten'] = is_wp_error( $r2 ) ? 'wp_error: ' . $r2->get_error_message() : wp_remote_retrieve_response_code( $r2 ) . ' ' . substr( preg_replace( '/"(orderModelList)".*/s', '"$1":[…]}', wp_remote_retrieve_body( $r2 ) ), 0, 200 );
					return $out;
				},
			)
		);
	}
);

/* 鍵を預かる窓口（管理者だけ）。POST /wp-json/moinmoin/v1/partskeys {"MM_LWA_CLIENT_ID":"…",…} 返すのは項目名だけ */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'moinmoin/v1',
			'/partskeys',
			array(
				'methods'             => 'POST',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => function ( $req ) {
					$keep = array();
					foreach ( array( 'MM_LWA_CLIENT_ID', 'MM_LWA_CLIENT_SECRET', 'MM_LWA_REFRESH_TOKEN', 'MM_RAKUTEN_SERVICE_SECRET', 'MM_RAKUTEN_LICENSE_KEY' ) as $name ) {
						$v = $req->get_param( $name );
						if ( is_string( $v ) && '' !== trim( $v ) ) {
							$keep[ $name ] = trim( $v );
						}
					}
					update_option( 'moinmoin_parts_keys', $keep, false );
					delete_transient( 'mm_spapi_access_token' );
					return array( 'saved' => array_keys( $keep ) );
				},
			)
		);
	}
);

/* 古い WordPress のフォルダ（/dh-parts/）が無くなったら、このフォームを元のURL /dh-parts/ で出す（2026-12-22）。
 * フォルダがあるあいだは何もしない（/dh-parts/ は古いほうが出て、新しいほうは /parts/）。
 * フォルダが消えたあと: 固定ページのスラッグを parts → dh-parts に1回だけ変え、/parts/ と古い確認・完了のURLは /dh-parts/ へ送る。 */
function moinmoin_parts_old_gone() {
	return ! file_exists( ABSPATH . 'dh-parts' );
}
add_action(
	'init',
	function () {
		if ( ! moinmoin_parts_old_gone() ) {
			return;
		}
		if ( ! get_option( 'moinmoin_parts_slug_moved' ) ) {
			$page = get_page_by_path( 'parts' );
			if ( $page && ! get_page_by_path( 'dh-parts' ) ) {
				wp_update_post( array( 'ID' => $page->ID, 'post_name' => 'dh-parts' ) );
			}
			update_option( 'moinmoin_parts_slug_moved', 1 );
		}
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
		if ( 'parts' === $path || 0 === strpos( $path, 'dh-parts/' ) ) {
			wp_safe_redirect( home_url( '/dh-parts/' ), 301 );
			exit;
		}
	},
	31
);
add_filter(
	'page_template',
	function ( $template ) {
		if ( is_page( 'dh-parts' ) ) {
			$t = get_stylesheet_directory() . '/page-parts.php';
			if ( file_exists( $t ) ) {
				return $t;
			}
		}
		return $template;
	}
);
