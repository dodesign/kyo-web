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
		if ( '4' === get_option( 'moinmoin_info_pages_made' ) ) {
			return;
		}
		foreach ( array( 'first' => 'はじめての方へ', 'guide' => 'ご利用ガイド', 'contact' => 'お問い合わせ', 'faq' => 'よくあるご質問', 'dollhouse-guide' => 'はじめてのドールハウス', 'law' => '特定商取引法に基づく表記' ) as $slug => $title ) {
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
		update_option( 'moinmoin_info_pages_made', '4' );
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
 * 写真・お話・行き先を商品コードで結ぶ。季節外、販売休止、写真なしは一枚ごと省く。
 */
function moinmoin_hero_slides() {
	global $wpdb;
	$slides = array(
		array(
			'en'    => 'Welcome to moin moin',
			'title' => "店先の白い猫、\n見つけた？",
			'lead'  => 'ドールハウスと雑貨のお店へようこそ。看板猫と一緒に、どうぞごゆっくり。',
			'btn'   => 'はじめての方へ',
			'url'   => home_url( '/first/' ),
			'img'   => get_stylesheet_directory_uri() . '/assets/hero.jpg',
			'tone'  => 'peach',
		),
	);
	$stories = array();
	$today   = current_time( 'm-d' );
	if ( $today >= '11-01' && $today <= '12-25' ) {
		$stories['2512xme435'] = array(
			'en' => 'Christmas', 'tone' => 'ice', 'title' => "封筒の中に、\n雪の森をひとつ。",
			'lead' => 'カードを開くと、青いもみの木がずらり。森を駆けるトナカイも探してみて。',
			'btn' => '雪の森のカードを見る',
		);
	}
	$stories += array(
		'2602ra579' => array(
			'en' => 'Gift Bags', 'tone' => 'rose', 'title' => "お届けものです。\n黒猫です。",
			'lead' => 'ころんとした黒猫が、あちこちに。小さな贈りものを包む手提げ袋です。',
			'btn' => '黒猫の紙袋を見る',
		),
		'2611dh505' => array(
			'en' => 'Dollhouse', 'tone' => 'ice', 'title' => "青いお花屋さん、\n本日開店。",
			'lead' => '看板の上までお花でいっぱい。街角の花屋さんを作るキットです。',
			'btn' => '花屋さんのキットを見る',
		),
		'2410me349' => array(
			'en' => 'Pop-up Card', 'tone' => 'rose', 'title' => "ひらくと、桜が\nハートに咲くよ。",
			'lead' => '淡い花びらがふわっと立ち上がるカード。大切な人へ、小さなお花見を。',
			'btn' => '桜のカードを見る',
		),
		'2506rh170' => array(
			'en' => 'Small Pets', 'tone' => 'leaf', 'title' => "切り株の中から、\nこんにちは。",
			'lead' => '赤いきのこの隣から、ひょっこり。ハムスターの小さな隠れ家です。',
			'btn' => '切り株のおうちを見る',
		),
		'2602dh485' => array(
			'en' => 'Dollhouse', 'tone' => 'peach', 'title' => "へい、お待ち！\n机の上の屋台です。",
			'lead' => '赤い看板に、ずらりと並ぶ器。ラーメン屋台を作るキットです。',
			'btn' => '屋台のキットを見る',
		),
		'2507scs38' => array(
			'en' => 'Flower Socks', 'tone' => 'lemon', 'title' => "足もとに、\n小さなお花畑。",
			'lead' => 'ぷっくり刺繍の小花を散りばめた靴下。今日はどの花を連れて歩こう？',
			'btn' => '花刺繍の靴下を見る',
		),
		'2211ltrs30' => array(
			'en' => 'Letter Set', 'tone' => 'leaf', 'title' => "お花を選ぶように、\n便箋を選ぶ。",
			'lead' => '花柄のレターセットは、全部で６種類。あの人には、どの色が似合うかな。',
			'btn' => 'レターセットを見る',
		),
		'2405dh419' => array(
			'en' => 'Magic City', 'tone' => 'lilac', 'title' => "夜になったら、\n魔法のお店へ。",
			'lead' => '大きな時計を目印に、灯る窓をのぞいて。猫も暮らす魔法の街のドールハウスです。',
			'btn' => '魔法の街のキットを見る',
		),
	);

	$keys = implode( ',', array_fill( 0, count( $stories ), '%s' ) );
	$ids  = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT i.itemCode, p.ID FROM {$wpdb->prefix}usces_item i
			JOIN {$wpdb->posts} p ON p.ID = i.post_id
			WHERE i.itemCode IN ($keys) AND p.post_status = 'publish' AND p.post_mime_type = 'item'
			AND EXISTS ( SELECT 1 FROM {$wpdb->prefix}usces_skus s WHERE s.post_id = p.ID AND s.stock < 2 )",
			array_keys( $stories )
		),
		OBJECT_K
	);
	foreach ( $stories as $code => $story ) {
		if ( empty( $ids[ $code ] ) ) {
			continue;
		}
		$item = get_post( $ids[ $code ]->ID );
		if ( ! $item ) {
			continue;
		}
		$story['img'] = usces_the_itemImageURL( 0, 'return', $item );
		$story['url'] = get_permalink( $item );
		if ( $story['img'] && $story['url'] ) {
			$slides[] = $story;
		}
	}
	return $slides;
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

