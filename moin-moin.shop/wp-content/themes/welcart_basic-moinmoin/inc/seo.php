<?php
/**
 * 検索とAI向けの情報（プラグインを使わず、子テーマで出す）。
 *   説明文（meta description）… 主なページは下の表の文、商品は紹介文の先頭から自動、カテゴリーは定型。
 *   共有用（OGP / X カード）… 商品ページは Welcart が出す分に足りないものだけ足す。
 *   構造化データ（JSON-LD）… トップ＝お店と運営会社、商品＝Product（価格・在庫・商品番号）、パンくず。
 *   /llms.txt … AI に店を説明する案内文。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* 主なページの説明文（ここを書き換える） */
function moinmoin_seo_texts() {
	return array(
		'home'            => 'moin moin（モインモイン）は、雑貨とドールハウスのお店です。日本語説明書つきのドールハウス・ミニチュア手作りキット、グリーティングカードやシール、ラッピング用品、小動物のおうち、アクセサリーを、京都からお届けします。足りないパーツは何度でも無料でお送りするパーツ保証つき。',
		'first'           => 'はじめて moin moin をご利用の方へ。シールから始まった雑貨とドールハウスのお店が、どんな思いで商品を選び、日本語説明書やパーツ保証を用意しているかをご紹介します。',
		'dollhouse-guide' => 'ドールハウスの手作りキットがはじめての方へ。必要な道具、作る時間の目安、LEDライトやアクリルケースのこと、日本語説明書とパーツ保証について、写真つきでご案内します。',
		'guide'           => 'moin moin 公式オンラインショップのご利用ガイド。送料（全国一律550円・3,980円以上で送料無料）、お支払い方法、お届けまでの日数、返品・交換についてご案内します。',
		'faq'             => 'moin moin によくいただくご質問をまとめました。ご注文・配送・返品、ドールハウスキットの作り方やパーツ保証、法人・まとめ買いのご相談について。',
		'contact'         => 'moin moin へのお問い合わせはこちらから。ご注文や商品のこと、まとめ買い・法人のご相談まで、フォームまたは LINE で承ります（平日 11:00〜18:00）。',
		'parts'           => 'ドールハウスキットのパーツが足りない・壊れていたときは、無料で交換パーツをお送りします。回数・期限の制限はありません。moin moin のパーツ保証 申請フォーム。',
		'links'           => 'moin moin の公式リンク集。公式オンラインショップ、Amazon店、楽天市場店、Qoo10店、LINE、Instagram、TikTok へはこちらから。',
		'law'             => '株式会社アポポ（moin moin）の特定商取引法に基づく表記。販売業者、所在地、連絡先、送料、お支払い方法、返品についての定めを掲載しています。',
	);
}

