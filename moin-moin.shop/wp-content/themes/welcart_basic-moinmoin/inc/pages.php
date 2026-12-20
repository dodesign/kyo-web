<?php
/**
 * 案内のページ（はじめての方へ /first/ ・ご利用ガイド /guide/ ・お問い合わせ /contact/）と、トップの部品。
 * 文章はテンプレート page-first.php / page-guide.php / page-contact.php に書いてある（Git で管理する）。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		if ( '3' === get_option( 'moinmoin_info_pages_made' ) ) {
			return;
		}
		foreach ( array( 'first' => 'はじめての方へ', 'guide' => 'ご利用ガイド', 'contact' => 'お問い合わせ', 'faq' => 'よくあるご質問', 'dollhouse-guide' => 'はじめてのドールハウス' ) as $slug => $title ) {
			if ( ! get_page_by_path( $slug ) ) {
				wp_insert_post(
					array(
						'post_type'    => 'page',
						'post_status'  => 'publish',
						'post_name'    => $slug,
						'post_title'   => $title,
						'post_content' => '',
					)
				);
			}
		}
		update_option( 'moinmoin_info_pages_made', '3' );
	},
	21
);

/* お問い合わせフォーム（商品を決めない版。送り先と仕組みは商品の問い合わせと同じ） */
function moinmoin_contact_form() {
	?>
	<form id="mm-ask-form" class="mm-ask__form mm-ask__form--page">
		<label>お名前<input type="text" name="name" required maxlength="60" autocomplete="name"></label>
		<label>メールアドレス<input type="email" name="email" required maxlength="120" autocomplete="email"></label>
		<label>お問い合わせ内容<textarea name="message" rows="7" required maxlength="2000" placeholder="ご注文のこと、商品のこと、まとめ買い・法人のご相談など。"></textarea></label>
		<input type="text" name="website" tabindex="-1" autocomplete="off" class="mm-ask__hp" aria-hidden="true">
		<button type="submit">送信する</button>
		<p class="mm-ask__msg" role="status"></p>
	</form>
	<?php
}

/* 売れている順の商品（在庫のあるもの）。トップのランキング用 */
function moinmoin_top_ids( $count = 10 ) {
	moinmoin_popular_ids( 1 );
	$map = get_transient( 'moinmoin_rank_ids' );
	if ( ! is_array( $map ) ) {
		return array();
	}
	ksort( $map );
	return array_slice( array_values( $map ), 0, $count );
}

/* 新しい商品（商品コードの頭が仕入れた年月なので、コードの大きい順） */
function moinmoin_new_ids( $count = 16 ) {
	global $wpdb;
	return array_map(
		'intval',
		$wpdb->get_col(
			"SELECT p.ID FROM {$wpdb->posts} p
			WHERE p.post_type = 'post' AND p.post_status = 'publish' AND p.post_mime_type = 'item' AND p.post_name REGEXP '^2[0-9]{3}'
			AND EXISTS ( SELECT 1 FROM {$wpdb->prefix}usces_skus s WHERE s.post_id = p.ID AND s.stock < 2 )
			ORDER BY LEFT( p.post_name, 4 ) DESC, p.ID DESC LIMIT " . (int) $count
		)
	);
}

/**
 * トップのスライド。写真は、その棚でいちばん売れている商品の写真を使う（撮り下ろしができたら img に画像の住所を入れる）。
 */
function moinmoin_hero_slides() {
	$slides = array(
		array( 'en' => 'Welcome', 'title' => "机の上に、\nちいさな楽しみを。", 'lead' => 'ドールハウスの手作りキットと、手紙まわりの雑貨のお店です。はじめての方はこちらから。', 'url' => home_url( '/first/' ), 'img' => get_stylesheet_directory_uri() . '/assets/hero.jpg', 'btn' => 'はじめての方へ' ),
		array( 'en' => 'Christmas', 'title' => "クリスマスの、\nカードと包み。", 'lead' => '飛び出すカード、シール、ラッピング袋。贈る準備をまとめてどうぞ。', 'url' => home_url( '/?s=' . rawurlencode( 'クリスマス' ) ), 'word' => 'クリスマス', 'cat' => 'paper', 'btn' => 'クリスマスの商品を見る', 'until' => '12-25' ),
	);
	$copy   = array(
		'dollhouse' => "作りはじめたら、\n止まらない。",
		'paper'     => "開いた瞬間、\nちょっと驚く。",
		'gift'      => "贈る気持ちを、\nもうひと包み。",
		'pet'       => "ちいさな家族の、\nちいさなおうち。",
		'goods'     => "身につけるもの、\n部屋に置くもの。",
	);
	foreach ( moinmoin_nav_tree() as $slug => $n ) {
		$slides[] = array( 'en' => moinmoin_shelves()[ $slug ]['en'], 'title' => $copy[ $slug ], 'lead' => $n['name'], 'url' => $n['url'], 'cat' => $slug, 'btn' => '商品を見る' );
	}
	$out = array();
	foreach ( $slides as $s ) {
		if ( ! empty( $s['until'] ) && current_time( 'm-d' ) > $s['until'] ) {
			continue;
		}
		if ( empty( $s['img'] ) ) {
			$q = array(
				'posts_per_page' => 1,
				'post_status'    => 'publish',
				'no_found_rows'  => true,
				'category_name'  => empty( $s['cat'] ) ? 'item' : $s['cat'],
				'mm_stock_first' => 1,
				'mm_sort'        => 'popular',
			);
			if ( ! empty( $s['word'] ) ) {
				$q['s'] = $s['word'];
			}
			$p = get_posts( array_merge( $q, array( 'suppress_filters' => false ) ) );
			if ( ! $p ) {
				continue;
			}
			$s['img'] = usces_the_itemImageURL( 0, 'return', $p[0] );
		}
		$out[] = $s;
	}
	return $out;
}

