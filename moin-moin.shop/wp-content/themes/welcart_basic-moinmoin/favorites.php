<?php
/**
 * お気に入り（/favorites/）。中身はお客様のブラウザが覚えている番号から、あとで読み込む。
 */

get_header();
?>
<div id="primary" class="mm-inner mm-list">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>お気に入り</nav>
	<header class="mm-list__head">
		<p class="mm-en">Favorites</p>
		<h1>お気に入り</h1>
		<p class="mm-list__lead">ハートを押した商品が、このブラウザに保存されています。</p>
	</header>
	<div data-mm-wrap>
		<div data-mm-cards="fav" data-count="60" data-layout="grid"></div>
		<p class="mm-empty mm-only-empty">まだお気に入りはありません。商品ページのハートを押すと、ここに並びます。</p>
	</div>
</div>
<?php moinmoin_explore(); ?>
<?php
get_footer();
