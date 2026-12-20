<?php
/**
 * 商品ページの住所を /item/商品コード/ にする。
 * 投稿のスラッグ（post_name）を商品コードの小文字にそろえてあるのが前提（inc/api.php の /slugs）。
 * 前の日付入りの住所で来た人は、WordPress が新しい住所へ自動で転送する。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'init',
	function () {
		add_rewrite_rule( '^item/([^/]+)/?$', 'index.php?name=$matches[1]', 'top' );
		if ( '2' !== get_option( 'moinmoin_item_rewrite' ) ) {
			flush_rewrite_rules( false );
			update_option( 'moinmoin_item_rewrite', '2' );
		}
	}
);

add_filter(
	'post_link',
	function ( $url, $post ) {
		if ( $post && 'item' === $post->post_mime_type && 'publish' === $post->post_status && $post->post_name ) {
			return home_url( '/item/' . $post->post_name . '/' );
		}
		return $url;
	},
	10,
	2
);
