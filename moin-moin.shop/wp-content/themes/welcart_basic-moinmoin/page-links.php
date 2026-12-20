<?php
/**
 * Template Name: リンクページ（SNSのプロフィール用）
 *
 * ロゴ → ひとこと → お店へのボタン → 棚（トップと同じ部品）。ヘッダー・フッターは出さない。
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'mm-links-page' ); ?>>
<div class="mm-links">
	<header>
		<p class="mm-logo__name">moin moin</p>
		<p class="mm-links__lead">手作りキットと、ちいさな雑貨のお店。<br>細かすぎる所を、ついじっくり見てしまう。</p>
	</header>

	<nav class="mm-links__btns">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">公式ショップ</a>
		<?php foreach ( moinmoin_shops() as $mm_label => $mm_url ) : ?>
			<a href="<?php echo esc_url( $mm_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $mm_label ); ?></a>
		<?php endforeach; ?>
		<a href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">LINE でお知らせを受け取る</a>
	</nav>

	<?php foreach ( moinmoin_shelves() as $mm_slug => $mm_s ) : ?>
		<section>
			<h2><?php echo esc_html( $mm_s['name'] ); ?></h2>
			<p class="mm-links__sub"><?php echo esc_html( $mm_s['lead'] ); ?></p>
			<?php moinmoin_shelf( $mm_slug, array( 'count' => 5, 'layout' => 'scroll', 'price' => false ) ); ?>
		</section>
	<?php endforeach; ?>

	<footer>
		<p>運営：株式会社アポポ（moin moin）<br><a href="mailto:info@moin-moin.shop">info@moin-moin.shop</a></p>
	</footer>
</div>
<?php wp_footer(); ?>
</body>
</html>
