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
	$href  = get_permalink();
	$blank = '';
	if ( ! empty( $GLOBALS['mm_card_amazon'] ) ) {
		// 開店前のリンクページ：行き先は Amazon の商品ページ（番号が無い商品は Amazon のお店）。
		$mm_l  = moinmoin_other_shop_links( usces_the_itemCode( 'return' ) );
		$mm_s  = moinmoin_shops();
		$href  = isset( $mm_l['Amazonで買う'] ) ? $mm_l['Amazonで買う'] : $mm_s['Amazon店'];
		$blank = ' target="_blank" rel="noopener"';
	}
	echo '<a class="mm-card' . ( $soldout ? ' is-soldout' : '' ) . '" href="' . esc_url( $href ) . '"' . $blank . '>';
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
			'sort'    => '',
			'card'    => null,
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
		'mm_sort'             => $args['sort'],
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
		if ( $args['card'] && is_callable( $args['card'] ) ) {
			call_user_func( $args['card'], $n );
			continue;
		}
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
			$q->set( 'mm_sort', moinmoin_sort_now() );
		}
	}
);

/**
 * 在庫のある商品を先に並べる（mm_stock_first を付けた問い合わせだけ）。
 * Welcart は SKU を表 usces_skus に入れていて、在庫状態は stock（0 在庫有り・1 僅少・2以上は買えない）。
 */
add_filter(
	'posts_clauses',
	function ( $clauses, $q ) {
		if ( ! $q->get( 'mm_stock_first' ) ) {
			return $clauses;
		}
		global $wpdb;
		$has = "( EXISTS ( SELECT 1 FROM {$wpdb->prefix}usces_skus mmsk WHERE mmsk.post_id = {$wpdb->posts}.ID AND mmsk.stock < 2 ) )";
		$sort = $q->get( 'mm_sort' );
		if ( 'popular' === $sort ) {
			$clauses['orderby'] = "( SELECT CAST( mmpm.meta_value AS UNSIGNED ) FROM {$wpdb->postmeta} mmpm WHERE mmpm.post_id = {$wpdb->posts}.ID AND mmpm.meta_key = 'mm_sold' LIMIT 1 ) DESC, {$wpdb->posts}.post_date DESC";
		} elseif ( 'price_asc' === $sort || 'price_desc' === $sort ) {
			$clauses['orderby'] = "( SELECT MIN( mmpr.price ) FROM {$wpdb->prefix}usces_skus mmpr WHERE mmpr.post_id = {$wpdb->posts}.ID ) " . ( 'price_asc' === $sort ? 'ASC' : 'DESC' );
		} elseif ( 'new' === $sort ) {
			$clauses['orderby'] = "LEFT( {$wpdb->posts}.post_name, 4 ) DESC, {$wpdb->posts}.ID DESC";
		}
		$clauses['orderby'] = $has . ' DESC' . ( $clauses['orderby'] ? ', ' . $clauses['orderby'] : '' );
		return $clauses;
	},
	10,
	2
);

/**
 * 一覧の並び順。最初は人気順（Amazonの販売数。06_人気順の送信.py が商品ごとに mm_sold を入れる）。
 */
function moinmoin_sorts() {
	return array(
		'popular'    => '人気順',
		'new'        => '新着順',
		'price_asc'  => '価格の安い順',
		'price_desc' => '価格の高い順',
	);
}

function moinmoin_sort_now() {
	$s = isset( $_GET['sort'] ) ? sanitize_key( wp_unslash( $_GET['sort'] ) ) : '';
	$a = moinmoin_sorts();
	return isset( $a[ $s ] ) ? $s : 'popular';
}

function moinmoin_sort_select() {
	$now = moinmoin_sort_now();
	echo '<form class="mm-sort" method="get"><label>並び順 <select name="sort" onchange="this.form.submit()">';
	foreach ( moinmoin_sorts() as $k => $label ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $now, $k, false ) . '>' . esc_html( $label ) . '</option>';
	}
	echo '</select></label><noscript><button type="submit">変更</button></noscript></form>';
}

add_filter(
	'paginate_links',
	function ( $link ) {
		return ( is_category() && 'popular' !== moinmoin_sort_now() ) ? add_query_arg( 'sort', moinmoin_sort_now(), remove_query_arg( 'sort', $link ) ) : $link;
	}
);