function moinmoin_seo_trim( $text, $len = 120 ) {
	$text = trim( preg_replace( '/\s+/u', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	return mb_strlen( $text ) > $len ? mb_substr( $text, 0, $len - 1 ) . '…' : $text;
}

function moinmoin_seo_is_item() {
	return is_single() && function_exists( 'usces_is_item' ) && usces_is_item();
}

function moinmoin_seo_description() {
	$t = moinmoin_seo_texts();
	if ( is_front_page() ) {
		return $t['home'];
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		if ( 'dh-parts' === $slug ) {
			$slug = 'parts';
		}
		if ( isset( $t[ $slug ] ) ) {
			return $t[ $slug ];
		}
	}
	if ( moinmoin_seo_is_item() ) {
		$post = get_queried_object();
		$body = moinmoin_seo_trim( $post->post_content, 90 );
		$name = moinmoin_seo_trim( get_the_title( $post ), 50 );
		return moinmoin_seo_trim( ( $body ? $body : $name ) . '｜moin moin 公式ショップ。3,980円以上で送料無料、最短当日出荷。', 140 );
	}
	if ( is_category() ) {
		$term = get_queried_object();
		$desc = moinmoin_seo_trim( term_description( $term ), 90 );
		return $desc ? $desc : $term->name . 'の商品一覧。雑貨とドールハウスのお店 moin moin の公式オンラインショップ。3,980円以上で送料無料、最短当日出荷でお届けします。';
	}
	if ( is_search() ) {
		return '';
	}
	if ( is_singular() ) {
		return moinmoin_seo_trim( get_post_field( 'post_content', get_queried_object_id() ), 120 );
	}
	return '';
}

add_action(
	'wp_head',
	function () {
		$desc = moinmoin_seo_description();
		if ( '' === $desc ) {
			return;
		}
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		if ( moinmoin_seo_is_item() ) {
			return; // 商品ページの og: は Welcart が出す。
		}
		$url   = is_front_page() ? home_url( '/' ) : ( is_singular() ? get_permalink( get_queried_object_id() ) : ( is_category() ? get_category_link( get_queried_object_id() ) : '' ) );
		$title = is_front_page() ? get_bloginfo( 'name' ) : wp_get_document_title();
		echo '<meta property="og:type" content="website">' . "\n";
		echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
		if ( $url ) {
			echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
			if ( is_front_page() || is_category() ) {
				echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
			}
		}
		echo '<meta property="og:image" content="' . esc_url( get_stylesheet_directory_uri() . '/assets/dh/hero.jpg' ) . '">' . "\n";
	},
	2
);

/* 構造化データ。商品の価格と在庫は、商品テンプレートが $GLOBALS['mm_ld'] に入れたものを使う（だからフッターで出す） */
add_action(
	'wp_footer',
	function () {
		$out = array();
		if ( is_front_page() ) {
			$org   = array(
				'@type'        => 'OnlineStore',
				'@id'          => home_url( '/#store' ),
				'name'         => 'moin moin',
				'alternateName' => array( 'モインモイン', 'moin moin 公式オンラインショップ' ),
				'url'          => home_url( '/' ),
				'logo'         => get_stylesheet_directory_uri() . '/assets/favicon-192.png',
				'description'  => moinmoin_seo_texts()['home'],
				'email'        => 'info@moin-moin.shop',
				'telephone'    => '+81-75-285-2784',
				'address'      => array( '@type' => 'PostalAddress', 'postalCode' => '606-8231', 'addressRegion' => '京都府', 'addressLocality' => '京都市左京区', 'streetAddress' => '田中上古川町34-35', 'addressCountry' => 'JP' ),
				'parentOrganization' => array( '@type' => 'Organization', 'name' => '株式会社アポポ' ),
				'sameAs'       => array( 'https://www.rakuten.co.jp/moin-moin/', 'https://page.line.me/moinmoin' ),
			);
			$out[] = $org;
			$out[] = array(
				'@type'           => 'WebSite',
				'name'            => 'moin moin',
				'url'             => home_url( '/' ),
				'inLanguage'      => 'ja',
				'potentialAction' => array( '@type' => 'SearchAction', 'target' => home_url( '/?s={search_term_string}' ), 'query-input' => 'required name=search_term_string' ),
			);
		}
		if ( moinmoin_seo_is_item() && ! empty( $GLOBALS['mm_ld'] ) ) {
			$d     = $GLOBALS['mm_ld'];
			$id    = get_queried_object_id();
			$out[] = array(
				'@type'       => 'Product',
				'name'        => get_the_title( $id ),
				'sku'         => $d['code'],
				'image'       => array_values( array_filter( (array) $d['images'] ) ),
				'description' => moinmoin_seo_description(),
				'brand'       => array( '@type' => 'Brand', 'name' => 'moin moin' ),
				'offers'      => array(
					'@type'           => 'Offer',
					'url'             => get_permalink( $id ),
					'priceCurrency'   => 'JPY',
					'price'           => (int) $d['price'],
					'availability'    => 'https://schema.org/' . ( $d['stock'] ? 'InStock' : 'OutOfStock' ),
					'itemCondition'   => 'https://schema.org/NewCondition',
					'seller'          => array( '@type' => 'Organization', 'name' => 'moin moin（株式会社アポポ）' ),
					'shippingDetails' => array(
						'@type'               => 'OfferShippingDetails',
						'shippingRate'        => array( '@type' => 'MonetaryAmount', 'value' => (int) $d['price'] >= 3980 ? 0 : 550, 'currency' => 'JPY' ),
						'shippingDestination' => array( '@type' => 'DefinedRegion', 'addressCountry' => 'JP' ),
					),
				),
			);
			$cats  = get_the_category( $id );
			$crumb = array( array( '@type' => 'ListItem', 'position' => 1, 'name' => 'ホーム', 'item' => home_url( '/' ) ) );
			foreach ( $cats as $c ) {
				if ( in_array( $c->slug, array( 'item', 'itemreco', 'itemnew', 'itemgenre' ), true ) ) {
					continue;
				}
				$crumb[] = array( '@type' => 'ListItem', 'position' => 2, 'name' => $c->name, 'item' => get_category_link( $c ) );
				break;
			}
			$crumb[] = array( '@type' => 'ListItem', 'position' => count( $crumb ) + 1, 'name' => get_the_title( $id ) );
			$out[]   = array( '@type' => 'BreadcrumbList', 'itemListElement' => $crumb );
		}
		if ( $out ) {
			echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $out ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
		}
	},
	30
);

/* サイトマップに管理者の名前の一覧を出さない */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);

/* AI 向けの案内文 /llms.txt */
add_action(
	'init',
	function () {
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
		if ( 'llms.txt' !== $path ) {
			return;
		}
		$h    = home_url( '/' );
		$text = "# moin moin（モインモイン）\n\n"
			. "> 雑貨とドールハウスのお店。日本語説明書つきのドールハウス・ミニチュア手作りキットと、グリーティングカード・シール・ラッピング用品・小動物のおうち・アクセサリーを扱う、京都の公式オンラインショップです。運営は株式会社アポポ。\n\n"
			. "## お店の特徴\n"
			. "- ドールハウスの手作りキットは、日本語の説明書つき。はじめての方でも組み立てられます。\n"
			. "- パーツ保証：キットのパーツが足りない・壊れていたときは、回数・期限の制限なく、無料でお送りします。\n"
			. "- 送料は全国一律550円、3,980円以上のお買い上げで送料無料。最短当日出荷。\n"
			. "- 公式サイトのほか、Amazon・楽天市場・Qoo10 にも出店しています。\n"
			. "- 贈り物に向く雑貨（メッセージカード、シール、ラッピング袋）と、ハムスターなど小動物のおうち・ペット用品もあります。\n\n"
			. "## 主なページ\n"
			. "- [トップ]({$h})\n"
			. "- [はじめての方へ]({$h}first/)：お店の成り立ちと考え方\n"
			. "- [はじめてのドールハウス]({$h}dollhouse-guide/)：必要な道具、作る時間、ライトやケースのこと\n"
			. "- [ご利用ガイド]({$h}guide/)：送料・お支払い・返品\n"
			. "- [よくあるご質問]({$h}faq/)\n"
			. "- [パーツ保証 申請フォーム]({$h}dh-parts/)\n"
			. "- [お問い合わせ]({$h}contact/)\n"
			. "- [特定商取引法に基づく表記]({$h}law/)\n\n"
			. "## カテゴリー\n";
		foreach ( get_categories( array( 'hide_empty' => true, 'parent' => 0, 'number' => 30 ) ) as $c ) {
			if ( in_array( $c->slug, array( 'itemreco', 'itemnew', 'uncategorized' ), true ) ) {
				continue;
			}
			$text .= "- [{$c->name}](" . get_category_link( $c ) . ")\n";
			foreach ( get_categories( array( 'hide_empty' => true, 'parent' => $c->term_id, 'number' => 30 ) ) as $k ) {
				if ( in_array( $k->slug, array( 'itemreco', 'itemnew' ), true ) ) {
					continue;
				}
				$text .= "  - [{$k->name}](" . get_category_link( $k ) . ")\n";
			}
		}
		$text .= "\n## 連絡先\n- メール：info@moin-moin.shop（平日 11:00〜18:00）\n- LINE：https://page.line.me/moinmoin\n";
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo $text; // phpcs:ignore
		exit;
	},
	2
);
