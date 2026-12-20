<?php
/**
 * ヘッダー（親 Welcart Basic の header.php を置き換え）
 */

$mm_is_cart = welcart_basic_is_cart_page();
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

<div class="mm-topbar"><?php echo esc_html( moinmoin_free_shipping_text() ); ?>　｜　ご注文の品は国内の倉庫からお届けします</div>

<header id="masthead" class="mm-header" role="banner">
	<div class="mm-header__row">
		<div class="mm-header__search">
		<?php if ( ! $mm_is_cart ) : ?>
			<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="mm-q">商品を探す</label>
				<input id="mm-q" type="search" name="s" placeholder="メッセージカード　シール" value="<?php echo esc_attr( get_search_query() ); ?>">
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
		<?php if ( ! $mm_is_cart ) : ?>
			<?php if ( usces_is_membersystem_state() ) : ?>
				<?php if ( usces_is_login() ) : ?>
					<a href="<?php echo esc_url( USCES_MEMBER_URL ); ?>">マイページ</a>
				<?php else : ?>
					<a href="<?php echo esc_url( USCES_LOGIN_URL ); ?>">ログイン</a>
				<?php endif; ?>
			<?php endif; ?>
			<a href="<?php echo esc_url( home_url( '/favorites/' ) ); ?>">お気に入り<span class="mm-favnum" hidden>0</span></a>
			<a href="<?php echo esc_url( USCES_CART_URL ); ?>">カート<span class="mm-cartnum"><?php usces_totalquantity_in_cart(); ?></span></a>
		<?php endif; ?>
		</div>
	</div>

	<?php if ( ! $mm_is_cart ) : ?>
	<nav class="mm-gnav" aria-label="カテゴリ">
		<?php foreach ( moinmoin_shelves() as $mm_slug => $mm_s ) : ?>
			<?php $mm_term = get_category_by_slug( $mm_slug ); ?>
			<?php if ( $mm_term ) : ?>
				<a href="<?php echo esc_url( get_category_link( $mm_term ) ); ?>"><?php echo esc_html( $mm_s['name'] ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
		<a href="<?php echo esc_url( home_url( '/#guide' ) ); ?>">はじめての方へ</a>
		<a href="https://moin-moin.shop/dh-parts/">パーツ保証</a>
	</nav>
	<?php endif; ?>
</header>

<?php
if ( is_front_page() || is_home() || $mm_is_cart || welcart_basic_is_member_page() || is_category() || is_search() || get_query_var( 'mm_page' ) || ( is_single() && usces_is_item() ) ) {
	$mm_class = 'one-column';
} else {
	$mm_class = 'two-column right-set';
}
?>
<div id="main" class="wrapper <?php echo esc_attr( $mm_class ); ?>">