/** 掲載許可のある抜粋・お店による要約と、個別投稿へのリンク。商品写真はWelcartのメイン画像をまとめて取得する。 */
function moinmoin_voices() {
	global $wpdb;
	$file = get_stylesheet_directory() . '/inc/voices.php';
	$list = file_exists( $file ) ? include $file : array();
	if ( ! is_array( $list ) || ! $list ) {
		return;
	}

	// 商品のメイン画像はメディアのタイトルが商品コード。サブ画像や別の色を混ぜない。
	$codes  = array_unique( array_filter( array_column( $list, 4 ) ) );
	$photos = array();
	if ( $codes ) {
		$keys = implode( ',', array_fill( 0, count( $codes ), '%s' ) );
		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT ID, post_title FROM {$wpdb->posts}
				WHERE post_type = 'attachment' AND post_status = 'inherit'
				AND post_mime_type LIKE 'image/%%' AND post_title IN ($keys) ORDER BY ID ASC",
				array_values( $codes )
			)
		);
		foreach ( $rows as $row ) {
			$photos[ strtolower( $row->post_title ) ] = (int) $row->ID;
		}
		if ( $photos ) {
			update_meta_cache( 'post', array_values( $photos ) );
		}
	}
	?>
	<div class="mm-voices">
		<?php foreach ( $list as list( $text, $source, $date, $url, $sku, $kind, $reply ) ) : ?>
			<?php
			$id    = $photos[ strtolower( $sku ) ] ?? 0;
			$image = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
			?>
			<a class="mm-voice" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php if ( $image ) : ?>
					<img class="mm-voice__photo" src="<?php echo esc_url( $image ); ?>" alt="" width="86" height="86" loading="lazy" decoding="async">
				<?php else : ?>
					<span class="mm-voice__shop" aria-hidden="true">
						<img src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/mark.png' ); ?>" alt="" width="47" height="47" loading="lazy">
						<svg viewBox="0 0 76 42" width="76" height="42" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round">
							<rect x="6" y="2" width="64" height="38" rx="4" fill="#fffcf7"/>
							<path d="M7 38l23-20m39 20L46 18M7 4l31 22L69 4" fill="#fffcf7"/>
							<path d="M38 32c-2-2-10-7-6-11 2-2 5-1 6 1 1-2 4-3 6-1 4 4-4 9-6 11z" fill="#edb9ad"/>
						</svg>
					</span>
				<?php endif; ?>
				<span class="mm-voice__text"><?php echo nl2br( esc_html( $text ) ); ?></span>
				<span class="mm-voice__meta">
					<span><?php echo esc_html( $source ); ?>・<?php echo esc_html( $kind ); ?></span>
					<time datetime="<?php echo esc_attr( $date ); ?>"><?php echo esc_html( str_replace( '-', '.', $date ) ); ?></time>
					<svg aria-hidden="true" viewBox="0 0 20 20" width="14" height="14" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 4H3v13h13v-5M10 10l7-7m-6 0h6v6"/></svg>
				</span>
				<span class="mm-voice__reply">
					<span class="mm-voice__from">お店より</span>
					<span><?php echo esc_html( $reply ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
	<?php
}

