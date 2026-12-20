<?php
/**
 * 店の管理用の窓口（REST API。管理者のアプリケーションパスワードでだけ使える）。
 *   GET  /wp-json/moinmoin/v1/items … 商品コードと投稿ID・公開状態の一覧
 *   POST /wp-json/moinmoin/v1/slugs … 全商品のスラッグを商品コードにそろえる
 *   POST /wp-json/moinmoin/v1/cats  … {"items":[{"id":123,"cats":[2,6,11]}]} カテゴリーの付け替え（お勧め・新商品は残す）
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'rest_api_init',
	function () {
		$admin = function () {
			return current_user_can( 'manage_options' );
		};
		register_rest_route(
			'moinmoin/v1',
			'/items',
			array(
				'methods'             => 'GET',
				'permission_callback' => $admin,
				'callback'            => function () {
					global $wpdb;
					return $wpdb->get_results(
						"SELECT p.ID AS id, i.itemCode AS code, p.post_status AS status
						FROM {$wpdb->posts} p INNER JOIN {$wpdb->prefix}usces_item i ON i.post_id = p.ID
						WHERE p.post_type = 'post' AND p.post_status IN ('publish','draft','private','pending')
						ORDER BY p.ID",
						ARRAY_A
					);
				},
			)
		);
		register_rest_route(
			'moinmoin/v1',
			'/rank',
			array(
				'methods'             => 'POST',
				'permission_callback' => $admin,
				'callback'            => function ( $req ) {
					/* 人気順（商品コードを売れている順に。06_人気順の送信.py が送る） */
					$codes = array();
					foreach ( (array) $req->get_param( 'codes' ) as $c ) {
						if ( is_string( $c ) && preg_match( '/^[A-Za-z0-9_-]+$/', $c ) ) {
							$codes[] = $c;
						}
					}
					update_option( 'moinmoin_rank', array_slice( $codes, 0, 100 ), false );
					/* 一覧の人気順のために、商品ごとの販売数も入れる（sold: 商品コード => 個数。無い商品は0） */
					$sold = (array) $req->get_param( 'sold' );
					if ( $sold ) {
						global $wpdb;
						$low = array();
						foreach ( $sold as $c => $n ) {
							$low[ strtolower( $c ) ] = (int) $n;
						}
						foreach ( $wpdb->get_results( "SELECT post_id, itemCode FROM {$wpdb->prefix}usces_item", ARRAY_A ) as $r ) {
							$c = strtolower( $r['itemCode'] );
							update_post_meta( (int) $r['post_id'], 'mm_sold', isset( $low[ $c ] ) ? $low[ $c ] : 0 );
						}
					}
					delete_transient( 'moinmoin_rank_ids' );
					return array( 'saved' => count( $codes ) );
				},
			)
		);
		register_rest_route(
			'moinmoin/v1',
			'/keywords',
			array(
				'methods'             => 'POST',
				'permission_callback' => $admin,
				'callback'            => function ( $req ) {
					/* 関連キーワード（items: 商品コード => 言葉を空白でつないだもの。07_キーワードの送信.py が送る） */
					global $wpdb;
					$map = array();
					foreach ( $wpdb->get_results( "SELECT post_id, itemCode FROM {$wpdb->prefix}usces_item", ARRAY_A ) as $r ) {
						$map[ strtolower( $r['itemCode'] ) ] = (int) $r['post_id'];
					}
					$n = 0;
					foreach ( (array) $req->get_param( 'items' ) as $code => $kw ) {
						$code = strtolower( $code );
						if ( isset( $map[ $code ] ) && is_string( $kw ) ) {
							update_post_meta( $map[ $code ], 'mm_keywords', sanitize_text_field( $kw ) );
							$n++;
						}
					}
					return array( 'updated' => $n );
				},
			)
		);
		register_rest_route(
			'moinmoin/v1',
			'/slugs',
			array(
				'methods'             => 'POST',
				'permission_callback' => $admin,
				'callback'            => function () {
					/* 全商品のスラッグを商品コード（小文字）にそろえる。住所 /item/商品コード/ のため */
					global $wpdb;
					$n = $wpdb->query(
						"UPDATE {$wpdb->posts} p INNER JOIN {$wpdb->prefix}usces_item i ON i.post_id = p.ID
						SET p.post_name = LOWER(i.itemCode)
						WHERE p.post_type = 'post' AND i.itemCode REGEXP '^[A-Za-z0-9_-]+$' AND p.post_name <> LOWER(i.itemCode)"
					);
					wp_cache_flush();
					return array( 'updated' => (int) $n );
				},
			)
		);
		register_rest_route(
			'moinmoin/v1',
			'/cats',
			array(
				'methods'             => 'POST',
				'permission_callback' => $admin,
				'callback'            => function ( $req ) {
					$keep = array();
					foreach ( array( 'itemreco', 'itemnew' ) as $slug ) {
						$t = get_category_by_slug( $slug );
						if ( $t ) {
							$keep[] = (int) $t->term_id;
						}
					}
					$n = 0;
					foreach ( (array) $req->get_param( 'items' ) as $it ) {
						$id   = isset( $it['id'] ) ? (int) $it['id'] : 0;
						$cats = isset( $it['cats'] ) ? array_map( 'intval', (array) $it['cats'] ) : array();
						if ( ! $id || ! $cats || 'post' !== get_post_type( $id ) ) {
							continue;
						}
						$now = wp_get_post_categories( $id );
						wp_set_post_categories( $id, array_unique( array_merge( $cats, array_intersect( $now, $keep ) ) ) );
						$n++;
					}
					return array( 'updated' => $n );
				},
			)
		);
	}
);

