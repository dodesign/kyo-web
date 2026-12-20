<?php
/**
 * トップページ
 */

get_header();
?>
<div id="primary" class="mm-front">

	<?php $mm_slides = moinmoin_hero_slides(); ?>
	<section class="mm-heroes" aria-label="お店のおすすめ" aria-roledescription="カルーセル">
		<?php foreach ( $mm_slides as $mm_i => $mm_sl ) : ?>
		<a class="mm-hero mm-hero--<?php echo esc_attr( $mm_sl['tone'] ); ?><?php echo 0 === $mm_i ? ' is-on' : ''; ?>" href="<?php echo esc_url( $mm_sl['url'] ); ?>">
			<span class="mm-hero__text">
				<span class="mm-en">
					<svg aria-hidden="true" width="23" height="22" viewBox="0 0 24 22" fill="currentColor">
						<ellipse cx="4" cy="9" rx="2.2" ry="3" transform="rotate(-26 4 9)"/><ellipse cx="9" cy="5" rx="2.2" ry="3.2"/>
						<ellipse cx="15" cy="5" rx="2.2" ry="3.2"/><ellipse cx="20" cy="9" rx="2.2" ry="3" transform="rotate(26 20 9)"/>
						<path d="M12 10C8 10 2 18 7 20Q9 21 12 19.5Q15 21 17 20C22 18 16 10 12 10Z"/>
					</svg>
					<?php echo esc_html( $mm_sl['en'] ); ?>
				</span>
				<span class="mm-hero__title"><?php echo nl2br( esc_html( $mm_sl['title'] ) ); ?></span>
				<span class="mm-hero__lead"><?php echo esc_html( $mm_sl['lead'] ); ?></span>
				<span class="mm-btn"><?php echo esc_html( $mm_sl['btn'] ); ?><span aria-hidden="true">→</span></span>
			</span>
			<span class="mm-hero__img">
				<img <?php echo $mm_i ? 'data-src' : 'fetchpriority="high" src'; ?>="<?php echo esc_url( $mm_sl['img'] ); ?>" alt="">
			</span>
		</a>
		<?php endforeach; ?>
		<?php if ( count( $mm_slides ) > 1 ) : ?>
		<div class="mm-heroes__controls" hidden>
			<div class="mm-heroes__dots">
				<?php foreach ( $mm_slides as $mm_i => $mm_sl ) : ?>
				<button type="button" aria-label="<?php echo (int) $mm_i + 1; ?>枚目　<?php echo esc_attr( str_replace( "\n", '', $mm_sl['title'] ) ); ?>" aria-current="<?php echo $mm_i ? 'false' : 'true'; ?>"></button>
				<?php endforeach; ?>
			</div>
			<button class="mm-heroes__pause" type="button" aria-label="自動再生を止める"></button>
		</div>
		<?php endif; ?>
	</section>

	<?php $mm_top = moinmoin_top_ids( 10 ); ?>
	<?php if ( $mm_top ) : ?>
	<section class="mm-section mm-flowsec">
		<div class="mm-head mm-head--center">
			<p class="mm-en">Ranking</p>
			<h2>売れ筋ランキング</h2>
		</div>
		<div class="mm-flow"><?php moinmoin_cards_by_ids( $mm_top, 'flow', true ); ?></div>
	</section>
	<?php endif; ?>

	<section class="mm-band mm-flowsec">
		<div class="mm-head mm-head--center">
			<p class="mm-en">New Items</p>
			<h2>新着アイテム</h2>
		</div>
		<div class="mm-flow"><?php moinmoin_cards_by_ids( moinmoin_new_ids( 16 ), 'flow' ); ?></div>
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
				<p class="mm-note">説明書の言語はキットごとに違います。日本語説明書つきのキットには印をつけているので、はじめての方はそちらからどうぞ。組み立て中に足りないパーツや破損が見つかったときは、<a href="https://moin-moin.shop/dh-parts/">パーツ保証</a>でそのパーツをお送りします。　<a href="<?php echo esc_url( home_url( '/dollhouse-guide/' ) ); ?>">はじめてのドールハウス　→</a></p>
			<?php endif; ?>
			<?php moinmoin_shelf( $mm_slug, array( 'count' => 6, 'layout' => 'five', 'orderby' => 'none', 'sort' => 'popular' ) ); ?>
		</section>
	<?php endforeach; ?>

	<section class="mm-inner mm-section" id="guide">
		<div class="mm-guide">
			<h2>はじめまして、moin moin です！</h2>
			<div class="mm-guide__cols">
				<div><p class="mm-en">01</p><h3>届いたあとも安心</h3><p>万一の不良や不足があったときは、交換やお取り替えで対応します。お気軽にご連絡ください。</p></div>
				<div><p class="mm-en">02</p><h3>フォームとLINEでご相談</h3><p>商品のこと、まとめ買いのこと。平日11:00〜18:00に、スタッフがお返事します。</p></div>
				<div><p class="mm-en">03</p><h3>国内倉庫から最短当日出荷</h3><p>ご注文の品は国内の倉庫から発送します。<?php echo esc_html( moinmoin_free_shipping_text() ); ?>です。</p></div>
			</div>
			<p class="mm-guide__more"><a class="mm-more" href="<?php echo esc_url( home_url( '/first/' ) ); ?>">くわしく見る　→</a>　　<a class="mm-more" href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド　→</a></p>
		</div>
	</section>

</div><!-- #primary -->
<?php
get_footer();
