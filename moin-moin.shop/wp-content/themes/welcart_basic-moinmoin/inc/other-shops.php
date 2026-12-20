<?php
/**
 * 商品ページの「ほかのお店で買う」ボタン。
 * 番号は inc/shops-data.php（商品マスタから自動生成）。番号が入っているお店だけ出る。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function moinmoin_other_shop_links( $code ) {
	static $data = null;
	if ( null === $data ) {
		$file = get_stylesheet_directory() . '/inc/shops-data.php';
		$data = file_exists( $file ) ? include $file : array();
	}
	$key = strtolower( trim( $code ) );
	if ( ! is_array( $data ) || empty( $data[ $key ] ) ) {
		return array();
	}
	list( $asin, $rakuten, $qoo10 ) = $data[ $key ];
	$links = array();
	if ( $asin ) {
		$links['Amazonで買う'] = 'https://www.amazon.co.jp/dp/' . rawurlencode( $asin );
	}
	if ( $rakuten ) {
		$links['楽天市場で買う'] = 'https://item.rakuten.co.jp/moin-moin/' . rawurlencode( $rakuten ) . '/';
	}
	if ( $qoo10 ) {
		$links['Qoo10で買う'] = 'https://www.qoo10.jp/g/' . rawurlencode( $qoo10 );
	}
	return $links;
}

add_action(
	'usces_action_single_item_outform',
	function () {
		$links = moinmoin_other_shop_links( usces_the_itemCode( 'return' ) );
		if ( ! $links ) {
			return;
		}
		echo '<div class="mm-othershop"><p class="mm-othershop__title">いつものお店でも買えます</p><div class="mm-othershop__links">';
		foreach ( $links as $label => $url ) {
			echo '<a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">' . esc_html( $label ) . '</a>';
		}
		echo '</div></div>';
	}
);
