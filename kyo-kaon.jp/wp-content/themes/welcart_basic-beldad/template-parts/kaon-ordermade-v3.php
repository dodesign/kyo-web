<?php
/**
 * オーダーメイド（/service/ordermade/）。2026-12-13 作成・公開。
 * 「お話を聞いて、石と色を提案する」ことを前に出した構成。写真を大きく使う。
 *
 * ★page-ordermade.php から呼ばれる（固定ページ「ordermade」。本文ではなくこのファイルの中身が表示される）。
 *   以前のURL /case/461/ は 301 で転送している（inc/kaon-home.php の kaon_ordermade_redirect）。
 * ★写真は assets/images/om/ に置いてある（ローカルの撮影データを縮小したもの）。
 *   お話を伺う人の肩書き・資格は、ワークショップ（Elementor・固定ページ 6000）と合わせること。
 * ★ヒーローの動画（om-hero.mp4＝PC、om-hero-sp.mp4＝スマホ。音なし・約15秒のループ）は、
 *   2018年のブランド映像（06.画像素材/181229_動画）と、ご縁珠動画の素材（光の輪）から切り出してつないだもの。
 *   動画が再生できないときは、うしろの写真（om-hero.jpg）がそのまま見える。
 * ★事例の写真（om-case1.jpg・om-case2.jpg）と辰尾の言葉は、
 *   05,インスタ運用/up用/★済/2604_オーダーメイド にある完成品の写真と、お客様へお送りしたメールから。
 *   お客様のお名前は出さないこと。
 * ★ヒントの小さな絵（om-hint1〜6.svg）は、こちらで描いた水彩風の絵。SVG をそのままページに書き出している。
 */

$kn_ask = home_url( '/contact/?title=' . rawurlencode( 'オーダーメイドのご相談' ) );
$kn_dir = get_stylesheet_directory_uri() . '/assets/images/om/';

$kn_promises = array(
	array(
		'en'  => 'LISTEN',
		't'   => 'とことん、聴きます。',
		'p'   => '悩みも、願いも、まだ言葉になっていない気持ちも。うまく話せなくて大丈夫です。雑談のような時間のなかに、あなたの一本の手がかりがあります。時間は気にせず、何でもお話しください。',
		'img' => 'om-listen.jpg',
		'alt' => 'お客様とお話ししながら珠を選ぶようす',
	),
	array(
		'en'  => 'CHOOSE',
		't'   => 'あなたの本質を見つめて、<br>石を選びます。',
		'p'   => '三代にわたって念珠をつくり続けてきた数珠屋の、石を見る目。意味、色、質感、珠の大きさ、手にしたときの重み。数えきれない石のなかから、「いまのあなたに、この石を」と言える一粒を選び抜きます。',
		'img' => 'om-stone.jpg',
		'alt' => '一粒の珠を手に取って選ぶ',
	),
	array(
		'en'  => 'COLOR',
		't'   => 'あなただけの色を、<br>ご提案します。',
		'p'   => '色彩心理診断士・カラーセラピストとして、色と心のつながりを学んできました。好きな色、なぜか惹かれる色、いまのあなたに寄り添う色。色の専門家だからできる、あなたのための配色です。',
		'img' => 'om-color.jpg',
		'alt' => 'カラーボトルと念珠',
	),
);

$kn_steps = array(
	array(
		't'   => 'ご相談・お見積り',
		'p'   => '何も決まっていなくて｜大丈夫です。｜お見積りは無料です。',
		'img' => 477,
	),
	array(
		't'   => '打ち合わせ',
		'p'   => 'ご来店・Zoom・｜お電話・メールで、｜イメージを共有します。',
		'img' => $kn_dir . 'om-meet.jpg', // 着物でお迎えしている写真（以前はメディアID 480。考え込んでいるように見えたので変更）
	),
	array(
		't'   => '制作',
		'p'   => '試作をお写真で｜ご確認いただき、｜ご意見をもとに｜修正します。',
		'img' => $kn_dir . 'om-make.jpg', // 手もとの写真（以前は旧本文の動画を出していた）
	),
	array(
		't'   => '納品',
		'p'   => '郵送、または｜ご来店で｜お渡しします。',
		'img' => 479,
	),
);

