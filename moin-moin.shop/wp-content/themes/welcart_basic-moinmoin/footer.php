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
	<a class="mm-linecp" href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">
		<span class="mm-linecp__en">LINE Friends</span>
		<span class="mm-linecp__main">LINEのお友だち登録で、<b>5%OFFクーポン</b>をプレゼント</span>
		<span class="mm-linecp__sub">公式サイト・Amazon・楽天市場・Qoo10、どのお店でも使えます。</span>
		<span class="mm-linecp__btn">お友だちになる　→</span>
	</a>
	<div class="mm-footer__cols">
		<div><h3>送料</h3><p>全国一律 550円<br><?php echo esc_html( moinmoin_free_shipping_text() ); ?></p></div>
		<div><h3>お問い合わせ</h3><p><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a>・<a href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">LINE</a><br>平日 11:00〜18:00（土日祝休み）</p></div>
		<div><h3>パーツ保証</h3><p>ドールハウスキットの不足・破損パーツは<br><a href="https://moin-moin.shop/dh-parts/">パーツ保証のお申し込み</a>から</p></div>
		<div><h3>法人・まとめ買い</h3><p>ノベルティや卸売りのご相談を承ります。<br><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a>からどうぞ。</p></div>
	</div>
	<nav class="mm-footer__links">
		<a href="<?php echo esc_url( home_url( '/first/' ) ); ?>">はじめての方へ</a>
		<a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド</a>
		<a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">よくあるご質問</a>
		<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせ</a>
		<a href="<?php echo esc_url( home_url( '/favorites/' ) ); ?>">お気に入り</a>
		<a href="https://moin-moin.shop/dh-parts/">パーツ保証</a>
		<a href="<?php echo esc_url( home_url( '/law/' ) ); ?>">特定商取引法に基づく表記</a>
	</nav>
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
	<p class="mm-sns">
		<?php foreach ( moinmoin_sns() as $mm_label => $mm_url ) : ?>
			<a href="<?php echo esc_url( $mm_url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $mm_label ); ?>"><?php echo moinmoin_sns_icon( $mm_label ); // phpcs:ignore ?><span><?php echo esc_html( $mm_label ); ?></span></a>
		<?php endforeach; ?>
	</p>
	<p class="mm-footer__logo"><a href="#masthead" class="mm-totop-link" aria-label="ページの上へ戻る"><span class="mm-mark"><img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white-body.png' ); ?>" alt=""><img class="mk-e1" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white.png' ); ?>" alt=""><img class="mk-e2" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white.png' ); ?>" alt=""><img class="mk-h" src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark-white.png' ); ?>" alt=""></span>moin moin</a></p>
	<p class="copyright"><?php usces_copyright(); ?></p>
</footer>

<button type="button" class="mm-totop" aria-label="ページの上へ戻る"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 14l6-6 6 6"/></svg></button>

<?php wp_footer(); ?>
</body>
</html>