/* Welcart 本体のコードを調べる窓口（管理者だけ・読むだけ）。GET /wp-json/moinmoin/v1/peek?q=文字列&ctx=2 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'moinmoin/v1',
			'/peek',
			array(
				'methods'             => 'GET',
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => function ( $req ) {
					$q   = (string) $req->get_param( 'q' );
					$ctx = min( 12, max( 0, (int) $req->get_param( 'ctx' ) ) );
					$out = array();
					if ( strlen( $q ) < 4 ) {
						return $out;
					}
					$it = new RecursiveIteratorIterator( new RecursiveDirectoryIterator( WP_PLUGIN_DIR . '/usc-e-shop', FilesystemIterator::SKIP_DOTS ) );
					foreach ( $it as $f ) {
						if ( 'php' !== strtolower( pathinfo( $f, PATHINFO_EXTENSION ) ) ) {
							continue;
						}
						$lines = file( $f );
						foreach ( $lines as $i => $l ) {
							if ( false !== strpos( $l, $q ) ) {
								$out[] = str_replace( WP_PLUGIN_DIR, '', (string) $f ) . ':' . ( $i + 1 ) . "\n" . implode( '', array_slice( $lines, max( 0, $i - $ctx ), $ctx * 2 + 1 ) );
								if ( count( $out ) >= 40 ) {
									return $out;
								}
							}
						}
					}
					return $out;
				},
			)
		);
	}
);

/* ポイント率をそろえる窓口（管理者だけ）。POST /wp-json/moinmoin/v1/pointrate {"rate":1}
 * Welcart の「ポイント率初期値」と、いまある全商品のポイント率を同じ値にする。rate を付けずに呼ぶと、今の状態を返すだけ。 */
add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'moinmoin/v1',
			'/pointrate',
			array(
				'methods'             => array( 'GET', 'POST' ),
				'permission_callback' => function () {
					return current_user_can( 'manage_options' );
				},
				'callback'            => function ( $req ) {
					global $wpdb, $usces;
					$table = $wpdb->prefix . 'usces_item';
					$opt   = get_option( 'usces', array() );
					$out   = array( 'before' => $wpdb->get_results( "SELECT itemPointrate AS rate, COUNT(*) AS n FROM {$table} GROUP BY itemPointrate", ARRAY_A ), 'default_before' => isset( $opt['point_rate'] ) ? $opt['point_rate'] : null ); // phpcs:ignore
					$rate  = $req->get_param( 'rate' );
					if ( 'POST' === $req->get_method() && null !== $rate ) {
						$rate              = max( 0, min( 100, (int) $rate ) );
						$out['updated']    = $wpdb->query( $wpdb->prepare( "UPDATE {$table} SET itemPointrate = %s", (string) $rate ) ); // phpcs:ignore
						$opt['point_rate'] = $rate;
						update_option( 'usces', $opt );
						if ( is_object( $usces ) ) {
							$usces->options['point_rate'] = $rate;
						}
						wp_cache_flush();
						$out['after'] = $wpdb->get_results( "SELECT itemPointrate AS rate, COUNT(*) AS n FROM {$table} GROUP BY itemPointrate", ARRAY_A ); // phpcs:ignore
					}
					return $out;
				},
			)
		);
	}
);
