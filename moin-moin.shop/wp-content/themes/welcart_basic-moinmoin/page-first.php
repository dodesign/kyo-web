<?php
/**
 * はじめての方へ（/first/）
 */

get_header();
$mm_uri = get_stylesheet_directory_uri();
?>
<div id="primary" class="mm-inner mm-doc">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>はじめての方へ</nav>
	<header class="mm-hello">
		<span class="mm-mark mm-mark--big"><img src="<?php echo esc_url( $mm_uri . '/assets/mark-body.png' ); ?>" alt=""><img class="mk-e1" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""><img class="mk-e2" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""><img class="mk-h" src="<?php echo esc_url( $mm_uri . '/assets/mark.png' ); ?>" alt=""></span>
		<h1>moin moin！</h1>
		<p>「やあ」という挨拶です。<br>ようこそ、来てくれてうれしいです。</p>
	</header>

	<section class="mm-doc__sec mm-story">
		<h2>なくても困らない。<br>でも、あるとちょっと楽しい。</h2>
		<p>moin moin が集めているのは、そういうものです。</p>
		<p>開くと飛び出すカード。手のひらにのる小さな部屋。<br>ドールハウスだって、なくても困りません。でも、作ってみると楽しい。</p>
		<p>このページの猫も、正直いなくても困りません。でも、いたほうが楽しいで<span class="mm-nowrap">しょう？</span></p>
		<p>そんな「ちょっとした楽しみ」を、あなたの毎日に置いてもらえたら。<br>それが moin moin です。</p>
		<?php $mm_mix = moinmoin_mix_ids( 4 ); ?>
		<?php if ( $mm_mix ) : ?>
		<div class="mm-flow mm-story__flow"><?php moinmoin_cards_by_ids( $mm_mix, 'flow' ); ?></div>
		<?php endif; ?>
	</section>

	<section class="mm-doc__sec mm-story">
		<h2>はじまりは、楽しいシールでした。</h2>
		<p>「これもあったら楽しい」「あれもあったら」。<br>そうやって集めていくうちに、気づけばいろんなものが並ぶお店になりました。</p>
		<p>カードも、ドールハウスも、小さな動物のおうちも。<br>見た目はばらばらですが、ひとつだけ同じところがあります。<br>どれにも、届いたあとの小さな物語があります。</p>
		<p>あなたの毎日がちょっと楽しくなると、私たちの毎日もちょっと楽しくなります。<br>そんなお話を聞かせてくださった皆さまのおかげで、moin moin は続いています。</p>
		<?php moinmoin_voices(); ?>
	</section>

	<section class="mm-doc__sec mm-story">
		<h2>箱を開けるところは、<br>見られないけれど</h2>
		<p>あなたが箱を開ける瞬間を、私たちは見ることができません。</p>
		<p>だから、どんな顔をしてくれるかなと想像しながら、ひとつずつ準備しています。<br>ちょっと驚いてもらえたら、こっそり喜びます。</p>
		<p>この世界を、一緒にちょっとだけ楽しくしましょう。</p>
		<p class="mm-doc__btns"><a class="mm-btn" data-cat-spot="play" href="<?php echo esc_url( home_url( '/' ) ); ?>">お店を見てまわる</a></p>
	</section>

	<section class="mm-doc__sec">
		<h2>安心してお買い物いただくために</h2>
		<div class="mm-doc__cards" data-mm-reveal>
			<div><p class="mm-en"><?php moinmoin_first_icon( 'inspect' ); ?><span>01</span></p><h3>日本で検品してからお届け</h3><p>商品は日本の事務所で検品し、国内の倉庫から発送しています。</p></div>
			<div><p class="mm-en"><?php moinmoin_first_icon( 'ship' ); ?><span>02</span></p><h3>最短当日出荷</h3><p>ご注文の品は国内の倉庫から、最短で当日に出荷します。土日祝も配達されます。</p></div>
			<div><p class="mm-en"><?php moinmoin_first_icon( 'shipping-fee' ); ?><span>03</span></p><h3><?php echo esc_html( moinmoin_free_shipping_text( true ) ); ?></h3><p>送料は全国一律550円。離島や一部地域でも追加の送料はかかりません。</p></div>
			<div><p class="mm-en"><?php moinmoin_first_icon( 'support' ); ?><span>04</span></p><h3>届いたあとも安心</h3><p>万一の不良や不足は、交換・お取り替えで対応します。到着から7日以内にご連絡ください。</p></div>
			<div><p class="mm-en"><?php moinmoin_first_icon( 'parts' ); ?><span>05</span></p><h3>ドールハウスはパーツ保証つき</h3><p>組み立て中に足りないパーツや破損が見つかったら、そのパーツをお送りします。</p></div>
			<div><p class="mm-en"><?php moinmoin_first_icon( 'contact' ); ?><span>06</span></p><h3>フォームとLINEでご相談</h3><p>商品のこと、まとめ買いのこと。平日11:00〜18:00にスタッフがお返事します。</p></div>
		</div>
	</section>

	<section class="mm-doc__sec">
		<h2>お買い物の流れ</h2>
		<ol class="mm-doc__steps">
			<li><?php moinmoin_first_icon( 'cart' ); ?><span><b>商品を選ぶ</b>商品ページで「カートに入れる」を押します。</span></li>
			<li><?php moinmoin_first_icon( 'order' ); ?><span><b>お届け先を入力</b>会員登録をすると、次回から入力が省けます。登録なしでもご購入いただけます。</span></li>
			<li><?php moinmoin_first_icon( 'payment' ); ?><span><b>お支払い</b>クレジットカードでお支払いいただけます。</span></li>
			<li><?php moinmoin_first_icon( 'delivery' ); ?><span><b>お届け</b>お届けはメールでお知らせします。ご注文当日から3日程度で発送します。お届け日時のご指定も可能ですが、システムの都合によりお受けできない場合がございます。その場合は、最初のメールでお知らせいたします。</span></li>
		</ol>
		<p>くわしくは <a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド</a> をご覧ください。</p>
	</section>

	<section class="mm-doc__sec">
		<h2>ドールハウスがはじめての方へ</h2>
		<p>当店のドールハウスキットには、当店オリジナルの日本語スタートガイドを同梱しています。紙パーツの接着のコツや、LEDの点灯テストなど、作りはじめる前に知っておきたいことを写真でご案内しています。</p>
		<div class="mm-doc__imgs">
			<img src="<?php echo esc_url( $mm_uri . '/assets/common/dh-guide.jpg' ); ?>" alt="日本語スタートガイドつき" loading="lazy">
		</div>
		<p class="mm-doc__btns"><a class="mm-btn" href="<?php echo esc_url( home_url( '/dollhouse-guide/' ) ); ?>">はじめてのドールハウス</a></p>
	</section>

	<section class="mm-doc__sec">
		<h2>いつものお店でも</h2>
		<p>Amazon・楽天市場・Qoo10 にもお店があります。ポイントを貯めているお店や、使い慣れたお店からもお買い求めいただけます。各商品ページの「いつものお店でも買えます」からどうぞ。</p>
	</section>
</div>
<?php moinmoin_explore(); ?>
<?php
get_footer();
