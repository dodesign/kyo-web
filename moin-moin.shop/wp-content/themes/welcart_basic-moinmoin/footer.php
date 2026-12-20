<?php
/**
 * フッター（親 Welcart Basic の footer.php を置き換え）
 */

?>
</div><!-- #main -->

<section class="mm-othershops">
	<h2>いつものお店でも、お買い求めいただけます</h2>
	<p>ポイントを貯めているお店や、使い慣れたお店からどうぞ。</p>
	<div class="mm-othershops__links">
	<?php foreach ( moinmoin_shops() as $mm_label => $mm_url ) : ?>
		<a href="<?php echo esc_url( $mm_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $mm_label ); ?></a>
	<?php endforeach; ?>
	</div>
</section>

<footer id="colophon" class="mm-footer" role="contentinfo">
	<div class="mm-footer__cols">
		<div><h3>送料</h3><p>全国一律 550円<br><?php echo esc_html( moinmoin_free_shipping_text() ); ?></p></div>
		<div><h3>お問い合わせ</h3><p>info@moin-moin.shop<br>平日 11:00〜18:00（土日祝休み）</p></div>
		<div><h3>パーツ保証</h3><p>ドールハウスキットの不足・破損パーツは<br><a href="https://moin-moin.shop/dh-parts/">パーツ保証のお申し込み</a>から</p></div>
		<div><h3>法人・まとめ買い</h3><p>ノベルティや卸売りのご相談を承ります。<br>メールでお問い合わせください。</p></div>
	</div>
	<?php if ( has_nav_menu( 'footer' ) ) : ?>
		<nav class="mm-footer__nav">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'footer',
				'menu_class'     => 'mm-footer__menu',
				'container'      => false,
			)
		);
		?>
		</nav>
	<?php endif; ?>
	<p class="mm-footer__logo"><span class="mm-mark"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white-body.png' ); ?>" alt=""><img class="mk-e1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white.png' ); ?>" alt=""><img class="mk-e2" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white.png' ); ?>" alt=""><img class="mk-h" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white.png' ); ?>" alt=""></span>moin moin</p>
	<p class="copyright"><?php usces_copyright(); ?></p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
