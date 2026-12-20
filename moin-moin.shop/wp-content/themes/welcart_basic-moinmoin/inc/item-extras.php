<?php
/**
 * 商品ページを離れさせないための部品。
 *   ・お気に入り／最近見た商品（お客様のブラウザに覚えさせる。会員登録は要らない）
 *   ・「この商品を見た人は」… 続けて見られた商品の組を表 mm_coview に数えていく
 *   ・人気商品 … Amazonの販売数の順位（オプション moinmoin_rank。06_人気順の送信.py が入れる）
 *   ・商品についての問い合わせ（その場で開くフォーム → 店のメールへ）
 *   ・検索の入口（よく探される言葉・モチーフ・カテゴリ）
 *   ・検索は商品だけを対象にし、商品コードでも当たるようにする
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MOINMOIN_LINE_URL', 'https://page.line.me/moinmoin' );
define( 'MOINMOIN_ASK_TO', 'info@moin-moin.shop' );

/* ---------- 表 ---------- */
add_action(
	'init',
	function () {
		if ( '1' === get_option( 'moinmoin_coview_table' ) ) {
			return;
		}
		global $wpdb;
		$wpdb->query(
			"CREATE TABLE IF NOT EXISTS {$wpdb->prefix}mm_coview (
				a BIGINT UNSIGNED NOT NULL,
				b BIGINT UNSIGNED NOT NULL,
				n INT UNSIGNED NOT NULL DEFAULT 0,
				PRIMARY KEY (a, b)
			) " . $wpdb->get_charset_collate()
		);
		update_option( 'moinmoin_coview_table', '1' );
	}
);

/* ---------- 画面側のスクリプト ---------- */
add_action(
	'wp_enqueue_scripts',
	function () {
		$js = get_stylesheet_directory() . '/assets/item.js';
		wp_enqueue_script( 'moinmoin-item', get_stylesheet_directory_uri() . '/assets/item.js', array(), file_exists( $js ) ? filemtime( $js ) : '1', true );
		wp_localize_script(
			'moinmoin-item',
			'MM',
			array(
				'ajax'  => admin_url( 'admin-ajax.php' ),
				'nonce' => wp_create_nonce( 'mm_item' ),
				'id'    => ( is_single() && function_exists( 'usces_is_item' ) && usces_is_item() ) ? get_the_ID() : 0,
			)
		);
	},
	20
);

/* ---------- 商品の番号の並びからカードを出す ---------- */
function moinmoin_clean_ids( $raw, $max ) {
	$ids = array();
	foreach ( explode( ',', (string) $raw ) as $v ) {
		$v = (int) $v;
		if ( $v > 0 && ! in_array( $v, $ids, true ) ) {
			$ids[] = $v;
		}
	}
	return array_slice( $ids, 0, $max );
}

