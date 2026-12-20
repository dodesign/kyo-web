<?php
/**
 * お問い合わせ（/contact/）
 */

get_header();
?>
<div id="primary" class="mm-inner mm-doc mm-doc--narrow">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>お問い合わせ</nav>
	<header class="mm-list__head">
		<p class="mm-en">Contact</p>
		<h1>お問い合わせ</h1>
		<p class="mm-list__lead">平日 11:00〜18:00（土日祝休み）。3営業日以内にメールでお返事します。</p>
	</header>
	<p class="mm-doc__note">送料・返品などは <a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド</a> に、ドールハウスの足りないパーツは <a href="https://moin-moin.shop/dh-parts/">パーツ保証</a> にご案内があります。</p>
	<?php moinmoin_contact_form(); ?>
	<p class="mm-doc__line"><a class="mm-ask__line" href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">LINEで聞く</a><span>LINEでもスタッフがお答えします。</span></p>
</div>
<?php
get_footer();
