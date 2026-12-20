<?php
/**
 * moin moin 子テーマ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * ロリポップは Authorization 見出しを PHP に渡さないので、アプリケーションパスワードが使えない。
 * REST API への要求に限り、別名の見出し X-MM-Auth（中身は同じ Basic 認証）を WordPress が読む場所へ写す。
 * 認証そのものは WordPress のアプリケーションパスワードの仕組みがそのまま行う。
 */
if ( empty( $_SERVER['PHP_AUTH_USER'] ) && ! empty( $_SERVER['HTTP_X_MM_AUTH'] ) && isset( $_SERVER['REQUEST_URI'] ) && false !== strpos( $_SERVER['REQUEST_URI'], '/wp-json/' ) ) {
	$mm_auth = base64_decode( preg_replace( '/^Basic\s+/i', '', $_SERVER['HTTP_X_MM_AUTH'] ), true );
	if ( $mm_auth && false !== strpos( $mm_auth, ':' ) ) {
		list( $_SERVER['PHP_AUTH_USER'], $_SERVER['PHP_AUTH_PW'] ) = explode( ':', $mm_auth, 2 );
	}
	unset( $mm_auth );
}

require_once get_stylesheet_directory() . '/inc/shelf.php';
require_once get_stylesheet_directory() . '/inc/other-shops.php';
require_once get_stylesheet_directory() . '/inc/api.php';
require_once get_stylesheet_directory() . '/inc/permalink.php';
require_once get_stylesheet_directory() . '/inc/item-extras.php';
require_once get_stylesheet_directory() . '/inc/pages.php';
require_once get_stylesheet_directory() . '/inc/coupon.php';
require_once get_stylesheet_directory() . '/inc/parts.php';
require_once get_stylesheet_directory() . '/inc/seo.php';
if ( is_admin() ) {
	require_once get_stylesheet_directory() . '/inc/import-images.php';
}

/**
 * CSS の読み込み。
 * 親テーマは子テーマの style.css しか読まないので、親の style.css を先に読ませる。
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'welcart-basic-parent', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'welcart_basic' )->get( 'Version' ) );
	},
	5
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = get_stylesheet_directory() . '/assets/moinmoin.css';
		wp_enqueue_style( 'moinmoin-fonts', 'https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@500;600&family=Zen+Maru+Gothic:wght@400;500&family=Cormorant+Garamond:ital,wght@0,500;1,500&display=swap', array(), null );
		wp_enqueue_style( 'moinmoin', get_stylesheet_directory_uri() . '/assets/moinmoin.css', array( 'wc-basic-style' ), file_exists( $css ) ? filemtime( $css ) : '1' );
		$cats = get_stylesheet_directory() . '/assets/cats.js';
		wp_enqueue_script( 'moinmoin-cats', get_stylesheet_directory_uri() . '/assets/cats.js', array(), file_exists( $cats ) ? filemtime( $cats ) : '1', true );
	},
	30
);

/**
 * 店の決まりごと（1か所で変える）。
 */
function moinmoin_free_shipping_min() {
	return 3980;
}

function moinmoin_free_shipping_text( $short = false ) {
	$yen = number_format( moinmoin_free_shipping_min() );
	return $short ? $yen . '円以上で送料無料' : $yen . '円以上のお買い上げで送料無料';
}

/**
 * メニュー用：棚と、その下の小分類（商品の多い順）。
 */
function moinmoin_nav_tree() {
	$out = array();
	foreach ( moinmoin_shelves() as $slug => $s ) {
		$term = get_category_by_slug( $slug );
		if ( ! $term ) {
			continue;
		}
		$out[ $slug ] = array(
			'name' => $s['name'],
			'url'  => get_category_link( $term ),
			'subs' => get_categories(
				array(
					'parent'     => $term->term_id,
					'hide_empty' => true,
					'orderby'    => 'count',
					'order'      => 'DESC',
				)
			),
		);
	}
	return $out;
}

function moinmoin_shops() {
	return array(
		'Amazon店'   => 'https://www.amazon.co.jp/stores/page/9552F5E6-7E46-4FC3-BAEC-D7ED84E8CF2C',
		'楽天市場店' => 'https://www.rakuten.co.jp/moin-moin/',
		'Qoo10店'    => 'https://www.qoo10.jp/shop/moin-moin',
	);
}

/**
 * SNS（名前 => 行き先）。リンクページとフッターに出す。
 */
function moinmoin_sns() {
	return array(
		'Instagram' => 'https://www.instagram.com/moinmoin.shop/',
		'TikTok'    => 'https://www.tiktok.com/@moinmoin.shop',
	);
}

