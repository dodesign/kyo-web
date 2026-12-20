<?php
/**
 * トップページ
 */

get_header();
?>
<div id="primary" class="mm-front">

	<section class="mm-hero">
		<div class="mm-hero__text">
			<p class="mm-en">New Arrival</p>
			<p class="mm-hero__title">机の上に、<br>ちいさな楽しみを。</p>
			<p class="mm-hero__lead">ドールハウスの手作りキットと、手紙まわりの雑貨。<br>細かいところまで、ついじっくり見てしまうものを集めました。</p>
			<a class="mm-btn" href="#shelf-dollhouse">商品を見る</a>
		</div>
		<div class="mm-hero__img">
			<?php // 仮の写真（assets/hero.jpg）。撮り下ろしができたら差し替える。 ?>
			<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/hero.jpg' ); ?>" alt="">
		</div>
	</section>

	<section class="mm-band">
		<div class="mm-inner">
			<div class="mm-head mm-head--center">
				<p class="mm-en">New Items</p>
				<h2>新着アイテム</h2>
			</div>
			<?php moinmoin_shelf( 'itemnew', array( 'count' => 5, 'layout' => 'grid5' ) ); ?>
		</div>
	</section>

	<?php foreach ( moinmoin_shelves() as $mm_slug => $mm_s ) : ?>
		<?php $mm_term = get_category_by_slug( $mm_slug ); ?>
		<section class="mm-inner mm-section" id="shelf-<?php echo esc_attr( $mm_slug ); ?>">
			<div class="mm-head">
				<div>
					<p class="mm-en"><?php echo esc_html( $mm_s['en'] ); ?></p>
					<h2><?php echo esc_html( $mm_s['name'] ); ?></h2>
					<p class="mm-head__lead"><?php echo esc_html( $mm_s['lead'] ); ?></p>
				</div>
				<?php if ( $mm_term ) : ?>
					<a class="mm-more" href="<?php echo esc_url( get_category_link( $mm_term ) ); ?>">すべて見る　→</a>
				<?php endif; ?>
			</div>
			<?php if ( 'dollhouse' === $mm_slug ) : ?>
				<p class="mm-note">説明書の言語はキットごとに違います。日本語説明書つきのキットには印をつけているので、はじめての方はそちらからどうぞ。組み立て中に足りないパーツや破損が見つかったときは、<a href="https://moin-moin.shop/dh-parts/">パーツ保証</a>でそのパーツをお送りします。</p>
			<?php endif; ?>
			<?php moinmoin_shelf( $mm_slug, array( 'count' => 4, 'layout' => 'grid' ) ); ?>
		</section>
	<?php endforeach; ?>

	<section class="mm-inner mm-section" id="guide">
		<div class="mm-guide">
			<h2>はじめての方へ</h2>
			<div class="mm-guide__cols">
				<div><p class="mm-en">01</p><h3>届いたあとも安心</h3><p>万一の不良や不足があったときは、交換やお取り替えで対応します。お気軽にご連絡ください。</p></div>
				<div><p class="mm-en">02</p><h3>メールでご相談</h3><p>商品のこと、まとめ買いのこと。平日11:00〜18:00に、スタッフがメールでお返事します。</p></div>
				<div><p class="mm-en">03</p><h3>国内倉庫からお届け</h3><p>ご注文の品は国内の倉庫から発送します。<?php echo esc_html( moinmoin_free_shipping_text() ); ?>です。</p></div>
			</div>
		</div>
	</section>

</div><!-- #primary -->
<?php
get_footer();
