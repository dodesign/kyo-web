<?php
/**
 * 商品の棚（カテゴリを指定すると商品カードが並ぶ部品）。
 * トップページとリンクページの両方で、この1つを使う。
 *
 * PHP:        moinmoin_shelf( 'paper', array( 'count' => 4, 'layout' => 'grid' ) );
 * 固定ページ: [moinmoin_shelf cat="paper" count="5" layout="scroll" price="0"]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function moinmoin_shelf( $slug, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'count'  => 4,
			'layout' => 'grid',
			'price'  => true,
			'rank'   => false,
		)
	);

	$q = new WP_Query(
		array(
			'category_name'       => $slug,
			'posts_per_page'      => (int) $args['count'],
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	if ( ! $q->have_posts() ) {
		wp_reset_postdata();
		echo '<p class="mm-empty">ただいま準備中です。</p>';
		return;
	}

	$n = 0;
	echo '<div class="mm-shelf mm-shelf--' . esc_attr( $args['layout'] ) . '">';
	while ( $q->have_posts() ) {
		$q->the_post();
		usces_the_item();
		$n++;
		echo '<a class="mm-card" href="' . esc_url( get_permalink() ) . '">';
		echo '<span class="mm-card__img">';
		usces_the_itemImage( 0, 480, 480 );
		if ( $args['rank'] ) {
			echo '<span class="mm-card__rank">' . (int) $n . '</span>';
		}
		echo '</span>';
		echo '<span class="mm-card__name">' . esc_html( usces_the_itemName( 'return' ) ) . '</span>';
		if ( $args['price'] ) {
			echo '<span class="mm-card__price">' . wp_kses_post( usces_the_firstPriceCr( 'return' ) ) . '<small>　税込</small></span>';
		}
		echo '</a>';
	}
	echo '</div>';
	wp_reset_postdata();
}

add_shortcode(
	'moinmoin_shelf',
	function ( $atts ) {
		$atts = shortcode_atts(
			array(
				'cat'    => '',
				'count'  => 5,
				'layout' => 'scroll',
				'price'  => '1',
			),
			$atts
		);
		ob_start();
		moinmoin_shelf(
			$atts['cat'],
			array(
				'count'  => (int) $atts['count'],
				'layout' => $atts['layout'],
				'price'  => '0' !== $atts['price'],
			)
		);
		return ob_get_clean();
	}
);