function moinmoin_sns_icon( $name ) {
	$icons = array(
		'Instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="17" height="17" rx="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor"/></svg>',
		'TikTok'    => '<svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M13.8 3.5v10.8a3.7 3.7 0 1 1-3.700-3.700"/><path d="M13.8 3.5c.3 2.700 2 4.400 4.700 4.700"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * 開店前かどうか（お客様から見て）。リンクページだけは開店前でも見せる。
 */
function moinmoin_before_open() {
	return defined( 'MOINMOIN_COMING_SOON' ) && MOINMOIN_COMING_SOON;
}

function moinmoin_line_url() {
	return 'https://page.line.me/moinmoin';
}

/**
 * トップとメニューに出す棚（スラッグ => 表示）。順番もここで決める。
 */
function moinmoin_shelves() {
	return array(
		'dollhouse' => array( 'en' => 'Dollhouse & Miniature', 'name' => 'ドールハウス・ミニチュア', 'lead' => '作りはじめたら、止まらない。' ),
		'paper'     => array( 'en' => 'Cards, Letters & Stickers', 'name' => 'カード・レター・シール', 'lead' => '開いた瞬間、ちょっと驚く。' ),
		'gift'      => array( 'en' => 'Wrapping & Goods', 'name' => 'ラッピング・雑貨', 'lead' => '贈る気持ちを、もうひと包み。' ),
		'pet'       => array( 'en' => 'For Small Animals', 'name' => '小動物のおうち', 'lead' => 'ちいさな家族の、ちいさなおうち。' ),
		'goods'     => array( 'en' => 'Accessories & Interior', 'name' => 'アクセサリー・インテリア雑貨', 'lead' => '身につけるもの、部屋に置くもの。' ),
	);
}

/**
 * 開店前の「準備中」表示。
 * ログインしている管理者には通常どおり見せる。開店するときは下の true を false にする。
 */
define( 'MOINMOIN_COMING_SOON', false ); // 2026-12-20 サイトは見られるようにした（注文は下の MOINMOIN_ORDER_CLOSED で止めている）

add_action(
	'template_redirect',
	function () {
		if ( ! MOINMOIN_COMING_SOON || current_user_can( 'edit_posts' ) || is_page( 'links' ) ) {
			return;
		}
		status_header( 503 );
		header( 'Retry-After: 86400' );
		nocache_headers();
		include get_stylesheet_directory() . '/coming-soon.php';
		exit;
	},
	0
);

/**
 * 管理画面：Welcart の「商品画像」欄が「読み込み中」のまま開かないことへの手当て。
 * Welcart 側はページの読み込み完了を待って欄を開くが、その合図を取りこぼすことがある（WordPress 7.2 で確認）。
 * 読み込みが済んでいるのに閉じたままなら、こちらで開く。
 */
add_action(
	'admin_footer',
	function () {
		?>
<script>
(function () {
	function open() {
		var box = document.getElementById('uscestabs_item_images');
		var wait = document.getElementById('wel-item-image-loading');
		if (box && wait && box.style.display === 'none') {
			wait.style.display = 'none';
			box.style.display = '';
		}
	}
	if (document.readyState === 'complete') {
		setTimeout(open, 300);
	} else {
		window.addEventListener('load', function () { setTimeout(open, 300); });
	}
})();
</script>
		<?php
	}
);

/**
 * リンクページ（SNSのプロフィールに貼るページ）を1回だけ作る。
 * スラッグが links の固定ページは page-links.php で表示される。 https://moin-moin.shop/links/
 */
add_action(
	'init',
	function () {
		if ( get_option( 'moinmoin_links_page_made' ) ) {
			return;
		}
		if ( ! get_page_by_path( 'links' ) ) {
			wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_name'    => 'links',
					'post_title'   => 'moin moin のリンク',
					'post_content' => '',
				)
			);
		}
		update_option( 'moinmoin_links_page_made', 1 );
	},
	20
);


/**
 * ファビコン（猫のロゴマーク）。WordPress の「サイトアイコン」より先にこちらを出す。
 */
function moinmoin_favicon_tags() {
	$u = get_stylesheet_directory_uri() . '/assets/';
	echo '<link rel="icon" type="image/png" sizes="32x32" href="' . esc_url( $u . 'favicon-32.png' ) . '">' . "\n";
	echo '<link rel="icon" type="image/png" sizes="192x192" href="' . esc_url( $u . 'favicon-192.png' ) . '">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $u . 'apple-touch-icon.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'moinmoin_favicon_tags', 1 );
add_action( 'admin_head', 'moinmoin_favicon_tags', 1 );
add_action( 'login_head', 'moinmoin_favicon_tags', 1 );
add_filter( 'get_site_icon_url', function ( $url ) { return $url ? $url : get_stylesheet_directory_uri() . '/assets/favicon-192.png'; } );
add_action(
	'do_faviconico',
	function () {
		wp_safe_redirect( get_stylesheet_directory_uri() . '/assets/favicon.ico' );
		exit;
	},
	1
);

