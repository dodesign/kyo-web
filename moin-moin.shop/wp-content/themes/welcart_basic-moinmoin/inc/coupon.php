<?php
/**
 * クーポン（自前の小さな仕組み。Welcart 本体にはクーポンが無いため）。
 *   管理画面「クーポン」で、コード・割引（％ か 円）・最低金額・期限・使える回数を決める。
 *   お客様はカートの画面でコードを入れる。割引は Welcart の値引き（usces_order_discount）に足す。
 *   使われた回数は、注文が入ったときに数える。入力されたコードは Cookie（mm_coupon）で覚える。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function moinmoin_coupons() {
	$c = get_option( 'moinmoin_coupons', array() );
	return is_array( $c ) ? $c : array();
}

function moinmoin_coupon_norm( $code ) {
	return strtoupper( preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $code ) );
}

/* いま入力されているコード（無ければ ''） */
function moinmoin_coupon_current() {
	return isset( $_COOKIE['mm_coupon'] ) ? moinmoin_coupon_norm( wp_unslash( $_COOKIE['mm_coupon'] ) ) : ''; // phpcs:ignore
}

/* いまのお客様を見分ける印（メールアドレスを小文字にして要約したもの）。まだ分からなければ '' */
function moinmoin_coupon_who() {
	global $usces;
	$mail = '';
	if ( is_object( $usces ) && isset( $usces->cart ) ) {
		$e = $usces->cart->get_entry();
		if ( ! empty( $e['customer']['mailaddress1'] ) ) {
			$mail = $e['customer']['mailaddress1'];
		}
	}
	if ( '' === $mail && is_object( $usces ) && method_exists( $usces, 'is_member_logged_in' ) && $usces->is_member_logged_in() && ! empty( $_SESSION['usces_member']['mailaddress1'] ) ) {
		$mail = $_SESSION['usces_member']['mailaddress1'];
	}
	$mail = strtolower( trim( (string) $mail ) );
	return '' === $mail ? '' : md5( 'mmcp' . $mail );
}

/* 使えるかどうか。使えるなら '' を、使えないなら理由の文を返す */
function moinmoin_coupon_error( $code, $total = null ) {
	$all = moinmoin_coupons();
	if ( '' === $code || ! isset( $all[ $code ] ) || empty( $all[ $code ]['active'] ) ) {
		return 'このクーポンコードはご利用いただけません。';
	}
	$c   = $all[ $code ];
	$now = current_time( 'Y-m-d' );
	if ( ! empty( $c['start'] ) && $now < $c['start'] ) {
		return 'このクーポンは、まだご利用期間の前です。';
	}
	if ( ! empty( $c['end'] ) && $now > $c['end'] ) {
		return 'このクーポンは、ご利用期間が終了しています。';
	}
	if ( ! empty( $c['limit'] ) && (int) $c['used'] >= (int) $c['limit'] ) {
		return 'このクーポンは、ご利用上限に達しました。';
	}
	$who = moinmoin_coupon_who();
	if ( ! empty( $c['once'] ) && '' !== $who && ! empty( $c['users'] ) && in_array( $who, (array) $c['users'], true ) ) {
		return 'このクーポンは、お一人様1回までです（すでにご利用済みです）。';
	}
	if ( null !== $total && ! empty( $c['min'] ) && $total < (int) $c['min'] ) {
		return 'このクーポンは、商品合計 ' . number_format( (int) $c['min'] ) . '円以上でご利用いただけます。';
	}
	return '';
}

/* 割引額（正の数・円）。使えないときは 0 */
function moinmoin_coupon_amount( $cart = array() ) {
	global $usces;
	$code = moinmoin_coupon_current();
	if ( '' === $code || ! is_object( $usces ) ) {
		return 0;
	}
	$total = (int) $usces->get_total_price( $cart ? $cart : $usces->cart->get_cart() );
	if ( $total <= 0 || '' !== moinmoin_coupon_error( $code, $total ) ) {
		return 0;
	}
	$all = moinmoin_coupons();
	$c   = $all[ $code ];
	$off = 'percent' === $c['type'] ? (int) floor( $total * min( 100, (float) $c['value'] ) / 100 ) : (int) $c['value'];
	return max( 0, min( $total, $off ) );
}

