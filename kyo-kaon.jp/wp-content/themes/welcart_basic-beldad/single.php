<?php
/**
 * 記事1件。2026-11-02 リニューアル（旧版は _旧デザイン_20261102/single.php）。
 * ・オーダーメイド（/case/461/）だけは専用 → template-parts/kaon-ordermade.php
 * ・ほかの記事（ブログ・お知らせ・制作事例など）→ template-parts/kaon-single.php（サイドバーなし）
 * ※商品ページは Welcart が wc_templates/wc_item_single.php を使うので、ここは通らない
 *
 * @package Welcart
 */
get_header();
if ( 461 === get_queried_object_id() ) {
	// ★2026-12-13：新しい版（kaon-ordermade-v3.php）を公開した。
	//   以前の版（kaon-ordermade.php）は /case/461/?om=old のときだけ出る（見比べ・戻すとき用）。
	//   戻すときは、下の2つの get_template_part を入れ替える。
	if ( isset( $_GET['om'] ) && 'old' === $_GET['om'] ) {
		get_template_part( 'template-parts/kaon-ordermade' );
	} else {
		get_template_part( 'template-parts/kaon-ordermade-v3' );
	}
} else {
	get_template_part( 'template-parts/kaon-single' );
}
get_footer();
