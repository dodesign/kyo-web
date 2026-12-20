<?php
/**
 * ドールハウスの案内（/dollhouse-guide/）。原稿: 自社ショップ/原稿_ドールハウス案内と初めての方へ.md（2026-12-20 沙織さん）
 * 写真は assets/dh/（商品画像から切り出したもの）。年齢の数字は書かない。
 */

get_header();
$mm_dh   = home_url( '/category/item/itemgenre/dollhouse/' );
$mm_img  = get_stylesheet_directory_uri() . '/assets/dh/';
$mm_ja   = get_category_by_slug( 'dh-ja' );
$mm_jaul = $mm_ja ? get_category_link( $mm_ja ) : $mm_dh;
$mm_4h   = moinmoin_id_by_code( '2511dh477' );
$mm_4hu  = $mm_4h ? get_permalink( $mm_4h ) : $mm_dh;
$mm_pick = array(
	array( '2511dh477', '4時間で完成', '街角の小さなカフェバー', '4時間ほど・★1・英語説明書', 'パーツはカット済み。切らずに、組んで貼っていくだけ。最初のひとつにいちばん選ばれています。' ),
	array( '2302dh371', '日本語説明書つき', 'くまの小物入れ「桜トレイン」', '12時間以内・★1', '手のひらサイズ。缶のふたを開けると、小さな世界。' ),
	array( '20101DH138', '日本語説明書つき', '犬と暮らす部屋（クリスマスパーティー）', '12時間ほど・★2', '部屋をまるごとひとつ。アクリルケースつきで、そのまま飾れます。' ),
	array( '2602dh485', '小さめ・人気', '昭和のラーメン屋台', '12時間以内・★2・英語説明書', 'のれんと提灯の、小さな屋台。棚にちょうど置ける大きさです。' ),
	array( '2405dh419', 'いちばん人気', '魔法のお店「マジックシティ」', '13〜25時間・★3・英語説明書', '当店でいま、いちばん選ばれているキット。猫のいる魔法の街角。' ),
	array( '2208dh342', '日本語説明書つき・大きめ', '旅館「雅泉（まさみ）」', '50時間以上・★3', 'もみじの庭と、オルゴールつき。時間をかけて、じっくり作りたい方に。' ),
);
?>
<div id="primary" class="mm-inner mm-doc mm-dhg">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span><a href="<?php echo esc_url( $mm_dh ); ?>">ドールハウス・ミニチュア</a><span>›</span>はじめてのドールハウス</nav>

	<section class="mm-dhg__hero2">
		<img src="<?php echo esc_url( $mm_img . 'hero.jpg' ); ?>" alt="小さな椅子とテーブルのある、ミニチュアの庭">
		<div class="mm-dhg__hero2text">
			<p class="mm-en">Dollhouse</p>
			<h1>指先ほどの木が、<br>椅子になる。</h1>
			<p>最初は、ただの小さな木です。<br>ふたつ貼り合わせると、それが椅子になります。</p>
			<a class="mm-btn" href="#dhg-pick">最初のひとつを選ぶ</a>
		</div>
	</section>

	<section class="mm-doc__sec mm-dhg__sec">
		<p class="mm-en mm-dhg__no">01</p>
		<h2>ただの木が、世界になっていく。</h2>
		<p class="mm-dhg__lede">小さな木をふたつ貼ると椅子に。もうひとつ貼るとテーブルに。<br>ちょっとしたことの積み重ねで、気づけば部屋がひとつできています。</p>
		<div class="mm-dhg__build" aria-label="パーツを置いていくと、ドールハウスができあがる">
			<div class="mm-dhg__stage">
				<img src="<?php echo esc_url( $mm_img . 'step1.jpg' ); ?>" alt="並べたパーツ">
				<img src="<?php echo esc_url( $mm_img . 'step2.jpg' ); ?>" alt="壁と棚が立ったところ" loading="lazy">
				<img src="<?php echo esc_url( $mm_img . 'step3.jpg' ); ?>" alt="小物をひとつずつ置いていく" loading="lazy">
				<img src="<?php echo esc_url( $mm_img . 'step4.jpg' ); ?>" alt="明かりを灯して完成" loading="lazy">
			</div>
			<ol class="mm-dhg__steps">
				<li>パーツを並べる</li>
				<li>壁と棚を立てる</li>
				<li>小物を置いていく</li>
				<li>明かりを灯す</li>
			</ol>
		</div>
		<p class="mm-dhg__note">写真は <a href="<?php echo esc_url( $mm_4hu ); ?>">街角の小さなカフェバー</a>。4時間ほどで、ここまでできます。</p>
	</section>

	<section class="mm-doc__sec mm-dhg__sec mm-dhg__split">
		<div class="mm-dhg__splitimg"><img src="<?php echo esc_url( $mm_img . 'hands1.jpg' ); ?>" alt="ピンセットで紙のパーツを外す手元" loading="lazy"><img src="<?php echo esc_url( $mm_img . 'hands2.jpg' ); ?>" alt="小さな部屋に家具を置いていく手元" loading="lazy"></div>
		<div class="mm-dhg__splittext">
			<p class="mm-en mm-dhg__no">02</p>
			<h2>帰ってきて、<br>少しだけ別の世界へ。</h2>
			<p>楽しくない日もあります。そんな日に、小さな部屋を少しだけ作る。手を動かしているあいだは、不思議とほかのことを忘れています。</p>
			<h3>動画を見ながらで、いいんです。</h3>
			<p>YouTube や TikTok を見る時間も、いい時間です。見ながら空いた手で、ちょっとだけ何か貼ってみませんか。見終わるころには、椅子がひとつできているかもしれません。</p>
		</div>
	</section>

	<section class="mm-dhg__night">
		<p class="mm-en mm-dhg__no">03</p>
		<h2>最後に、明かりを灯す。</h2>
		<p class="mm-dhg__lede">LEDをつけると、作ってきたものが「部屋」になります。<br>ここが、いちばんのごほうびです。</p>
		<div class="mm-dhg__lights" data-mm-reveal>
			<img class="is-main" src="<?php echo esc_url( $mm_img . 'night1.jpg' ); ?>" alt="明かりの灯った魔法の街のドールハウス" loading="lazy">
			<img src="<?php echo esc_url( $mm_img . 'night2.jpg' ); ?>" alt="夜に明かりの灯る、和風の家のドールハウス" loading="lazy">
			<img src="<?php echo esc_url( $mm_img . 'night3.jpg' ); ?>" alt="明かりの灯った時計塔の城" loading="lazy">
			<img src="<?php echo esc_url( $mm_img . 'night4.jpg' ); ?>" alt="ステンドグラスの光る家" loading="lazy">
		</div>
	</section>

	<section class="mm-doc__sec">
		<h2>はじめる前の、よくある質問</h2>
		<details class="mm-faq" open><summary>不器用でも作れますか？</summary><p>作れます。はじめての方は、小さめのキットや、日本語説明書つきのキットからどうぞ。パーツは多いですが、ひとつひとつは「切る・折る・貼る」の繰り返しです。</p></details>
		<details class="mm-faq"><summary>説明書は日本語ですか？</summary><p>キットによって違います。<a href="<?php echo esc_url( $mm_jaul ); ?>">日本語説明書つきのキット</a>は、まとめてご覧いただけます。どのキットにも、当店オリジナルの日本語スタートガイド（接着のコツ、LEDの点灯テストなど）を同梱しています。</p></details>
		<details class="mm-faq"><summary>どのくらい時間がかかりますか？</summary><p>小さなキットで4時間ほど、大きなキットは50時間以上かかります。<a href="<?php echo esc_url( $mm_4hu ); ?>">4時間ほどで作れる「街角の小さなカフェバー」</a>は、パーツがカット済みで、組んで貼っていくだけ。最初のひとつに人気です。大きなキットは、何日かに分けて楽しむものです。</p></details>
		<details class="mm-faq"><summary>パーツが足りない・壊してしまったら？</summary><p>足りないパーツや、作っている途中でうっかり壊してしまったパーツは、無料でお送りしています。お申し込みの流れと、対象になる場合・ならない場合は、<a href="https://moin-moin.shop/dh-parts/">パーツ保証のページ</a>でご案内しています。</p></details>
		<details class="mm-faq"><summary>大きいものは、初心者には難しいですか？</summary><p>むしろ、大きいもののほうが作りやすいかもしれません。小さいドールハウスのほうがパーツが細かくて苦戦する、という声も多いです。大きいものでも、コツコツ根気よく作っていただければ大丈夫ですよ。</p></details>
		<details class="mm-faq"><summary>子どもと一緒に作れますか？</summary><p>作れます。小さなパーツや刃物、接着剤を使うので、小学生のお子さまは大人の方と一緒にどうぞ。親子で少しずつ進めて、夏休みの思い出に作ってくださる方もいます。</p></details>
	</section>

	<section class="mm-doc__sec mm-dhg__parts">
		<h2>パーツ保証</h2>
		<p class="mm-dhg__lead">作り始めてから気づくことが、ほとんどです。</p>
		<p>パーツが足りない。うっかり折ってしまった。そんなときのために、パーツ保証をご用意しています。</p>
		<ul>
			<li>対象のパーツは、パーツ代・送料とも無料でお送りします</li>
			<li>最短1週間でお届け（お取り寄せのときは1か月ほど。その場合は必ずご連絡します）</li>
			<li>お申し込みの流れと条件は、パーツ保証のページでご確認ください</li>
		</ul>
		<p>最後まで作りきってもらうことが、私たちの願いです。</p>
		<p class="mm-doc__btns"><a class="mm-btn" href="https://moin-moin.shop/dh-parts/">パーツ保証のページを見る</a></p>
	</section>

	<section class="mm-doc__sec mm-dhg__last" id="dhg-pick">
		<h2>まずはひとつ、作ってみませんか。</h2>
		<p class="mm-dhg__lede">4時間でできるもの、日本語説明書つきのもの、大きなもの。<br>はじめての方に選ばれているキットです。</p>
		<div class="mm-dhg__picks" data-mm-reveal>
		<?php
		foreach ( $mm_pick as $mm_p ) :
			$mm_id = moinmoin_id_by_code( $mm_p[0] );
			if ( ! $mm_id ) {
				continue;
			}
			$mm_post = get_post( $mm_id );
			?>
			<a class="mm-dhg__pick" href="<?php echo esc_url( get_permalink( $mm_id ) ); ?>">
				<span class="mm-dhg__tag"><?php echo esc_html( $mm_p[1] ); ?></span>
				<span class="mm-card__img"><img src="<?php echo esc_url( usces_the_itemImageURL( 0, 'return', $mm_post ) ); ?>" alt="<?php echo esc_attr( $mm_p[2] ); ?>" loading="lazy"></span>
				<b><?php echo esc_html( $mm_p[2] ); ?></b>
				<span class="mm-dhg__meta"><?php echo wp_kses_post( usces_the_firstPriceCr( 'return', $mm_post ) ); ?> 税込　／　<?php echo esc_html( $mm_p[3] ); ?></span>
				<span class="mm-dhg__say"><?php echo esc_html( $mm_p[4] ); ?></span>
			</a>
		<?php endforeach; ?>
		</div>
		<p class="mm-doc__btns">
			<?php if ( $mm_ja ) : ?>
			<a class="mm-more" href="<?php echo esc_url( $mm_jaul ); ?>">日本語説明書つきのキットをすべて見る（<?php echo (int) $mm_ja->count; ?>点）　→</a>
			<?php endif; ?>
		</p>
		<p class="mm-doc__btns"><a class="mm-btn mm-btn--line" href="<?php echo esc_url( $mm_dh ); ?>">ドールハウスをすべて見る</a></p>
	</section>
</div>
<?php
get_footer();