$kn_hints = array(
	array( '何をつくりたいか', '宗派の念珠、ブレスレット など' ),
	array( 'お使いになる方', '男性・女性、手首まわり' ),
	array( 'お好きな色や石', '近いイメージの写真があれば' ),
	array( '込めたい想い・願い', '贈り物なら、贈る方のことも' ),
	array( 'ご予算', 'おおよその目安で大丈夫です' ),
	array( 'ご希望の時期', '法事やお祝いなど、お使いになる日' ),
);

// assets/images/om/ の SVG を、そのままページに書き出す
// 「｜」で区切った文を、区切りごとにまとまって折り返すようにする（1文字だけ次の行に落ちるのを防ぐ）
$kn_ib = function ( $t ) {
	return '<span class="kn-ib">' . implode( '</span><span class="kn-ib">', array_map( 'esc_html', explode( '｜', $t ) ) ) . '</span>';
};
$kn_svg = function ( $name ) {
	$f = get_stylesheet_directory() . '/assets/images/om/' . $name;
	return is_readable( $f ) ? file_get_contents( $f ) : '';
};

$kn_works = new WP_Query( array(
	'cat'                 => 16, // 制作事例
	'post__not_in'        => array( 461 ),
	'posts_per_page'      => 6,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
) );
?>
<div id="primary" class="site-content kn-page kn-om2 kn-om3">
	<div id="content" role="main">

		<?php /* ---------- ヒーロー ---------- ★<header> にしないこと（親テーマの #content header 指定に負ける） */ ?>
		<div class="kn-pghero kn-om3__hero kn-full">
			<?php echo kaon_img( $kn_dir . 'om-hero.jpg', 'full', '', array( 'class' => 'kn-pghero__img', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			<video class="kn-om3__herov" muted loop playsinline preload="none" aria-hidden="true" tabindex="-1" data-pc="<?php echo esc_url( $kn_dir . 'om-hero.mp4' ); ?>" data-sp="<?php echo esc_url( $kn_dir . 'om-hero-sp.mp4' ); ?>"></video>
			<div class="kn-pghero__body">
				<p class="kn-pghero__eyebrow">ORDER MADE</p>
				<h1 class="kn-om3__h1"><small>京念珠・数珠ブレスレットのオーダーメイド</small><span class="kn-ib">あなたの話から、</span><br><span class="kn-ib">お守りになる一本が</span><span class="kn-ib">生まれる。</span></h1>
				<p class="kn-om3__herolead"><span class="kn-ib">石を選ぶ前に、まず、</span><span class="kn-ib">あなたのことを聞かせてください。</span></p>
				<a class="kn-om3__btn" href="#kn-om3-contact">まずは話してみる</a>
			</div>
		</div>
		<script>
		/* ヒーローの動画：画面の幅に合うほうだけ読み込む。「動きを減らす」設定の人には出さない */
		(function(){var v=document.querySelector('.kn-om3__herov');if(!v||!window.matchMedia)return;
		if(matchMedia('(prefers-reduced-motion: reduce)').matches)return;
		v.addEventListener('playing',function(){v.classList.add('is-on');});
		v.src=matchMedia('(max-width:768px)').matches?v.getAttribute('data-sp'):v.getAttribute('data-pc');
		var p=v.play();if(p&&p.catch){p.catch(function(){});}})();
		</script>

		<?php /* ---------- 宣言 ---------- */ ?>
		<section class="kn-om3__mani kn-full">
			<div class="kn-wrap kn-wrap--narrow">
				<h2 class="kn-om3__manit" data-rv><span class="kn-ib">「どの石にしますか？」とは、</span><br><span class="kn-ib">最初に聞きません。</span></h2>
				<p class="kn-om3__manip" data-rv><span class="kn-ib">いま、どんな毎日を</span><span class="kn-ib">過ごしていますか。</span><br><span class="kn-ib">何に迷い、何を願い、</span><span class="kn-ib">どんな自分でありたいですか。</span></p>
				<p class="kn-om3__manip" data-rv><span class="kn-ib">喜芳工房のオーダーメイドは、</span><span class="kn-ib">石選びより先に、</span><br><span class="kn-ib"><strong>あなたのお話を伺うところ</strong>から</span><span class="kn-ib">始まります。</span></p>
				<p class="kn-om3__manip" data-rv><span class="kn-ib">ご希望どおりに組むだけなら、</span><span class="kn-ib">どこでもできる。</span><br><span class="kn-ib">私たちは、</span><span class="kn-ib">あなたの話のなかから</span></p>
				<p class="kn-om3__maniend" data-rv><span class="kn-ib">「あなたのための一本」を</span><span class="kn-ib">見つけ出し、</span><span class="kn-ib">つくり上げます。</span></p>
			</div>
		</section>

		<div class="kn-om3__strip kn-full" aria-hidden="true">
			<?php echo kaon_img( $kn_dir . 'om-strip1.jpg', 'full', '' ); ?>
			<?php echo kaon_img( $kn_dir . 'om-strip2.jpg', 'full', '' ); ?>
			<?php echo kaon_img( $kn_dir . 'om-strip3.jpg', 'full', '' ); ?>
		</div>

		<?php /* ---------- 3つの約束 ---------- */ ?>
		<section class="kn-om3__pros kn-full">
			<div class="kn-wrap">
				<div class="kn-om3__proshead" data-rv>
					<p class="kn-om3__en">OUR PROMISE</p>
					<h2 class="kn-om3__sect"><span class="kn-ib">私たちの、</span><span class="kn-ib">三つの約束。</span></h2>
				</div>
			</div>
			<?php /* 写真は画面の端まで。左右を交互に入れ替える（CSS の nth-of-type） */ ?>
			<?php foreach ( $kn_promises as $i => $p ) : ?>
			<div class="kn-om3__pro">
				<figure class="kn-om3__proimg"><?php echo kaon_img( $kn_dir . $p['img'], 'full', $p['alt'] ); ?></figure>
				<div class="kn-om3__probd" data-rv>
					<p class="kn-om3__prono"><b>0<?php echo (int) $i + 1; ?></b><?php echo esc_html( $p['en'] ); ?></p>
					<h3 class="kn-om3__prot"><?php echo wp_kses( $p['t'], array( 'br' => array() ) ); ?></h3>
					<p class="kn-om3__prop"><?php echo esc_html( $p['p'] ); ?></p>
				</div>
			</div>
			<?php endforeach; ?>
		</section>

		<?php /* ---------- お話を伺う人 ---------- */ ?>
		<section class="kn-om3__who kn-full">
			<div class="kn-om3__whoin">
				<figure class="kn-om3__whoph"><?php echo kaon_img( $kn_dir . 'om-person.jpg', 'full', '辰尾由佳' ); ?></figure>
				<div class="kn-om3__whobd" data-rv>
					<p class="kn-om3__en">お話を伺う人</p>
					<h2 class="kn-om3__sect"><span class="kn-ib">「話してよかった」と、</span><br><span class="kn-ib">思っていただける</span><span class="kn-ib">時間を。</span></h2>
					<p class="kn-om3__whoq">石を選ぶ前に、まずお話を聞かせてください。「この石を使いたい」というご希望はもちろん、いま抱えていること、これからどうありたいかも。色の知識と、祖母から受け継いだ念珠の技術で、「あなたにはこれが合うのでは」という一本を、私がご提案します。</p>
					<p class="kn-om2__promise">ご相談から石選び、デザインのご提案まで、辰尾が担当します。</p>
					<p class="kn-om2__sign">京念珠師・カラーセラピスト<b>辰尾 由佳</b></p>
					<ul class="kn-om2__creds">
						<li>色彩検定2級</li>
						<li>色彩心理診断士</li>
						<li>センセーショントリコロール認定講師</li>
					</ul>
				</div>
			</div>
		</section>

		<?php /* ---------- 写真の帯 ---------- */ ?>
		<section class="kn-om3__band kn-full">
			<?php echo kaon_img( $kn_dir . 'om-hands.jpg', 'full', '', array( 'class' => 'kn-om3__bandimg' ) ); ?>
			<div class="kn-wrap kn-wrap--narrow" data-rv>
				<h2 class="kn-om3__bandt"><span class="kn-ib">身につけるたび、</span><br><span class="kn-ib">背中を押してくれる</span><span class="kn-ib">一本を。</span></h2>
				<p class="kn-om3__bandp"><span class="kn-ib">お守りのように、</span><span class="kn-ib">そっと持っているだけでいい。</span><br><span class="kn-ib">迷ったとき、踏み出したいとき、</span><span class="kn-ib">手首のその一本が、</span><br><span class="kn-ib">あなたの味方でありますように。</span></p>
			</div>
		</section>

		<?php /* ---------- こんなご相談を ---------- */ ?>
		<section class="kn-om3__ask kn-full">
			<div class="kn-om3__askin">
				<div class="kn-om3__askbd" data-rv>
					<p class="kn-om3__en">REQUEST</p>
					<h2 class="kn-om3__sect"><span class="kn-ib">何も決まって</span><span class="kn-ib">いなくても、</span><br><span class="kn-ib">大丈夫です。</span></h2>
					<p class="kn-om3__askp">各宗派の本式・略式の念珠から、数珠ブレスレット、ペンダントまで。お茶を飲みながらのおしゃべりから、始めましょう。</p>
					<ul class="kn-om2__asks">
						<li>宗派の本式・略式を、好きな色で</li>
						<li>探している石・材質で</li>
						<li>込めたい想い・願いから</li>
						<li>ご予算に合わせて</li>
						<li>毎日つけるブレスレットを</li>
					</ul>
				</div>
				<figure class="kn-om3__askph"><?php echo kaon_img( $kn_dir . 'om-salon.jpg', 'full', 'サロンでお茶を点てる辰尾' ); ?></figure>
			</div>
		</section>

		<?php /* ---------- ご相談の実例 ---------- ★「いつ・何日後」の流れは、下の「流れ」にまとめた（重なっていたため） */ ?>
		<section class="kn-sec kn-sec--tint kn-full kn-om3__casesec">
			<div class="kn-wrap">
				<div class="kn-om3__center" data-rv>
					<p class="kn-om3__en">CASE</p>
					<h2 class="kn-om3__sect"><span class="kn-ib">たとえば、</span><span class="kn-ib">こんな一本が</span><span class="kn-ib">生まれました。</span></h2>
					<p class="kn-om3__sub">男性用 数珠ブレスレットのご相談</p>
				</div>

				<div class="kn-om3__req" data-rv>
					<p class="kn-om2__label">いただいたご相談</p>
					<p class="kn-om3__reqq"><span class="kn-ib">「毎日身につけられる、</span><span class="kn-ib">男性用の数珠ブレスレットを</span><span class="kn-ib">つくりたい」</span></p>
					<dl class="kn-om2__spec">
						<dt>願い</dt><dd>運気の向上／災いや不要な縁からの守護／仕事運・金運</dd>
						<dt>雰囲気</dt><dd>派手すぎない、落ち着いた高級感。長く愛用できるもの</dd>
						<dt>石</dt><dd>黒曜石をベースに、モリオンとタイガーアイを</dd>
						<dt>使い方</dt><dd>毎日着けるので、丈夫さ・着け心地を重視</dd>
						<dt>玉の大きさ</dt><dd>12mmほど</dd>
						<dt>ご予算</dt><dd>3〜5万円ほど</dd>
					</dl>
				</div>

				<p class="kn-om3__arrow" aria-hidden="true"><span>お話を伺って</span></p>

				<div class="kn-om3__case">
					<figure class="kn-om3__caseph" data-rv>
						<?php echo kaon_img( $kn_dir . 'om-case1.jpg', 'full', '完成した男性用 数珠ブレスレット', array( 'class' => 'kn-om3__caseph1' ) ); ?>
						<?php echo kaon_img( $kn_dir . 'om-case2.jpg', 'full', '桐箱に納めたところ', array( 'class' => 'kn-om3__caseph2' ) ); ?>
						<figcaption>完成した一本。桐箱に納めてお届けしました。</figcaption>
					</figure>

					<div class="kn-om2__ans" data-rv>
						<p class="kn-om2__label">喜芳工房からのご提案</p>
						<p class="kn-om2__concept"><span class="kn-ib">「守りを整え、</span><span class="kn-ib">運を引き上げる一本」</span></p>
						<p class="kn-om2__ansp">ご希望の願いに、できる限り添えるように石を選び、デザインしました。</p>
						<ul class="kn-om2__stones">
							<li><b>中心</b><span>甲府で丁寧に手研磨された<em>シルバーオブシディアン</em></span><small>守りと、本来の判断力を</small></li>
							<li><b>向玉</b><span>カットを施した<em>虎眼石</em></span><small>仕事運・金運の流れを捉える</small></li>
							<li><b>天玉</b><span><em>オニキス</em></span><small>流れを「続けられる力」へ</small></li>
						</ul>
						<p class="kn-om2__price">このときのお見積り<b>30,000円</b><small>（税別）</small></p>
					</div>
				</div>

				<?php /* 辰尾の言葉。1つめはお客様へお送りしたメールから、2つめはお渡しのあとに書いた文章から（どちらも原文のまま） */ ?>
				<div class="kn-om3__voice" data-rv>
					<p class="kn-om3__en">辰尾より</p>
					<p class="kn-om3__voicet"><span class="kn-ib">「派手さではなく、</span><span class="kn-ib">確かな積み重ねで</span><span class="kn-ib">運を育てていくための</span><span class="kn-ib">一本です。」</span></p>
					<p class="kn-om3__voicep">完成したブレスレットをご覧いただいた瞬間、とても喜んでくださったことが印象に残っています。<br>ただ身につけるものではなく、今のご自身に寄り添う存在として。<br>想いをかたちにするお手伝いができたこと、心より嬉しく思います。</p>
					<p class="kn-om3__voiceby">京念珠師・カラーセラピスト　辰尾 由佳</p>
				</div>
			</div>
		</section>

		<?php /* ---------- 制作の流れ ---------- */ ?>
		<section class="kn-sec kn-full kn-om3__flowsec">
			<div class="kn-wrap">
				<div class="kn-om3__center" data-rv>
					<p class="kn-om3__en">FLOW</p>
					<h2 class="kn-om3__sect"><span class="kn-ib">ご相談から、</span><span class="kn-ib">お手元に届くまで。</span></h2>
				</div>
				<ol class="kn-om3__flow">
					<?php foreach ( $kn_steps as $i => $s ) : ?>
					<li data-rv>
						<div class="kn-om3__flowimg">
							<?php echo kaon_img( $s['img'], 'medium_large', $s['t'] ); ?>
						</div>
						<p class="kn-om3__flowno">0<?php echo (int) $i + 1; ?></p>
						<h3 class="kn-om3__flowt"><?php echo esc_html( $s['t'] ); ?></h3>
						<p class="kn-om3__flowp"><?php echo $kn_ib( $s['p'] ); // phpcs:ignore -- 中で esc_html 済み ?></p>
					</li>
					<?php endforeach; ?>
				</ol>
				<p class="kn-om3__flownote" data-rv><span class="kn-ib">上の事例では、ご相談の<b>2日後</b>にご返信、</span><span class="kn-ib"><b>約3週間後</b>に</span><span class="kn-ib">デザイン案を</span><span class="kn-ib">お届けしました。</span></p>
			</div>
		</section>

		<?php /* ---------- これまでの制作事例 ---------- */ ?>
		<?php if ( $kn_works->have_posts() ) : ?>
		<section class="kn-sec kn-sec--tint kn-full">
			<div class="kn-wrap">
				<div class="kn-head"><h2><small>WORKS</small>これまでの制作事例</h2></div>
				<div class="kn-om__works kn-om2__works">
					<?php while ( $kn_works->have_posts() ) : $kn_works->the_post(); ?>
					<a href="<?php the_permalink(); ?>" data-rv>
						<span class="kn-om__im"><?php the_post_thumbnail( 'medium_large' ); ?></span>
						<span class="kn-om__cap"><small><?php echo esc_html( get_the_date( 'Y.m' ) ); ?></small><?php echo esc_html( preg_replace( '/^【[^】]*】\s*/u', '', get_the_title() ) ); ?></span>
					</a>
					<?php endwhile; wp_reset_postdata(); ?>
				</div>
			</div>
		</section>
		<?php endif; ?>

		<?php /* ---------- ご相談のときに ---------- */ ?>
		<section class="kn-sec kn-full kn-om3__hintsec">
			<div class="kn-wrap">
				<div class="kn-om3__center" data-rv>
					<p class="kn-om3__en">HINT</p>
					<h2 class="kn-om3__sect"><span class="kn-ib">こんなことを、</span><span class="kn-ib">聞かせてください。</span></h2>
					<p class="kn-om3__sub">わかる範囲で大丈夫です。お話ししながら、一緒に決めていきましょう。</p>
				</div>
				<ul class="kn-om3__hints">
					<?php foreach ( $kn_hints as $i => $h ) : ?>
					<li data-rv>
						<?php echo $kn_svg( 'om-hint' . ( (int) $i + 1 ) . '.svg' ); // phpcs:ignore -- テーマ内の SVG ?>
						<b><?php echo esc_html( $h[0] ); ?></b>
						<span><?php echo esc_html( $h[1] ); ?></span>
					</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>

		<section id="kn-om3-contact" class="kn-fix__cta kn-om3__cta kn-full">
			<?php echo kaon_img( 8052, '1536x1536', '', array( 'class' => 'kn-fix__ctaimg' ) ); // 職人の手仕事の写真 ?>
			<div class="kn-wrap kn-wrap--narrow" data-rv>
				<p class="kn-pghero__eyebrow">CONTACT</p>
				<h2>まずは、お話だけでも。</h2>
				<p class="kn-fix__ctalead"><span class="kn-ib">お見積りは無料です。</span><span class="kn-ib">何も決まっていなくて大丈夫。</span><br><span class="kn-ib">「こんなことは難しいかな」という</span><span class="kn-ib">ご希望も、まずはお聞かせください。</span></p>
				<div class="kn-fix__ctas">
					<a class="kn-fix__tel" href="tel:0757216600"><small>お電話（受付 9:00–18:00）</small>075-721-6600</a>
					<a class="kn-fix__mail" href="<?php echo esc_url( $kn_ask ); ?>"><small>メール（24時間受付）</small>フォームで相談する</a>
				</div>
				<p class="kn-fix__shop">ご来店でのご相談は <a href="#kn-shops">北山本店・烏丸店</a> へ。</p>
			</div>
		</section>

	</div><!-- #content -->
</div><!-- #primary -->
