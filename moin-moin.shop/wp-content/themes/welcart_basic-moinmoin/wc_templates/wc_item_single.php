<?php
/**
 * 商品ページ（親 Welcart Basic の wc_templates/wc_item_single.php を置き換え）
 */

get_header();
?>
<div id="primary" class="mm-inner mm-item">
<?php
if ( have_posts() ) :
	the_post();
	usces_remove_filter();
	usces_the_item();
	usces_have_skus();

	$mm_genre = null;
	foreach ( get_the_category() as $mm_c ) {
		$mm_all = moinmoin_shelves();
		if ( isset( $mm_all[ $mm_c->slug ] ) ) {
			$mm_genre = $mm_c;
			break;
		}
	}
	$mm_sub = usces_get_itemSubImageNums();
	?>
	<nav class="mm-crumb">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>
		<?php if ( $mm_genre ) : ?>
			<a href="<?php echo esc_url( get_category_link( $mm_genre ) ); ?>"><?php echo esc_html( $mm_genre->name ); ?></a><span>›</span>
		<?php endif; ?>
		<?php echo esc_html( mb_strimwidth( usces_the_itemName( 'return' ), 0, 48, '…' ) ); ?>
	</nav>

	<article <?php post_class( 'mm-item__wrap' ); ?> id="post-<?php the_ID(); ?>">

		<div class="mm-gallery">
			<div class="mm-gallery__main">
				<img id="mm-main-img" src="<?php usces_the_itemImageURL( 0 ); ?>" alt="<?php echo esc_attr( usces_the_itemName( 'return' ) ); ?>">
				<?php if ( ! empty( $mm_sub ) ) : ?>
				<button type="button" class="mm-gallery__arrow is-prev" aria-label="前の写真"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
				<button type="button" class="mm-gallery__arrow is-next" aria-label="次の写真"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
				<span class="mm-gallery__count"><b>1</b> / <?php echo count( $mm_sub ) + 1; ?></span>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $mm_sub ) ) : ?>
			<div class="mm-gallery__thumbs">
				<button type="button" class="is-on" data-src="<?php usces_the_itemImageURL( 0 ); ?>"><?php usces_the_itemImage( 0, 150, 150, $post ); ?></button>
				<?php foreach ( $mm_sub as $mm_id ) : ?>
					<button type="button" data-src="<?php usces_the_itemImageURL( $mm_id ); ?>"><?php usces_the_itemImage( $mm_id, 150, 150, $post ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
		</div>

		<div class="mm-buy">
			<h1 class="mm-buy__name"><?php usces_the_itemName(); ?></h1>
			<button type="button" class="mm-fav" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7.6a4.3 4.3 0 0 1 7.5 2.7c0 5.6-7.5 10.2-7.5 10.2z"/></svg><span>お気に入りに入れる</span></button>
			<p class="mm-buy__code">商品番号　<?php usces_the_itemCode(); ?></p>
			<?php wel_campaign_message(); ?>

			<form action="<?php echo esc_url( USCES_CART_URL ); ?>" method="post">
			<?php do { ?>
				<div class="skuform">
				<?php if ( '' !== usces_the_itemSkuDisp( 'return' ) ) : ?>
					<div class="skuname"><?php usces_the_itemSkuDisp(); ?></div>
				<?php endif; ?>
					<?php do_action( 'usces_theme_item_single_before_options' ); ?>
				<?php if ( usces_is_options() ) : ?>
					<dl class="item-option">
					<?php while ( usces_have_options() ) : ?>
						<dt><?php usces_the_itemOptName(); ?></dt>
						<dd><?php usces_the_itemOption( usces_getItemOptName(), '' ); ?></dd>
					<?php endwhile; ?>
					</dl>
				<?php endif; ?>

					<p class="mm-buy__price">
					<?php if ( usces_the_itemCprice( 'return' ) > 0 ) : ?>
						<span class="mm-buy__cprice"><?php usces_the_itemCpriceCr(); ?></span>
					<?php endif; ?>
						<?php usces_the_itemPriceCr(); ?><small>税込</small>
					</p>
					<?php $mm_cp = (int) floor( (float) usces_the_itemPrice( 'return' ) * 0.95 ); ?>
					<?php
					if ( empty( $GLOBALS['mm_ld'] ) ) {
						$GLOBALS['mm_ld'] = array(
							'price'  => (int) usces_the_itemPrice( 'return' ),
							'stock'  => (bool) usces_have_zaiko(),
							'code'   => usces_the_itemCode( 'return' ),
							'images' => array( usces_the_itemImageURL( 0, 'return' ) ),
						);
					}
					?>
					<?php $mm_pt = (int) floor( (float) usces_the_itemPrice( 'return' ) * 0.01 ); ?>
					<?php if ( $mm_pt > 0 ) : ?>
					<p class="mm-buy__point">会員登録で <b><?php echo esc_html( number_format( $mm_pt ) ); ?>ポイント</b>（1%）たまります</p>
					<?php endif; ?>
					<?php if ( $mm_cp > 0 ) : ?>
					<p class="mm-buy__linecp"><a href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">LINE友だちクーポン利用で</a> <b>¥<?php echo esc_html( number_format( $mm_cp ) ); ?></b><small>税込・5%OFF</small></p>
					<?php endif; ?>
					<?php if ( (float) usces_the_itemPrice( 'return' ) >= moinmoin_free_shipping_min() ) : ?>
					<p class="mm-buy__ship mm-buy__ship--free"><b>送料無料</b>　最短当日出荷</p>
					<?php else : ?>
					<p class="mm-buy__ship">送料 全国一律550円　／　<?php echo esc_html( moinmoin_free_shipping_text() ); ?></p>
					<?php endif; ?>

				<?php if ( ! usces_have_zaiko() ) : ?>
					<p class="mm-buy__soldout">ただいま売り切れです。</p>
				<?php else : ?>
					<div class="mm-buy__cart">
						<label class="mm-buy__qty">数量 <?php usces_the_itemQuant(); ?></label>
						<?php if ( moinmoin_order_closed() ) : ?><button type="button" class="mm-buy__closed" disabled>カートに入れる</button><?php else : ?><?php usces_the_itemSkuButton( 'カートに入れる', 0 ); ?><?php endif; ?>
					</div>
				<?php endif; ?>
					<div class="error_message"><?php usces_singleitem_error_message( $post->ID, usces_the_itemSku( 'return' ) ); ?></div>
				</div>
			<?php } while ( usces_have_skus() ); ?>
				<?php do_action( 'usces_action_single_item_inform' ); ?>
			</form>

			<?php do_action( 'usces_action_single_item_outform' ); ?>

			<?php moinmoin_ask_block(); ?>

			<ul class="mm-buy__notes">
				<li>ご注文の品は国内の倉庫からお届けします。</li>
				<li>不良や不足があったときは、交換・お取り替えで対応します。</li>
				<?php if ( $mm_genre && 'dollhouse' === $mm_genre->slug ) : ?>
					<li>組み立て中に足りないパーツや破損が見つかったときは、<a href="https://moin-moin.shop/dh-parts/">パーツ保証</a>をご利用ください。</li>
				<?php endif; ?>
			</ul>
		</div>

		<section class="mm-desc">
			<h2>商品について</h2>
			<?php moinmoin_item_video( get_the_ID() ); ?>
			<div class="mm-desc__body"><?php the_content(); ?></div>
			<?php if ( ! empty( $mm_sub ) ) : ?>
			<div class="mm-photos">
				<?php foreach ( $mm_sub as $mm_id ) : ?>
					<img src="<?php usces_the_itemImageURL( $mm_id ); ?>" alt="<?php echo esc_attr( usces_the_itemName( 'return' ) ); ?>" loading="lazy">
				<?php endforeach; ?>
			</div>
			<?php endif; ?>
			<?php moinmoin_common_images( $mm_genre ? $mm_genre->slug : '' ); ?>
			<?php moinmoin_item_keywords( get_the_ID() ); ?>
		</section>

	</article>

	<?php if ( $mm_genre ) : ?>
	<section class="mm-section">
		<div class="mm-head">
			<div><p class="mm-en">More Items</p><h2>同じカテゴリの商品</h2></div>
			<a class="mm-more" href="<?php echo esc_url( get_category_link( $mm_genre ) ); ?>">すべて見る　→</a>
		</div>
		<?php
		moinmoin_shelf(
			$mm_genre->slug,
			array(
				'count'   => 6,
				'layout'  => 'six',
				'exclude' => get_the_ID(),
				'orderby' => 'rand',
			)
		);
		?>
	</section>
	<?php endif; ?>

	<?php
	$mm_pid = get_the_ID();
	list( $mm_rec, $mm_hit ) = moinmoin_recommend_ids( $mm_pid, 6 );
	if ( $mm_rec ) :
		?>
	<section class="mm-section">
		<div class="mm-head">
			<div><p class="mm-en">For You</p><h2><?php echo $mm_hit >= 3 ? 'この商品を見た人は、こんな商品も見ています' : 'あなたへのおすすめ'; ?></h2></div>
		</div>
		<?php moinmoin_cards_by_ids( $mm_rec, 'six' ); ?>
	</section>
	<?php endif; ?>

	<?php
	$mm_pop = moinmoin_popular_ids( 6, $mm_pid );
	if ( $mm_pop ) :
		?>
	<section class="mm-section">
		<div class="mm-head">
			<div><p class="mm-en">Popular</p><h2>人気の商品</h2></div>
		</div>
		<?php moinmoin_cards_by_ids( $mm_pop, 'six' ); ?>
	</section>
	<?php endif; ?>

	<section class="mm-section is-empty" data-mm-wrap>
		<div class="mm-head">
			<div><p class="mm-en">Recently Viewed</p><h2>最近見た商品</h2></div>
		</div>
		<div data-mm-cards="history" data-count="6"></div>
	</section>


<?php else : ?>
	<p class="mm-empty">商品が見つかりませんでした。</p>
<?php endif; ?>
</div><!-- #primary -->
<?php
moinmoin_explore();
get_footer();