/* Welcart の値引きに足す（値引きは負の数で持たれている） */
add_filter(
	'usces_order_discount',
	function ( $discount, $cart = array() ) {
		$off = moinmoin_coupon_amount( is_array( $cart ) ? $cart : array() );
		return $off > 0 ? (float) $discount - $off : $discount;
	},
	20,
	2
);

/* コードを入れる・外す（カートの画面から呼ぶ） */
function moinmoin_coupon_ajax() {
	global $usces;
	$code = isset( $_POST['code'] ) ? moinmoin_coupon_norm( wp_unslash( $_POST['code'] ) ) : ''; // phpcs:ignore
	$gone = time() - 3600;
	if ( '' === $code ) {
		setcookie( 'mm_coupon', '', $gone, '/', '', is_ssl(), true );
		wp_send_json_success( array( 'message' => '' ) );
	}
	$total = is_object( $usces ) ? (int) $usces->get_total_price() : null;
	$err   = moinmoin_coupon_error( $code, $total );
	if ( '' !== $err ) {
		setcookie( 'mm_coupon', '', $gone, '/', '', is_ssl(), true );
		wp_send_json_error( array( 'message' => $err ) );
	}
	setcookie( 'mm_coupon', $code, time() + DAY_IN_SECONDS * 3, '/', '', is_ssl(), true );
	wp_send_json_success( array( 'message' => 'クーポンを適用しました。' ) );
}
add_action( 'wp_ajax_mm_coupon', 'moinmoin_coupon_ajax' );
add_action( 'wp_ajax_nopriv_mm_coupon', 'moinmoin_coupon_ajax' );

/* カートの画面の下に入力欄を出す（クーポンが1つも無いあいだは出さない） */
function moinmoin_coupon_box( $html = '' ) {
		global $usces;
		static $done = false;
		if ( $done ) {
			return $html;
		}
		$has = false;
		foreach ( moinmoin_coupons() as $c ) {
			if ( ! empty( $c['active'] ) ) {
				$has = true;
			}
		}
		if ( ! $has || ! is_object( $usces ) || $usces->cart->num_row() < 1 ) {
			return $html;
		}
		$code = moinmoin_coupon_current();
		$off  = moinmoin_coupon_amount();
		$err  = ( '' !== $code && 0 === $off ) ? moinmoin_coupon_error( $code, (int) $usces->get_total_price() ) : '';
		$box  = '<div class="mm-coupon" data-url="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '">';
		$box .= '<p class="mm-coupon__label">クーポンコード</p>';
		if ( $off > 0 ) {
			$box .= '<p class="mm-coupon__on"><b>' . esc_html( $code ) . '</b> を適用中　<span>−¥' . number_format( $off ) . '</span><button type="button" class="mm-coupon__del">外す</button></p>';
			$box .= '<p class="mm-coupon__note">割引は、このあとの「内容確認」の画面で合計から差し引かれます。</p>';
		} else {
			$box .= '<div class="mm-coupon__row"><input type="text" class="mm-coupon__in" value="' . esc_attr( $code ) . '" placeholder="お持ちの方はご入力ください" autocomplete="off" autocapitalize="characters"><button type="button" class="mm-coupon__btn">適用する</button></div>';
		}
		$box .= '<p class="mm-coupon__msg" role="status">' . esc_html( $err ) . '</p></div>';
		$box .= "<script>(function(){var b=document.querySelector('.mm-coupon');if(!b)return;var m=b.querySelector('.mm-coupon__msg');function go(c){var f=new FormData();f.append('action','mm_coupon');f.append('code',c);fetch(b.getAttribute('data-url'),{method:'POST',body:f,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){if(j&&j.success){location.reload();}else{m.textContent=(j&&j.data&&j.data.message)||'適用できませんでした。';}}).catch(function(){m.textContent='通信に失敗しました。もう一度お試しください。';});}var i=b.querySelector('.mm-coupon__in'),a=b.querySelector('.mm-coupon__btn'),d=b.querySelector('.mm-coupon__del');if(a){a.addEventListener('click',function(){if(i.value.trim()){go(i.value.trim());}});i.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();a.click();}});}if(d){d.addEventListener('click',function(){go('');});}})();</script>";
		$done = true;
		return $html . $box;
}
add_filter( 'usces_filter_cart_page_footer', 'moinmoin_coupon_box', 20 );
/* テーマ（Welcart Basic）のカート画面は、こちらの差し込み口を使う */
add_action(
	'usces_action_cart_page_footer',
	function () {
		echo moinmoin_coupon_box( '' ); // phpcs:ignore
	},
	20
);