/* ---------- アクセス解析（GA4） ----------
 * 測定ID（G-XXXXXXXXXX）を下に入れると全ページで計測が始まる。空のあいだは何も出さない。
 * 管理者としてログインしている間は数えない。準備中の画面（coming-soon.php）には出ない。
 * ほかのお店・LINE・SNS へのリンクを押した回数は「shop_click」という名前で送る（どのお店か・どのページからか・どの商品か）。 */
if ( ! defined( 'MOINMOIN_GA4_ID' ) ) {
	define( 'MOINMOIN_GA4_ID', 'G-HY4KMCCYWL' ); // アナリティクスのアカウント「株式会社アポポ（moin moin）」／プロパティ moin-moin.shop
}
function moinmoin_ga4_tag() {
	if ( '' === MOINMOIN_GA4_ID || current_user_can( 'edit_posts' ) ) {
		return;
	}
	$id = MOINMOIN_GA4_ID;
	echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $id ) . '"></script>' . "\n";
	echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','" . esc_js( $id ) . "');";
	echo "document.addEventListener('click',function(e){var a=e.target.closest&&e.target.closest('a[href]');if(!a)return;var h=a.hostname||'',s='';";
	echo "if(/amazon\\.|amzn\\./.test(h))s='amazon';else if(/rakuten\\./.test(h))s='rakuten';else if(/qoo10\\./.test(h))s='qoo10';else if(/line\\.me/.test(h))s='line';else if(/instagram\\./.test(h))s='instagram';else if(/tiktok\\./.test(h))s='tiktok';";
	echo "if(!s)return;var c=a.closest('[data-code]');gtag('event','shop_click',{shop:s,link_url:a.href,page_path:location.pathname,item_code:c?c.getAttribute('data-code'):''});},true);</script>\n";
}
add_action( 'wp_head', 'moinmoin_ga4_tag', 3 );

/* ---------- 見るだけの期間（注文は受け付けない） ----------
 * true のあいだ：商品ページの「カートに入れる」は押せない灰色のボタン、カート・購入手続き・会員ページはトップへ戻す。
 * 管理者としてログインしている間は、試せるようにふつうに動く。開店するときに false にする。 */
if ( ! defined( 'MOINMOIN_ORDER_CLOSED' ) ) {
	define( 'MOINMOIN_ORDER_CLOSED', true );
}
function moinmoin_order_closed() {
	return MOINMOIN_ORDER_CLOSED && ! current_user_can( 'edit_posts' );
}
add_action(
	'template_redirect',
	function () {
		if ( ! moinmoin_order_closed() ) {
			return;
		}
		if ( ( function_exists( 'welcart_basic_is_cart_page' ) && welcart_basic_is_cart_page() ) || ( function_exists( 'welcart_basic_is_member_page' ) && welcart_basic_is_member_page() ) ) {
			wp_safe_redirect( home_url( '/' ), 302 );
			exit;
		}
	},
	1
);
add_filter(
	'body_class',
	function ( $c ) {
		if ( moinmoin_order_closed() ) {
			$c[] = 'mm-closed';
		}
		return $c;
	}
);

/* ---------- SNSのプロフィールに貼る短いURL ----------
 * moin-moin.shop/ig（Instagram用）と moin-moin.shop/tt（TikTok用）は、リンクページへ送る。
 * どちらから来たかをアクセス解析に伝える印（utm）はここで付け、ページが開いたあとアドレス欄からは消す（moinmoin_ga4_tag の最後）。 */
add_action(
	'init',
	function () {
		$path = isset( $_SERVER['REQUEST_URI'] ) ? strtolower( trim( (string) wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ), '/' ) ) : ''; // phpcs:ignore
		$map  = array( 'ig' => 'instagram', 'tt' => 'tiktok' );
		if ( isset( $map[ $path ] ) ) {
			nocache_headers();
			wp_safe_redirect( home_url( '/links/?utm_source=' . $map[ $path ] . '&utm_medium=social' ), 302 );
			exit;
		}
	},
	1
);
add_action(
	'wp_head',
	function () {
		echo "<script>if(/[?&]utm_/.test(location.search)&&history.replaceState){window.addEventListener('load',function(){setTimeout(function(){history.replaceState(null,'',location.pathname+location.hash);},1500);});}</script>\n";
	},
	4
);

/* 会員登録・ログインの画面に、ポイントの案内を出す */
function moinmoin_point_note() {
	static $done = false;
	if ( $done ) {
		return;
	}
	$done = true;
	echo '<p class="mm-pointnote">会員登録をすると、お買い物のたびに <b>1%のポイント</b> がたまります。たまったポイントは、次回からのお買い物に 1ポイント＝1円 でお使いいただけます。</p>';
}
add_action( 'usces_action_newmember_page_header', 'moinmoin_point_note' );
add_action( 'usces_action_login_page_header', 'moinmoin_point_note' );