/** はじめての方へ。意味は隣の見出しで伝える。 */
function moinmoin_first_icon( $name ) {
	?>
	<svg class="mm-first-icon" aria-hidden="true" viewBox="0 0 48 48" width="46" height="46" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
		<?php if ( 'inspect' === $name ) : ?>
			<circle cx="20" cy="20" r="14"/><path class="mm-first-icon__fill" d="M29 33l4-4 9 9a3 3 0 0 1-4 4z"/><path d="M13 20l5 5 9-10"/>
		<?php elseif ( 'ship' === $name ) : ?>
			<path class="mm-first-icon__fill" d="M10 16v-5h18v21H10v-4"/><path d="M28 17h8l7 9v6h-3m-9 0h-3m5-14v8h9M4 18h13M2 23h10"/><circle cx="16" cy="34" r="4"/><circle cx="36" cy="34" r="4"/>
		<?php elseif ( 'shipping-fee' === $name ) : ?>
			<path class="mm-first-icon__fill" d="M5 13l16-7 16 7-16 8z"/><path d="M5 13v18l16 9V21m16-8v7M13 10l16 7v6"/><circle cx="34" cy="32" r="11"/><path d="M30 27l4 5 4-5m-4 5v6m-4-6h8m-8 3h8"/>
		<?php elseif ( 'support' === $name ) : ?>
			<path d="M24 5c5 4 11 6 17 7 0 16-5 24-17 31C12 36 7 28 7 12c6-1 12-3 17-7z"/><path class="mm-first-icon__fill" d="M24 32C20 28 11 22 16 17q4-4 8 1 4-5 8-1c5 5-4 11-8 15z"/>
		<?php elseif ( 'parts' === $name ) : ?>
			<path d="M6 22L24 6l18 16M10 19v22h28V19"/><path class="mm-first-icon__fill" d="M17 22h5a3 3 0 1 1 5 0h4v5a3 3 0 1 1 0 5v4H17v-5a3 3 0 1 0 0-5z"/>
		<?php elseif ( 'contact' === $name ) : ?>
			<path class="mm-first-icon__fill" d="M19 30v3a4 4 0 0 0 4 4h9l7 5v-5a5 5 0 0 0 4-5V22a5 5 0 0 0-5-5h-5"/><path d="M11 35v-7a6 6 0 0 1-6-6V13a6 6 0 0 1 6-6h16a6 6 0 0 1 6 6v9a6 6 0 0 1-6 6h-8z"/><path stroke-width="3.5" d="M13 18h.1m6 0h.1m6 0h.1"/>
		<?php elseif ( 'cart' === $name ) : ?>
			<path class="mm-first-icon__fill" d="M11 14h32l-5 15H15z"/><path d="M4 7h5l7 27h22M21 19v5m7-5v5m7-5v5"/><circle cx="20" cy="40" r="2.5"/><circle cx="35" cy="40" r="2.5"/>
		<?php elseif ( 'order' === $name ) : ?>
			<rect x="9" y="8" width="30" height="35" rx="4"/><rect class="mm-first-icon__fill" x="17" y="4" width="14" height="9" rx="3"/><path d="M15 21l2 2 4-5m4 3h8M15 32l2 2 4-5m4 3h8"/>
		<?php elseif ( 'payment' === $name ) : ?>
			<rect x="4" y="10" width="40" height="28" rx="4"/><path class="mm-first-icon__fill" d="M4 16h40v6H4z"/><path d="M10 31h9m4 0h3"/><circle cx="35" cy="30" r="3"/>
		<?php elseif ( 'delivery' === $name ) : ?>
			<path d="M4 22L24 5l20 17M9 19v22h30V19"/><path class="mm-first-icon__fill" d="M14 25h20v16H14z"/><path d="M21 25v7l3-2 3 2v-7M18 36h4"/>
		<?php endif; ?>
	</svg>
	<?php
}