/* 注文が入ったら、使われた回数を1つ増やし、注文にコードを控えて、Cookie を消す */
add_action(
	'usces_action_reg_orderdata',
	function ( $args = array() ) {
		global $usces;
		$code = moinmoin_coupon_current();
		if ( '' === $code || moinmoin_coupon_amount() <= 0 ) {
			return;
		}
		$all = moinmoin_coupons();
		if ( isset( $all[ $code ] ) ) {
			$all[ $code ]['used'] = (int) $all[ $code ]['used'] + 1;
			$who                  = moinmoin_coupon_who();
			if ( '' !== $who ) {
				$users                 = isset( $all[ $code ]['users'] ) ? (array) $all[ $code ]['users'] : array();
				$users[]               = $who;
				$all[ $code ]['users'] = array_values( array_unique( $users ) );
			}
			update_option( 'moinmoin_coupons', $all, false );
		}
		$order_id = ( is_array( $args ) && isset( $args['order_id'] ) ) ? (int) $args['order_id'] : 0;
		if ( $order_id && is_object( $usces ) && method_exists( $usces, 'set_order_meta_value' ) ) {
			$usces->set_order_meta_value( 'mm_coupon', $code, $order_id );
		}
		if ( ! headers_sent() ) {
			setcookie( 'mm_coupon', '', time() - 3600, '/', '', is_ssl(), true );
		}
		unset( $_COOKIE['mm_coupon'] );
	},
	20
);

/* ---------- 管理画面「クーポン」 ---------- */
add_action(
	'admin_menu',
	function () {
		add_menu_page( 'クーポン', 'クーポン', 'manage_options', 'moinmoin-coupons', 'moinmoin_coupon_admin', 'dashicons-tickets-alt', 58 );
	}
);