/* 商品コードから投稿の番号を引く */
function moinmoin_id_by_code( $code ) {
	global $wpdb;
	return (int) $wpdb->get_var( $wpdb->prepare( "SELECT i.post_id FROM {$wpdb->prefix}usces_item i INNER JOIN {$wpdb->posts} p ON p.ID = i.post_id AND p.post_status = 'publish' WHERE i.itemCode = %s LIMIT 1", $code ) );
}

/**
 * 商品説明から「対象年齢：6歳（才）以上」を外す（2026-12-20 沙織さん決定。Amazonは14歳以上で登録していて食い違うため）。
 * 元の商品マスタを直すまで、作り直しても戻らないようにここで落とす。14歳以上の表記はそのまま。
 */
add_filter(
	'the_content',
	function ( $c ) {
		if ( false === mb_strpos( $c, '対象年齢' ) ) {
			return $c;
		}
		return preg_replace( '/対象年齢\s*[：:]\s*[6６]\s*[歳才]\s*以上[ 　]*(<br\s*\/?>)?/u', '', $c );
	},
	5
);


/**
 * 全部の棚から、売れている順に少しずつ集めた商品（在庫あり）。棚が偏らないよう交互に並べる。
 */
function moinmoin_mix_ids( $per = 4 ) {
	global $wpdb;
	$cols = array();
	foreach ( array_keys( moinmoin_shelves() ) as $slug ) {
		$term = get_category_by_slug( $slug );
		if ( ! $term ) {
			continue;
		}
		$kids   = get_term_children( $term->term_id, 'category' );
		$kids[] = $term->term_id;
		$in     = implode( ',', array_map( 'intval', $kids ) );
		$cols[] = $wpdb->get_col(
			"SELECT p.ID FROM {$wpdb->posts} p
			JOIN {$wpdb->postmeta} m ON m.post_id = p.ID AND m.meta_key = 'mm_sold'
			WHERE p.post_status = 'publish' AND p.post_mime_type = 'item'
			AND EXISTS ( SELECT 1 FROM {$wpdb->prefix}usces_skus s WHERE s.post_id = p.ID AND s.stock < 2 )
			AND EXISTS ( SELECT 1 FROM {$wpdb->term_relationships} r JOIN {$wpdb->term_taxonomy} t ON t.term_taxonomy_id = r.term_taxonomy_id WHERE r.object_id = p.ID AND t.term_id IN ($in) )
			ORDER BY m.meta_value + 0 DESC, p.ID DESC LIMIT " . (int) $per
		);
	}
	$ids = array();
	for ( $i = 0; $i < $per; $i++ ) {
		foreach ( $cols as $c ) {
			if ( isset( $c[ $i ] ) ) {
				$ids[] = (int) $c[ $i ];
			}
		}
	}
	return array_values( array_unique( $ids ) );
}

/**
 * お客様の声の吹き出し。中身は inc/voices.php（array( '声', '出どころ', 'リンク' ) の並び）。空なら何も出さない。
 */
function moinmoin_voices() {
	$file = get_stylesheet_directory() . '/inc/voices.php';
	$list = file_exists( $file ) ? include $file : array();
	if ( ! is_array( $list ) || ! $list ) {
		return;
	}
	echo '<div class="mm-voices" data-mm-reveal>';
	foreach ( $list as $v ) {
		echo '<figure class="mm-voice"><blockquote>' . esc_html( $v[0] ) . '</blockquote><figcaption>';
		if ( ! empty( $v[2] ) ) {
			echo '<a href="' . esc_url( $v[2] ) . '" target="_blank" rel="noopener">' . esc_html( $v[1] ) . '</a>';
		} else {
			echo esc_html( $v[1] );
		}
		echo '</figcaption></figure>';
	}
	echo '</div>';
}
