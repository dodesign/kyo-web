<?php
/**
 * カテゴリ一覧（親 Welcart Basic の category.php を置き換え）
 */

get_header();
$mm_cat    = get_queried_object();
$mm_shelf  = moinmoin_shelves();
$mm_info   = ( $mm_cat && isset( $mm_shelf[ $mm_cat->slug ] ) ) ? $mm_shelf[ $mm_cat->slug ] : null;
global $wp_query;
?>
<div id="primary" class="mm-inner mm-list">

	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span><?php echo esc_html( single_cat_title( '', false ) ); ?></nav>

	<header class="mm-list__head">
		<?php if ( $mm_info ) : ?>
			<p class="mm-en"><?php echo esc_html( $mm_info['en'] ); ?></p>
		<?php endif; ?>
		<h1><?php single_cat_title(); ?></h1>
		<?php if ( $mm_info ) : ?>
			<p class="mm-head__lead"><?php echo esc_html( $mm_info['lead'] ); ?></p>
		<?php endif; ?>
		<p class="mm-list__count"><?php echo (int) $wp_query->found_posts; ?> 点</p>
	</header>

	<nav class="mm-chips">
	<?php foreach ( $mm_shelf as $mm_slug => $mm_s ) : ?>
		<?php $mm_term = get_category_by_slug( $mm_slug ); ?>
		<?php if ( $mm_term ) : ?>
			<a href="<?php echo esc_url( get_category_link( $mm_term ) ); ?>"<?php echo ( $mm_cat && $mm_cat->slug === $mm_slug ) ? ' class="is-on"' : ''; ?>><?php echo esc_html( $mm_s['name'] ); ?></a>
		<?php endif; ?>
	<?php endforeach; ?>
	</nav>

	<?php if ( have_posts() ) : ?>
		<div class="mm-shelf mm-shelf--grid">
		<?php
		while ( have_posts() ) :
			the_post();
			if ( usces_is_item() ) :
				moinmoin_card();
			else :
				?>
				<a class="mm-card" href="<?php the_permalink(); ?>"><span class="mm-card__name"><?php the_title(); ?></span></a>
				<?php
			endif;
		endwhile;
		?>
		</div>

		<div class="mm-pager">
			<?php
			echo paginate_links( // phpcs:ignore
				array(
					'mid_size'  => 2,
					'prev_text' => '‹ 前へ',
					'next_text' => '次へ ›',
				)
			);
			?>
		</div>
	<?php else : ?>
		<p class="mm-empty">ただいま準備中です。</p>
	<?php endif; ?>

</div><!-- #primary -->
<?php
get_footer();
