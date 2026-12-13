<?php
/**
 * オーダーメイド（/service/ordermade/）専用テンプレート。2026-12-13 新設。
 *
 * ★このページは「固定ページの本文」ではなく、template-parts/kaon-ordermade-v3.php の中身が表示される。
 *   文章や写真を直したいときは、管理画面ではなくそのファイルを編集すること。
 *   （固定ページの本文に入れてある短い文は、検索結果に出る説明文のもとになる）
 * ・以前のURLは /case/461/。そこへ来た人は 301 でこのページへ転送される（inc/kaon-home.php）
 * ・サイト内からのリンクは kaon_ordermade_path() を使う
 *
 * @package Welcart
 */
get_header();
get_template_part( 'template-parts/kaon-ordermade-v3' );
get_footer();