function moinmoin_coupon_admin() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$all = moinmoin_coupons();
	$msg = '';
	if ( isset( $_POST['mm_coupon_act'] ) && check_admin_referer( 'mm_coupon' ) ) {
		$act  = sanitize_key( wp_unslash( $_POST['mm_coupon_act'] ) );
		$code = moinmoin_coupon_norm( isset( $_POST['code'] ) ? wp_unslash( $_POST['code'] ) : '' ); // phpcs:ignore
		if ( 'save' === $act && '' !== $code ) {
			$date = function ( $k ) {
				$v = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : ''; // phpcs:ignore
				return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? $v : '';
			};
			$all[ $code ] = array(
				'type'   => ( isset( $_POST['type'] ) && 'yen' === $_POST['type'] ) ? 'yen' : 'percent',
				'value'  => max( 0, (int) ( isset( $_POST['value'] ) ? $_POST['value'] : 0 ) ),
				'min'    => max( 0, (int) ( isset( $_POST['min'] ) ? $_POST['min'] : 0 ) ),
				'start'  => $date( 'start' ),
				'end'    => $date( 'end' ),
				'limit'  => max( 0, (int) ( isset( $_POST['limit'] ) ? $_POST['limit'] : 0 ) ),
				'used'   => isset( $all[ $code ]['used'] ) ? (int) $all[ $code ]['used'] : 0,
				'note'   => isset( $_POST['note'] ) ? sanitize_text_field( wp_unslash( $_POST['note'] ) ) : '',
				'once'   => empty( $_POST['once'] ) ? 0 : 1,
				'users'  => isset( $all[ $code ]['users'] ) ? (array) $all[ $code ]['users'] : array(),
				'active' => 1,
			);
			$msg = $code . ' を保存しました。';
		} elseif ( 'toggle' === $act && isset( $all[ $code ] ) ) {
			$all[ $code ]['active'] = empty( $all[ $code ]['active'] ) ? 1 : 0;
			$msg                    = $code . ( $all[ $code ]['active'] ? ' を使えるようにしました。' : ' を止めました。' );
		} elseif ( 'delete' === $act && isset( $all[ $code ] ) ) {
			unset( $all[ $code ] );
			$msg = $code . ' を消しました。';
		}
		update_option( 'moinmoin_coupons', $all, false );
	}
	echo '<div class="wrap"><h1>クーポン</h1>';
	if ( $msg ) {
		echo '<div class="notice notice-success"><p>' . esc_html( $msg ) . '</p></div>';
	}
	echo '<p>お客様がカートの画面でコードを入れると、合計から割引されます。同じコードで保存すると上書きになります（使われた回数は引き継ぎます）。</p>';
	echo '<h2>新しく作る・書き換える</h2><form method="post">';
	wp_nonce_field( 'mm_coupon' );
	echo '<input type="hidden" name="mm_coupon_act" value="save"><table class="form-table"><tbody>';
	echo '<tr><th>コード</th><td><input name="code" required pattern="[A-Za-z0-9_\-]+" class="regular-text" placeholder="例：WELCOME10"><p class="description">半角の英数字。大文字にそろえて保存します。</p></td></tr>';
	echo '<tr><th>割引</th><td><input name="value" type="number" min="1" required style="width:110px"> <select name="type"><option value="percent">％引き</option><option value="yen">円引き</option></select></td></tr>';
	echo '<tr><th>使える最低金額</th><td><input name="min" type="number" min="0" value="0" style="width:110px"> 円以上（商品合計。0 は制限なし）</td></tr>';
	echo '<tr><th>期間</th><td><input name="start" type="date"> 〜 <input name="end" type="date">（空欄は制限なし）</td></tr>';
	echo '<tr><th>使える回数（全体）</th><td><input name="limit" type="number" min="0" value="0" style="width:110px"> 回（0 は制限なし）</td></tr>';
	echo '<tr><th>お一人様</th><td><label><input type="checkbox" name="once" value="1" checked> 1回まで（同じメールアドレスの方は2回目から使えません）</label></td></tr>';
	echo '<tr><th>メモ</th><td><input name="note" class="regular-text" placeholder="例：Instagram フォロワー向け"></td></tr>';
	echo '</tbody></table><p><button class="button button-primary">保存する</button></p></form>';
	echo '<h2>いまのクーポン</h2><table class="widefat striped"><thead><tr><th>コード</th><th>割引</th><th>最低金額</th><th>期間</th><th>使われた回数</th><th>状態</th><th>メモ</th><th></th></tr></thead><tbody>';
	if ( ! $all ) {
		echo '<tr><td colspan="8">まだありません。</td></tr>';
	}
	foreach ( $all as $code => $c ) {
		echo '<tr><td><b>' . esc_html( $code ) . '</b></td><td>' . esc_html( 'percent' === $c['type'] ? $c['value'] . '％引き' : number_format( $c['value'] ) . '円引き' ) . '</td>';
		echo '<td>' . ( $c['min'] ? esc_html( number_format( $c['min'] ) ) . '円以上' : '—' ) . '</td><td>' . esc_html( ( $c['start'] ? $c['start'] : '' ) . ' 〜 ' . ( $c['end'] ? $c['end'] : '' ) ) . '</td>';
		echo '<td>' . (int) $c['used'] . ( $c['limit'] ? ' / ' . (int) $c['limit'] : '' ) . '</td><td>' . ( empty( $c['active'] ) ? '停止中' : '使える' ) . ( empty( $c['once'] ) ? '' : '・1人1回' ) . '</td><td>' . esc_html( $c['note'] ) . '</td><td>';
		foreach ( array( 'toggle' => ( empty( $c['active'] ) ? '使えるようにする' : '止める' ), 'delete' => '消す' ) as $act => $label ) {
			echo '<form method="post" style="display:inline;margin-right:6px"' . ( 'delete' === $act ? ' onsubmit="return confirm(\'このクーポンを消しますか？\')"' : '' ) . '>';
			wp_nonce_field( 'mm_coupon' );
			echo '<input type="hidden" name="mm_coupon_act" value="' . esc_attr( $act ) . '"><input type="hidden" name="code" value="' . esc_attr( $code ) . '"><button class="button button-small">' . esc_html( $label ) . '</button></form>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table></div>';
}