function moinmoin_cards_by_ids( $ids, $layout = 'six', $rank = false ) {
	if ( ! $ids ) {
		return 0;
	}
	$q = new WP_Query(
		array(
			'post__in'            => $ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => count( $ids ),
			'post_status'         => 'publish',
			'category_name'       => 'item',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	$n = 0;
	if ( $q->have_posts() ) {
		echo '<div class="mm-shelf mm-shelf--' . esc_attr( $layout ) . '">';
		while ( $q->have_posts() ) {
			$q->the_post();
			$n++;
			moinmoin_card( array( 'rank' => $rank ? $n : 0 ) );
		}
		echo '</div>';
	}
	wp_reset_postdata();
	return $n;
}

function moinmoin_ajax_cards() {
	$ids = moinmoin_clean_ids( isset( $_POST['ids'] ) ? wp_unslash( $_POST['ids'] ) : '', 24 );
	ob_start();
	moinmoin_cards_by_ids( $ids, isset( $_POST['layout'] ) && 'grid' === $_POST['layout'] ? 'grid' : 'six' );
	wp_send_json_success( ob_get_clean() );
}
add_action( 'wp_ajax_mm_cards', 'moinmoin_ajax_cards' );
add_action( 'wp_ajax_nopriv_mm_cards', 'moinmoin_ajax_cards' );

/* ---------- 続けて見られた商品を数える ---------- */
function moinmoin_ajax_view() {
	global $wpdb;
	$id   = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
	$prev = moinmoin_clean_ids( isset( $_POST['prev'] ) ? wp_unslash( $_POST['prev'] ) : '', 5 );
	if ( $id && $prev && check_ajax_referer( 'mm_item', 'nonce', false ) && 'publish' === get_post_status( $id ) ) {
		foreach ( $prev as $p ) {
			if ( $p === $id || 'publish' !== get_post_status( $p ) ) {
				continue;
			}
			foreach ( array( array( $id, $p ), array( $p, $id ) ) as $pair ) {
				$wpdb->query( $wpdb->prepare( "INSERT INTO {$wpdb->prefix}mm_coview (a, b, n) VALUES (%d, %d, 1) ON DUPLICATE KEY UPDATE n = n + 1", $pair[0], $pair[1] ) );
			}
		}
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_mm_view', 'moinmoin_ajax_view' );
add_action( 'wp_ajax_nopriv_mm_view', 'moinmoin_ajax_view' );

/**
 * 在庫のある公開中の商品だけ、条件に合うものを順不同で返す。
 */
function moinmoin_random_ids( $where_sql, $limit ) {
	global $wpdb;
	return array_map(
		'intval',
		$wpdb->get_col(
			"SELECT p.ID FROM {$wpdb->posts} p
			WHERE p.post_type = 'post' AND p.post_status = 'publish' AND p.post_mime_type = 'item'
			AND EXISTS ( SELECT 1 FROM {$wpdb->prefix}usces_skus s WHERE s.post_id = p.ID AND s.stock < 2 )
			AND {$where_sql} ORDER BY RAND() LIMIT " . (int) $limit
		)
	);
}

/**
 * おすすめ。続けて見られた記録が多い順。足りない分は同じ小分類から足す。
 * 戻り値: array( 番号の並び, 記録から出せた数 )
 */
function moinmoin_recommend_ids( $post_id, $count ) {
	global $wpdb;
	$ids = array_map(
		'intval',
		$wpdb->get_col(
			$wpdb->prepare(
				"SELECT c.b FROM {$wpdb->prefix}mm_coview c INNER JOIN {$wpdb->posts} p ON p.ID = c.b AND p.post_status = 'publish'
				WHERE c.a = %d AND EXISTS ( SELECT 1 FROM {$wpdb->prefix}usces_skus s WHERE s.post_id = c.b AND s.stock < 2 )
				ORDER BY c.n DESC LIMIT %d",
				$post_id,
				$count
			)
		)
	);
	$hit = count( $ids );
	if ( $hit < $count ) {
		$shelves = moinmoin_shelves();
		$sub     = 0;
		$top     = 0;
		foreach ( get_the_category( $post_id ) as $c ) {
			if ( isset( $shelves[ $c->slug ] ) ) {
				$top = (int) $c->term_id;
			} elseif ( $c->parent && ! in_array( $c->slug, array( 'item', 'itemgenre', 'itemreco', 'itemnew' ), true ) ) {
				$sub = (int) $c->term_id;
			}
		}
		foreach ( array( $sub, $top ) as $term ) {
			if ( ! $term || count( $ids ) >= $count ) {
				continue;
			}
			$skip = implode( ',', array_merge( array( (int) $post_id ), $ids ) );
			$more = moinmoin_random_ids(
				"p.ID NOT IN ({$skip}) AND p.ID IN ( SELECT tr.object_id FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id WHERE tt.term_id = " . (int) $term . ' )',
				$count - count( $ids )
			);
			$ids  = array_merge( $ids, $more );
		}
	}
	return array( $ids, $hit );
}

/**
 * 人気商品。販売数の順位から、毎回ちがう顔ぶれで選ぶ。
 * 1〜10位から2点、11〜20位から1点、21〜30位から1点、31〜100位から残り。
 */
function moinmoin_popular_ids( $count = 6, $exclude = 0 ) {
	global $wpdb;
	$rank = get_option( 'moinmoin_rank' );
	if ( ! is_array( $rank ) || ! $rank ) {
		return array();
	}
	$map = get_transient( 'moinmoin_rank_ids' );
	if ( ! is_array( $map ) ) {
		$rows = $wpdb->get_results(
			"SELECT LOWER(i.itemCode) AS code, p.ID AS id FROM {$wpdb->prefix}usces_item i INNER JOIN {$wpdb->posts} p ON p.ID = i.post_id
			WHERE p.post_status = 'publish' AND EXISTS ( SELECT 1 FROM {$wpdb->prefix}usces_skus s WHERE s.post_id = p.ID AND s.stock < 2 )",
			ARRAY_A
		);
		$by   = array();
		foreach ( $rows as $r ) {
			$by[ $r['code'] ] = (int) $r['id'];
		}
		$map = array();
		foreach ( array_values( $rank ) as $i => $code ) {
			$code = strtolower( $code );
			if ( isset( $by[ $code ] ) ) {
				$map[ $i + 1 ] = $by[ $code ];
			}
		}
		set_transient( 'moinmoin_rank_ids', $map, HOUR_IN_SECONDS );
	}
	$bands = array( array( 1, 10, 2 ), array( 11, 20, 1 ), array( 21, 30, 1 ), array( 31, 100, max( 0, $count - 4 ) ) );
	$out   = array();
	$rest  = array();
	foreach ( $bands as $b ) {
		$pool = array();
		foreach ( $map as $pos => $id ) {
			if ( $pos >= $b[0] && $pos <= $b[1] && $id !== (int) $exclude ) {
				$pool[] = $id;
			}
		}
		shuffle( $pool );
		$out  = array_merge( $out, array_slice( $pool, 0, $b[2] ) );
		$rest = array_merge( $rest, array_slice( $pool, $b[2] ) );
	}
	shuffle( $rest );
	$out = array_values( array_unique( array_merge( $out, $rest ) ) );
	return array_slice( $out, 0, $count );
}

/* ---------- 動画 ---------- */
function moinmoin_item_video( $post_id ) {
	$url = trim( (string) get_post_meta( $post_id, 'mm_video', true ) );
	if ( '' === $url ) {
		return;
	}
	if ( preg_match( '~(?:youtu\.be/|youtube\.com/(?:watch\?v=|shorts/|embed/))([A-Za-z0-9_-]{6,})~', $url, $m ) ) {
		echo '<div class="mm-video"><iframe src="https://www.youtube-nocookie.com/embed/' . esc_attr( $m[1] ) . '?rel=0" title="商品の動画" loading="lazy" allow="accelerometer; encrypted-media; picture-in-picture" allowfullscreen></iframe></div>';
	} else {
		echo '<div class="mm-video"><video src="' . esc_url( $url ) . '" controls playsinline preload="metadata"></video></div>';
	}
}

/* ---------- 問い合わせ ---------- */
function moinmoin_ajax_ask() {
	if ( ! check_ajax_referer( 'mm_item', 'nonce', false ) ) {
		wp_send_json_error( 'ページを開き直してから、もう一度お試しください。' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success();
	}
	$name  = sanitize_text_field( isset( $_POST['name'] ) ? wp_unslash( $_POST['name'] ) : '' );
	$mail  = sanitize_email( isset( $_POST['email'] ) ? wp_unslash( $_POST['email'] ) : '' );
	$body  = trim( sanitize_textarea_field( isset( $_POST['message'] ) ? wp_unslash( $_POST['message'] ) : '' ) );
	$id    = isset( $_POST['id'] ) ? (int) $_POST['id'] : 0;
	if ( '' === $name || ! is_email( $mail ) || mb_strlen( $body ) < 5 ) {
		wp_send_json_error( 'お名前・メールアドレス・お問い合わせ内容をご記入ください。' );
	}
	if ( mb_strlen( $body ) > 2000 ) {
		wp_send_json_error( 'お問い合わせ内容は2000文字までにしてください。' );
	}
	$key = 'mm_ask_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' );
	$cnt = (int) get_transient( $key );
	if ( $cnt >= 3 ) {
		wp_send_json_error( '続けて送信されています。少し時間をおいてからお試しください。' );
	}
	set_transient( $key, $cnt + 1, 10 * MINUTE_IN_SECONDS );

	$title = $id ? get_the_title( $id ) : '';
	global $wpdb;
	$code  = $id ? (string) $wpdb->get_var( $wpdb->prepare( "SELECT itemCode FROM {$wpdb->prefix}usces_item WHERE post_id = %d", $id ) ) : '';
	$text  = ( $id ? '商品ページ' : 'お問い合わせフォーム' ) . "から問い合わせが届きました。\n\n"
		. 'お名前: ' . $name . "\n"
		. 'メール: ' . $mail . "\n"
		. '商品: ' . $title . ( $code ? '（' . $code . '）' : '' ) . "\n"
		. 'ページ: ' . ( $id ? get_permalink( $id ) : '' ) . "\n\n"
		. "――――――――――\n" . $body . "\n――――――――――\n\n"
		. 'このメールに返信すると、お客様へ届きます。';
	/* 差出人をお店のアドレスにする（初期値の wordpress@ だと迷惑メールに入った。ask-from-v1） */
	$mm_from = function () {
		return 'info@moin-moin.shop';
	};
	$mm_name = function () use ( $name ) {
		return $name . ' 様（公式サイト）';
	};
	add_filter( 'wp_mail_from', $mm_from, 99 );
	add_filter( 'wp_mail_from_name', $mm_name, 99 );
	$ok    = wp_mail(
		MOINMOIN_ASK_TO,
		$id ? '【商品の問い合わせ】' . mb_strimwidth( $title, 0, 40, '…' ) : '【お問い合わせ】' . $name . ' 様',
		$text,
		array( 'Reply-To: ' . $name . ' <' . $mail . '>' )
	);
	if ( ! $ok ) {
		wp_send_json_error( '送信できませんでした。お手数ですが LINE か ' . MOINMOIN_ASK_TO . ' までご連絡ください。' );
	}
	wp_send_json_success();
}
add_action( 'wp_ajax_mm_ask', 'moinmoin_ajax_ask' );
add_action( 'wp_ajax_nopriv_mm_ask', 'moinmoin_ajax_ask' );

function moinmoin_ask_block() {
	?>
	<div class="mm-ask">
		<div class="mm-ask__btns">
			<button type="button" class="mm-ask__open" aria-expanded="false" aria-controls="mm-ask-form">この商品について問い合わせる</button>
			<a class="mm-ask__line" href="<?php echo esc_url( MOINMOIN_LINE_URL ); ?>" target="_blank" rel="noopener"><span class="mm-ask__tip">友だち追加で 5%OFFクーポン プレゼント</span>LINEで聞く</a>
		</div>
		<p class="mm-ask__lead">LINEでもスタッフがお答えします（平日 11:00〜18:00）。</p>
		<form id="mm-ask-form" class="mm-ask__form" hidden>
			<label>お名前<input type="text" name="name" required maxlength="60" autocomplete="name"></label>
			<label>メールアドレス<input type="email" name="email" required maxlength="120" autocomplete="email"></label>
			<label>お問い合わせ内容<textarea name="message" rows="4" required maxlength="2000" placeholder="サイズ・素材・納期など、お気軽にどうぞ。"></textarea></label>
			<input type="text" name="website" tabindex="-1" autocomplete="off" class="mm-ask__hp" aria-hidden="true">
			<button type="submit">送信する</button>
			<p class="mm-ask__msg" role="status"></p>
		</form>
	</div>
	<?php
}

/* ---------- 検索の入口（商品ページ・検索結果の下に置く） ---------- */
function moinmoin_hot_words() {
	$base  = array( 'メッセージカード', 'シール', 'ドールハウス', 'ラッピング 袋', 'うさぎ ハウス', '靴下', 'しおり', 'ギフトボックス' );
	$saved = get_option( 'moinmoin_search_words' );
	$hot   = array();
	if ( is_array( $saved ) ) {
		arsort( $saved );
		foreach ( $saved as $w => $n ) {
			if ( $n >= 3 ) {
				$hot[] = (string) $w;
			}
		}
	}
	return array_slice( array_values( array_unique( array_merge( $hot, $base ) ) ), 0, 8 );
}

function moinmoin_motifs() {
	return array( 'お花', '猫', 'うさぎ', '動物', '鳥', '星・月', 'クリスマス', '誕生日', 'ありがとう', 'レトロ', '和風', 'ピンク' );
}

function moinmoin_explore() {
	$shelves = moinmoin_shelves();
	?>
	<section class="mm-explore">
		<div class="mm-explore__in">
			<p class="mm-en">Find More</p>
			<h2>ほかの商品を探す</h2>
			<form class="mm-explore__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" placeholder="キーワード・商品番号で探す" aria-label="商品を探す">
				<button type="submit">探す</button>
			</form>
			<p class="mm-explore__label">よく探されている言葉</p>
			<div class="mm-tags">
				<?php foreach ( moinmoin_hot_words() as $w ) : ?>
					<a href="<?php echo esc_url( home_url( '/?s=' . rawurlencode( $w ) ) ); ?>"><?php echo esc_html( $w ); ?></a>
				<?php endforeach; ?>
			</div>
			<p class="mm-explore__label">モチーフから探す</p>
			<div class="mm-tags mm-tags--motif">
				<?php foreach ( moinmoin_motifs() as $w ) : ?>
					<a href="<?php echo esc_url( home_url( '/?s=' . rawurlencode( str_replace( '・', ' ', $w ) ) ) ); ?>"><?php echo esc_html( $w ); ?></a>
				<?php endforeach; ?>
			</div>
			<p class="mm-explore__label">カテゴリから探す</p>
			<div class="mm-explore__cats">
				<?php
				foreach ( $shelves as $slug => $s ) :
					$term = get_category_by_slug( $slug );
					if ( ! $term ) {
						continue;
					}
					$subs = get_categories(
						array(
							'parent'     => $term->term_id,
							'hide_empty' => true,
							'orderby'    => 'count',
							'order'      => 'DESC',
						)
					);
					?>
					<div>
						<a class="mm-explore__cat" href="<?php echo esc_url( get_category_link( $term ) ); ?>"><?php echo esc_html( $s['name'] ); ?></a>
						<?php foreach ( $subs as $sub ) : ?>
							<a href="<?php echo esc_url( get_category_link( $sub ) ); ?>"><?php echo esc_html( $sub->name ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

/* ---------- 検索 ---------- */
add_action(
	'pre_get_posts',
	function ( $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() ) {
			return;
		}
		$q->set( 'post_type', 'post' );
		$q->set( 'category_name', 'item' );
		$q->set( 'posts_per_page', 24 );
		$q->set( 'mm_stock_first', 1 );
	}
);

/* 商品コードでも当たるようにする */
add_filter(
	'posts_search',
	function ( $search, $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() || '' === $search ) {
			return $search;
		}
		$s = trim( (string) $q->get( 's' ) );
		if ( ! preg_match( '/^[A-Za-z0-9_-]{3,30}$/', $s ) ) {
			return $search;
		}
		global $wpdb;
		$like = '%' . $wpdb->esc_like( $s ) . '%';
		$code = $wpdb->prepare( "{$wpdb->posts}.ID IN ( SELECT post_id FROM {$wpdb->prefix}usces_item WHERE itemCode LIKE %s )", $like );
		return ' AND ( ( 1=1 ' . $search . ' ) OR ' . $code . ' ) ';
	},
	10,
	2
);

/* 当たりのあった検索語を数えておく（よく探されている言葉に使う） */
add_action(
	'wp',
	function () {
		if ( ! is_search() || is_paged() || current_user_can( 'edit_posts' ) ) {
			return;
		}
		global $wp_query;
		$s = trim( preg_replace( '/\s+/u', ' ', (string) get_search_query( false ) ) );
		if ( '' === $s || mb_strlen( $s ) > 20 || $wp_query->found_posts < 3 || preg_match( '/[<>"\'\\\\\/:;=&%]|https?/i', $s ) ) {
			return;
		}
		$words = get_option( 'moinmoin_search_words' );
		if ( ! is_array( $words ) ) {
			$words = array();
		}
		$words[ $s ] = isset( $words[ $s ] ) ? $words[ $s ] + 1 : 1;
		if ( count( $words ) > 300 ) {
			arsort( $words );
			$words = array_slice( $words, 0, 200, true );
		}
		update_option( 'moinmoin_search_words', $words, false );
	}
);

/* ---------- お気に入りのページ /favorites/ ---------- */
add_action(
	'init',
	function () {
		add_rewrite_rule( '^favorites/?$', 'index.php?mm_page=favorites', 'top' );
		if ( '1' !== get_option( 'moinmoin_fav_rewrite' ) ) {
			flush_rewrite_rules( false );
			update_option( 'moinmoin_fav_rewrite', '1' );
		}
	},
	11
);
add_filter(
	'query_vars',
	function ( $v ) {
		$v[] = 'mm_page';
		return $v;
	}
);
add_filter(
	'template_include',
	function ( $t ) {
		if ( 'favorites' === get_query_var( 'mm_page' ) ) {
			return get_stylesheet_directory() . '/favorites.php';
		}
		return $t;
	}
);
add_filter(
	'pre_get_document_title',
	function ( $t ) {
		return 'favorites' === get_query_var( 'mm_page' ) ? 'お気に入り | ' . get_bloginfo( 'name' ) : $t;
	}
);

/* ---------- 商品説明の下に入れる共通画像（楽天で使っているもの。assets/common/） ---------- */
function moinmoin_common_images( $shelf ) {
	$set = ( 'dollhouse' === $shelf )
		? array( 'dh-guide.jpg' => '日本語スタートガイドつき', 'dh-voice.jpg' => 'ご購入の方の声と、困ったときのご案内', 'shop-voice.jpg' => 'お届け・梱包・お問い合わせに寄せられた声' )
		: array( 'quality.jpg' => 'moin moin の品質へのこだわり' );
	$set = apply_filters( 'moinmoin_common_images', $set, $shelf );
	if ( ! $set ) {
		return;
	}
	echo '<div class="mm-photos mm-photos--common">';
	foreach ( $set as $file => $alt ) {
		echo '<img src="' . esc_url( get_stylesheet_directory_uri() . '/assets/common/' . $file ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
	}
	echo '</div>';
}

/* ---------- 商品ページの下に出す関連キーワード（カスタムフィールド mm_keywords。空白か読点で区切る） ---------- */
function moinmoin_item_keywords( $post_id ) {
	$raw = (string) get_post_meta( $post_id, 'mm_keywords', true );
	$kw  = array_values( array_unique( array_filter( array_map( 'trim', preg_split( '/[\s,、，]+/u', $raw ) ) ) ) );
	if ( ! $kw ) {
		return;
	}
	/* 検索エンジン向けにページへ書いておく言葉。押せる形にはせず、小さな文字で1段落にまとめる */
	echo '<p class="mm-kwline"><span>キーワード</span>' . esc_html( implode( ' ', array_slice( $kw, 0, 80 ) ) ) . '</p>';
}

/* 検索は関連キーワードにも当てる */
add_filter(
	'posts_search',
	function ( $search, $q ) {
		if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() || '' === $search ) {
			return $search;
		}
		global $wpdb;
		$s = trim( (string) $q->get( 's' ) );
		if ( '' === $s || mb_strlen( $s ) > 40 ) {
			return $search;
		}
		$cond = array();
		foreach ( array_slice( preg_split( '/\s+/u', $s ), 0, 5 ) as $w ) {
			$cond[] = $wpdb->prepare( 'mmkw.meta_value LIKE %s', '%' . $wpdb->esc_like( $w ) . '%' );
		}
		$kw = "EXISTS ( SELECT 1 FROM {$wpdb->postmeta} mmkw WHERE mmkw.post_id = {$wpdb->posts}.ID AND mmkw.meta_key = 'mm_keywords' AND " . implode( ' AND ', $cond ) . ' )';
		return ' AND ( ( 1=1 ' . $search . ' ) OR ' . $kw . ' ) ';
	},
	11,
	2
);
