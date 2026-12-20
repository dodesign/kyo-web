<?php
/**
 * moin moin 子テーマ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 親テーマ → 子テーマの順に CSS を読む。
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'welcart-basic-parent', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'welcart_basic' )->get( 'Version' ) );
		wp_enqueue_style( 'moinmoin-child', get_stylesheet_uri(), array( 'welcart-basic-parent' ), wp_get_theme()->get( 'Version' ) );
	},
	20
);

/**
 * 開店前の「準備中」表示。
 * ログインしている管理者には通常どおり見せる。開店するときは下の true を false にする。
 */
define( 'MOINMOIN_COMING_SOON', true );

add_action(
	'template_redirect',
	function () {
		if ( ! MOINMOIN_COMING_SOON || current_user_can( 'edit_posts' ) ) {
			return;
		}
		status_header( 503 );
		header( 'Retry-After: 86400' );
		nocache_headers();
		include get_stylesheet_directory() . '/coming-soon.php';
		exit;
	},
	0
);
