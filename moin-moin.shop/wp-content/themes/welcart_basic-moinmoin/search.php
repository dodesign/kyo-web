<?php
/**
 * 検索結果
 */

get_header();
global $wp_query;
?>
<div id="primary" class="mm-inner mm-list">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>検索結果</nav>
	<header class="mm-list__head">
		<p class="mm-en">Search</p>
		<h1>「<?php echo esc_html( get_search_query() ); ?>」の商品</h1>
		<p class="mm-list__count"><?php echo (int) $wp_query->found_posts; ?> 点</p>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="mm-shelf mm-shelf--grid">
			<?php
			while ( have_posts() ) :
				the_post();
				moinmoin_card();
			endwhile;
			?>
		</div>
		<?php
		$mm_links = paginate_links(
			array(
				'mid_size'  => 1,
				'prev_text' => '‹ 前へ',
				'next_text' => '次へ ›',
			)
		);
		if ( $mm_links ) {
			echo '<nav class="mm-pager">' . wp_kses_post( $mm_links ) . '</nav>';
		}
		?>
	<?php else : ?>
		<p class="mm-empty">見つかりませんでした。言葉を短くするか、下の言葉から探してみてください。</p>
	<?php endif; ?>
</div>
<?php moinmoin_explore(); ?>
<?php
get_footer();
