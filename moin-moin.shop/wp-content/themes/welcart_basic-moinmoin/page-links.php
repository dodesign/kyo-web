<?php
/**
 * Template Name: リンクページ（SNSのプロフィール用）
 *
 * ロゴ → ひとこと → お店へのボタン → 棚（売れている順に10点ずつ）。ヘッダー・フッターは出さない。
 * 商品の短い名前とひとことは inc/links-names.php（無い商品は、商品名を自動で短くして出す）。
 * 開店前（MOINMOIN_COMING_SOON が true）は「公式」のボタンを出さない。開店すると自動で出る。
 */

$mm_uri    = get_stylesheet_directory_uri();
$mm_before = moinmoin_before_open();

function moinmoin_links_short( $name ) {
	$n = preg_replace( '/[【\[（(].*?[】\]）)]/u', ' ', $name );
	$n = preg_replace( '/moin\s*moin/iu', ' ', $n );
	$n = trim( preg_replace( '/\s+/u', ' ', $n ) );
	return mb_strlen( $n ) > 20 ? mb_substr( $n, 0, 20 ) . '…' : $n;
}

function moinmoin_links_card( $n ) {
	static $names = null;
	if ( null === $names ) {
		$file  = get_stylesheet_directory() . '/inc/links-names.php';
		$names = file_exists( $file ) ? include $file : array();
	}
	usces_the_item();
	$code   = usces_the_itemCode( 'return' );
	$key    = strtolower( trim( $code ) );
	$shops  = moinmoin_other_shop_links( $code );
	$all    = moinmoin_shops();
	$amazon = isset( $shops['Amazonで買う'] ) ? $shops['Amazonで買う'] : '';
	$raku   = isset( $shops['楽天市場で買う'] ) ? $shops['楽天市場で買う'] : '';
	$own    = moinmoin_before_open() ? '' : get_permalink();
	$main   = $amazon ? $amazon : ( $raku ? $raku : ( $own ? $own : $all['Amazon店'] ) );
	$name   = isset( $names[ $key ][0] ) ? $names[ $key ][0] : moinmoin_links_short( usces_the_itemName( 'return' ) );
	$say    = isset( $names[ $key ][1] ) ? $names[ $key ][1] : '';
	$sold   = ! usces_have_zaiko_anyone();

	echo '<div class="mm-lcard' . ( $sold ? ' is-soldout' : '' ) . '" data-code="' . esc_attr( $key ) . '">';
	echo '<a class="mm-lcard__main" href="' . esc_url( $main ) . '" target="_blank" rel="noopener"><span class="mm-card__img">';
	usces_the_itemImage( 0, 480, 480 );
	if ( has_category( 'dh-ja' ) ) {
		echo '<span class="mm-lcard__ja">日本語説明書</span>';
	}
	if ( $sold ) {
		echo '<span class="mm-card__soldout">売り切れ</span>';
	}
	echo '</span><span class="mm-lcard__name">' . esc_html( $name ) . '</span>';
	if ( $say ) {
		echo '<span class="mm-lcard__say">' . esc_html( $say ) . '</span>';
	}
	echo '</a><span class="mm-lcard__shops">';
	if ( $amazon ) {
		echo '<a class="is-main" href="' . esc_url( $amazon ) . '" target="_blank" rel="noopener">Amazon</a>';
	}
	if ( $raku ) {
		echo '<a href="' . esc_url( $raku ) . '" target="_blank" rel="noopener">楽天</a>';
	}
	if ( $own ) {
		echo '<a href="' . esc_url( $own ) . '">公式</a>';
	}
	echo '</span></div>';
}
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
	<header id="masthead">
		<p class="mm-logo"><span class="mm-logo__name"><span class="mm-mark"><img src="<?php echo esc_url( $mm_uri . '/assets/mark-body.png' ); ?>" alt=""><img class="mk-e1" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""><img class="mk-e2" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""><img class="mk-h" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""></span>moin moin</span></p>
		<p class="mm-links__lead">手作りキットと、ちいさな雑貨のお店。<br>細かすぎる所を、ついじっくり見てしまう。</p>
	</header>

	<nav class="mm-links__btns">
		<?php foreach ( moinmoin_shops() as $mm_label => $mm_url ) : ?>
			<a href="<?php echo esc_url( $mm_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $mm_label ); ?></a>
		<?php endforeach; ?>
		<?php if ( ! $mm_before ) : ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">公式サイト</a>
		<?php endif; ?>
		<a class="is-line" href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">LINEで問い合わせる</a>
	</nav>

	<p class="mm-sns mm-sns--links">
		<?php foreach ( moinmoin_sns() as $mm_label => $mm_url ) : ?>
			<a href="<?php echo esc_url( $mm_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $mm_label ); ?>"><?php echo moinmoin_sns_icon( $mm_label ); // phpcs:ignore ?><span><?php echo esc_html( $mm_label ); ?></span></a>
		<?php endforeach; ?>
	</p>

	<?php foreach ( moinmoin_shelves() as $mm_slug => $mm_s ) : ?>
		<section>
			<h2><?php echo esc_html( $mm_s['name'] ); ?></h2>
			<p class="mm-links__sub"><?php echo esc_html( $mm_s['lead'] ); ?></p>
			<?php moinmoin_shelf( $mm_slug, array( 'count' => 10, 'layout' => 'scroll', 'sort' => 'popular', 'card' => 'moinmoin_links_card' ) ); ?>
		</section>
	<?php endforeach; ?>
</div>
<footer class="mm-links__foot">
	<p class="mm-footer__logo"><span class="mm-mark"><img src="<?php echo esc_url( $mm_uri . '/assets/mark-body.png' ); ?>" alt=""><img class="mk-e1" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""><img class="mk-e2" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""><img class="mk-h" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""></span>moin moin</p>
	<p>運営：株式会社アポポ（moin moin）<br><a href="mailto:info@moin-moin.shop">info@moin-moin.shop</a></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
