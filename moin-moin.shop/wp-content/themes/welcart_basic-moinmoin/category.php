<?php
/**
 * カテゴリ一覧（親 Welcart Basic の category.php を置き換え）
 */

get_header();
$mm_cat    = get_queried_object();
$mm_shelf  = moinmoin_shelves();
/* 棚（親）と、その下の小分類 */
$mm_top = $mm_cat;
if ( $mm_cat && ! isset( $mm_shelf[ $mm_cat->slug ] ) && $mm_cat->parent ) {
	$mm_p = get_category( $mm_cat->parent );
	if ( $mm_p && isset( $mm_shelf[ $mm_p->slug ] ) ) {
		$mm_top = $mm_p;
	}
}
$mm_info = ( $mm_top && isset( $mm_shelf[ $mm_top->slug ] ) ) ? $mm_shelf[ $mm_top->slug ] : null;
$mm_subs = $mm_info ? get_categories( array( 'parent' => $mm_top->term_id, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ) ) : array();
global $wp_query;
?>
<div id="primary" class="mm-inner mm-list">

	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span><?php if ( $mm_top && $mm_cat && $mm_top->term_id !== $mm_cat->term_id ) : ?><a href="<?php echo esc_url( get_category_link( $mm_top ) ); ?>"><?php echo esc_html( $mm_top->name ); ?></a><span>›</span><?php endif; ?><?php echo esc_html( single_cat_title( '', false ) ); ?></nav>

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
			<a href="<?php echo esc_url( get_category_link( $mm_term ) ); ?>"<?php echo ( $mm_top && $mm_top->slug === $mm_slug ) ? ' class="is-on"' : ''; ?>><?php echo esc_html( $mm_s['name'] ); ?></a>
		<?php endif; ?>
	<?php endforeach; ?>
	</nav>

	<?php if ( $mm_top && 'dollhouse' === $mm_top->slug ) : ?>
	<a class="mm-dhg__entry" href="<?php echo esc_url( home_url( '/dollhouse-guide/' ) ); ?>"><b>はじめてのドールハウス</b><span>不器用でも作れる？ どれから始める？　→</span></a>
	<?php endif; ?>

	<?php if ( $mm_subs ) : ?>
	<nav class="mm-subcats">
		<a href="<?php echo esc_url( get_category_link( $mm_top ) ); ?>"<?php echo ( $mm_top->term_id === $mm_cat->term_id ) ? ' class="is-on"' : ''; ?>>すべて</a>
		<?php foreach ( $mm_subs as $mm_sub ) : ?>
			<a href="<?php echo esc_url( get_category_link( $mm_sub ) ); ?>"<?php echo ( $mm_sub->term_id === $mm_cat->term_id ) ? ' class="is-on"' : ''; ?>><?php echo esc_html( $mm_sub->name ); ?><small><?php echo (int) $mm_sub->count; ?></small></a>
		<?php endforeach; ?>
	</nav>
	<?php endif; ?>

	<?php if ( have_posts() ) : ?>
		<?php moinmoin_sort_select(); ?>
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
