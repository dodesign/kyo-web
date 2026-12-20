<?php
/**
 * ヘッダー（親 Welcart Basic の header.php を置き換え）
 * パソコン: 検索｜ロゴ｜ログイン・ご利用ガイド・カート、その下にカテゴリ（カーソルで小分類が開く）
 * スマホ:   ロゴ｜ログイン・カートのアイコン・メニュー、その下に検索。メニューを押すとカテゴリが開く
 */

$mm_is_cart = welcart_basic_is_cart_page();
$mm_tree    = moinmoin_nav_tree();
$mm_member  = usces_is_membersystem_state();
$mm_login   = $mm_member && usces_is_login();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no"/>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="mm-topbar"><?php echo esc_html( moinmoin_free_shipping_text( true ) ); ?><span>｜</span>最短当日出荷</div>

<header id="masthead" class="mm-header" role="banner">
	<div class="mm-header__row">
		<div class="mm-header__search">
		<?php if ( true ) : // カート・購入手続きでも同じヘッダーを出す ?>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="mm-q">商品を探す</label>
				<input id="mm-q" type="search" name="s" placeholder="商品を探す（例：メッセージカード）" value="<?php echo esc_attr( get_search_query() ); ?>">
				<button type="submit" aria-label="検索する"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg></button>
			</form>
		<?php endif; ?>
		</div>

		<?php $mm_tag = ( is_home() || is_front_page() ) ? 'h1' : 'div'; ?>
		<<?php echo $mm_tag; // phpcs:ignore ?> class="mm-logo">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="mm-logo__name"><span class="mm-mark"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-body.png' ); ?>" alt=""><img class="mk-e1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark.png' ); ?>" alt=""><img class="mk-e2" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark.png' ); ?>" alt=""><img class="mk-h" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark.png' ); ?>" alt=""></span>moin moin</span>
				<span class="mm-logo__sub">雑貨とドールハウスのお店</span>
			</a>
		</<?php echo $mm_tag; // phpcs:ignore ?>>

		<div class="mm-header__nav">
		<?php if ( true ) : // カート・購入手続きでも同じヘッダーを出す ?>
			<?php if ( $mm_member ) : ?>
				<a class="mm-hn" href="<?php echo esc_url( $mm_login ? USCES_MEMBER_URL : USCES_LOGIN_URL ); ?>" aria-label="<?php echo $mm_login ? 'マイページ' : 'ログイン'; ?>">
					<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8.2" r="3.7"/><path d="M4.5 20.5c.8-4 3.8-6 7.5-6s6.7 2 7.5 6"/></svg><span><?php echo $mm_login ? 'マイページ' : 'ログイン'; ?></span>
				</a>
			<?php endif; ?>
			<a class="mm-hn mm-hn--pc" href="<?php echo esc_url( home_url( '/guide/' ) ); ?>"><span>ご利用ガイド</span></a>
			<a class="mm-hn" href="<?php echo esc_url( USCES_CART_URL ); ?>" aria-label="カート">
				<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8.5h14l-1.2 11.5H6.2z"/><path d="M8.8 8.5V7a3.2 3.2 0 0 1 6.4 0v1.5"/></svg><span>カート</span><span class="mm-cartnum"><?php usces_totalquantity_in_cart(); ?></span>
			</a>
			<button type="button" class="mm-menubtn" aria-label="メニュー" aria-expanded="false" aria-controls="mm-drawer"><i></i><i></i><i></i></button>
		<?php endif; ?>
		</div>
	</div>

	<?php if ( true ) : // カート・購入手続きでも同じヘッダーを出す ?>
	<nav class="mm-gnav" aria-label="カテゴリ">
		<?php foreach ( $mm_tree as $mm_n ) : ?>
			<div class="mm-gnav__item">
				<a href="<?php echo esc_url( $mm_n['url'] ); ?>"><?php echo esc_html( $mm_n['name'] ); ?></a>
				<?php if ( $mm_n['subs'] ) : ?>
				<div class="mm-gnav__sub">
					<a href="<?php echo esc_url( $mm_n['url'] ); ?>">すべて見る</a>
					<?php foreach ( $mm_n['subs'] as $mm_sub ) : ?>
						<a href="<?php echo esc_url( get_category_link( $mm_sub ) ); ?>"><?php echo esc_html( $mm_sub->name ); ?></a>
					<?php endforeach; ?>
				</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</nav>

	<div id="mm-drawer" class="mm-drawer" hidden>
		<div class="mm-drawer__panel" role="dialog" aria-label="メニュー">
			<button type="button" class="mm-drawer__close" aria-label="閉じる">×</button>
			<form class="mm-drawer__search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" placeholder="商品を探す（例：メッセージカード）" aria-label="商品を探す" value="<?php echo esc_attr( get_search_query() ); ?>">
				<button type="submit" aria-label="検索する"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6.5"/><path d="M15.5 15.5L21 21"/></svg></button>
			</form>
			<p class="mm-drawer__label">カテゴリ</p>
			<?php foreach ( $mm_tree as $mm_n ) : ?>
				<div class="mm-acc">
					<div class="mm-acc__head">
						<a href="<?php echo esc_url( $mm_n['url'] ); ?>"><?php echo esc_html( $mm_n['name'] ); ?></a>
						<?php if ( $mm_n['subs'] ) : ?>
							<button type="button" class="mm-acc__btn" aria-label="<?php echo esc_attr( $mm_n['name'] ); ?>の小分類を開く" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg></button>
						<?php endif; ?>
					</div>
					<?php if ( $mm_n['subs'] ) : ?>
					<div class="mm-acc__body" hidden>
						<?php foreach ( $mm_n['subs'] as $mm_sub ) : ?>
							<a href="<?php echo esc_url( get_category_link( $mm_sub ) ); ?>"><?php echo esc_html( $mm_sub->name ); ?></a>
						<?php endforeach; ?>
					</div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
			<p class="mm-drawer__label">ご案内</p>
			<div class="mm-drawer__links">
				<a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド</a>
				<a href="<?php echo esc_url( home_url( '/first/' ) ); ?>">はじめての方へ</a>
				<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">よくあるご質問</a>
				<a href="<?php echo esc_url( home_url( '/favorites/' ) ); ?>">お気に入り<span class="mm-favnum" hidden>0</span></a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ</a>
				<a href="https://moin-moin.shop/dh-parts/">パーツ保証</a>
			</div>
		</div>
	</div>
	<?php endif; ?>
</header>

<?php
if ( is_front_page() || is_home() || $mm_is_cart || welcart_basic_is_member_page() || is_category() || is_search() || get_query_var( 'mm_page' ) || is_page( array( 'guide', 'first', 'contact', 'faq', 'dollhouse-guide', 'law', 'parts', 'dh-parts' ) ) || ( is_single() && usces_is_item() ) ) {
	$mm_class = 'one-column';
} else {
	$mm_class = 'two-column right-set';
}
?>
<div id="main" class="wrapper <?php echo esc_attr( $mm_class ); ?>">
