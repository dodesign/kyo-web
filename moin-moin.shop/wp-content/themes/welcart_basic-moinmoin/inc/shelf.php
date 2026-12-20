<?php
/**
 * 商品の棚（カテゴリを指定すると商品カードが並ぶ部品）。
 * トップ・リンクページ・カテゴリ一覧・商品ページの「同じカテゴリ」は、すべてこの部品を使う。
 *
 * PHP:        moinmoin_shelf( 'paper', array( 'count' => 4, 'layout' => 'grid' ) );
 * 固定ページ: [moinmoin_shelf cat="paper" count="5" layout="scroll" price="0"]
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 商品カード1枚。ループの中（the_post() のあと）で呼ぶ。
 */
function moinmoin_card( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'price' => true,
			'rank'  => 0,
		)
	);
	usces_the_item();
	$soldout = ! usces_have_zaiko_anyone();
	echo '<a class="mm-card' . ( $soldout ? ' is-soldout' : '' ) . '" href="' . esc_url( get_permalink() ) . '">';
	echo '<span class="mm-card__img">';
	usces_the_itemImage( 0, 480, 480 );
	if ( $args['rank'] ) {
		echo '<span class="mm-card__rank">' . (int) $args['rank'] . '</span>';
	}
	if ( $soldout ) {
		echo '<span class="mm-card__soldout">売り切れ</span>';
	}
	echo '</span>';
	echo '<span class="mm-card__name">' . esc_html( usces_the_itemName( 'return' ) ) . '</span>';
	if ( $args['price'] ) {
		echo '<span class="mm-card__price">' . wp_kses_post( usces_the_firstPriceCr( 'return' ) ) . '<small>　税込</small></span>';
	}
	echo '</a>';
}

function moinmoin_shelf( $slug, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'count'   => 4,
			'layout'  => 'grid',
			'price'   => true,
			'rank'    => false,
			'exclude' => 0,
			'orderby' => 'date',
		)
	);

	$query = array(
		'category_name'       => $slug,
		'posts_per_page'      => (int) $args['count'],
		'post_status'         => 'publish',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'orderby'             => $args['orderby'],
		'mm_stock_first'      => 1,
	);
	if ( $args['exclude'] ) {
		$query['post__not_in'] = array( (int) $args['exclude'] );
	}
	$q = new WP_Query( $query );

	if ( ! $q->have_posts() ) {
		wp_reset_postdata();
		echo '<p class="mm-empty">ただいま準備中です。</p>';
		return;
	}

	$n = 0;
	echo '<div class="mm-shelf mm-shelf--' . esc_attr( $args['layout'] ) . '">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$n++;
		moinmoin_card(
			array(
				'price' => $args['price'],
				'rank'  => $args['rank'] ? $n : 0,
			)
		);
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

/**
 * カテゴリ一覧は1ページ24点。
 */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( ! is_admin() && $q->is_main_query() && $q->is_category() ) {
			$q->set( 'posts_per_page', 24 );
			$q->set( 'mm_stock_first', 1 );
		}
	}
);

/**
 * 在庫のある商品を先に並べる（mm_stock_first を付けた問い合わせだけ）。
 * Welcart は SKU を postmeta「_isku_」に入れていて、在庫状態は stock（0 在庫有り・1 僅少・2以上は買えない）。
 */
add_filter(
	'posts_clauses',
	function ( $clauses, $q ) {
		if ( ! $q->get( 'mm_stock_first' ) ) {
			return $clauses;
		}
		global $wpdb;
		$has = "( EXISTS ( SELECT 1 FROM {$wpdb->postmeta} mmsk WHERE mmsk.post_id = {$wpdb->posts}.ID AND mmsk.meta_key = '_isku_'"
			. " AND ( mmsk.meta_value LIKE '%\"stock\";s:1:\"0\"%' OR mmsk.meta_value LIKE '%\"stock\";s:1:\"1\"%'"
			. " OR mmsk.meta_value LIKE '%\"stock\";i:0;%' OR mmsk.meta_value LIKE '%\"stock\";i:1;%' ) ) )";
		$clauses['orderby'] = $has . ' DESC' . ( $clauses['orderby'] ? ', ' . $clauses['orderby'] : '' );
		return $clauses;
	},
	10,
	2
);
