<?php
/**
 * はじめての方へ（/first/）
 */

get_header();
$mm_uri = get_stylesheet_directory_uri();
?>
<div id="primary" class="mm-inner mm-doc">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>はじめての方へ</nav>
	<header class="mm-list__head">
		<p class="mm-en">Welcome</p>
		<h1>はじめての方へ</h1>
		<p class="mm-list__lead">moin moin（モインモイン）は、雑貨とドールハウスのお店です。</p>
	</header>

	<section class="mm-doc__sec">
		<h2>moin moin のこと</h2>
		<p>机の上に置いて、ついじっくり見てしまうもの。開いた瞬間に、ちょっと驚くもの。<br>そんな「ちいさな楽しみ」を集めて、2017年からお届けしています。ドールハウスの手作りキット、飛び出すメッセージカードやシール、ラッピング用品、小動物のおうち、アクセサリーやインテリア雑貨を扱っています。</p>
	</section>

	<section class="mm-doc__sec">
		<h2>安心してお買い物いただくために</h2>
		<div class="mm-doc__cards">
			<div><p class="mm-en">01</p><h3>日本で検品してからお届け</h3><p>商品は日本の事務所で検品し、国内の倉庫から発送しています。</p></div>
			<div><p class="mm-en">02</p><h3>最短当日出荷</h3><p>ご注文の品は国内の倉庫から、最短で当日に出荷します。土日祝も配達されます。</p></div>
			<div><p class="mm-en">03</p><h3><?php echo esc_html( moinmoin_free_shipping_text( true ) ); ?></h3><p>送料は全国一律550円。離島や一部地域でも追加の送料はかかりません。</p></div>
			<div><p class="mm-en">04</p><h3>届いたあとも安心</h3><p>万一の不良や不足は、交換・お取り替えで対応します。到着から7日以内にご連絡ください。</p></div>
			<div><p class="mm-en">05</p><h3>ドールハウスはパーツ保証つき</h3><p>組み立て中に足りないパーツや破損が見つかったら、そのパーツをお送りします。</p></div>
			<div><p class="mm-en">06</p><h3>フォームとLINEでご相談</h3><p>商品のこと、まとめ買いのこと。平日11:00〜18:00にスタッフがお返事します。</p></div>
		</div>
	</section>

	<section class="mm-doc__sec">
		<h2>お買い物の流れ</h2>
		<ol class="mm-doc__steps">
			<li><b>商品を選ぶ</b>商品ページで「カートに入れる」を押します。</li>
			<li><b>お届け先を入力</b>会員登録をすると、次回から入力が省けます。登録なしでもご購入いただけます。</li>
			<li><b>お支払い</b>クレジットカードでお支払いいただけます。</li>
			<li><b>お届け</b>出荷のときにメールでお知らせします。</li>
		</ol>
		<p>くわしくは <a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド</a> をご覧ください。</p>
	</section>

	<section class="mm-doc__sec">
		<h2>ドールハウスがはじめての方へ</h2>
		<p>当店のドールハウスキットには、当店オリジナルの日本語スタートガイドを同梱しています。紙パーツの接着のコツや、LEDの点灯テストなど、作りはじめる前に知っておきたいことを写真でご案内しています。</p>
		<div class="mm-doc__imgs">
			<img src="<?php echo esc_url( $mm_uri . '/assets/common/dh-guide.jpg' ); ?>" alt="日本語スタートガイドつき" loading="lazy">
		</div>
		<p class="mm-doc__btns"><a class="mm-btn" href="<?php echo esc_url( home_url( '/category/item/itemgenre/dollhouse/' ) ); ?>">ドールハウスを見る</a></p>
	</section>

	<section class="mm-doc__sec">
		<h2>いつものお店でも</h2>
		<p>Amazon・楽天市場・Qoo10 にもお店があります。ポイントを貯めているお店や、使い慣れたお店からもお買い求めいただけます。各商品ページの「いつものお店でも買えます」からどうぞ。</p>
	</section>
</div>
<?php moinmoin_explore(); ?>
<?php
get_footer();
