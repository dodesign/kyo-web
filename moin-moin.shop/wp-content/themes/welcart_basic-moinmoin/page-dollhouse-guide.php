<?php
/**
 * ドールハウスの案内（/dollhouse-guide/）。原稿: 自社ショップ/原稿_ドールハウス案内と初めての方へ.md（2026-12-20 沙織さん）
 * 年齢の数字は書かない。別に用意する道具の一覧は、スタートガイドの中身が決まってから足す。
 */

get_header();
$mm_dh   = home_url( '/category/item/itemgenre/dollhouse/' );
$mm_ja   = get_category_by_slug( 'dh-ja' );
$mm_pick = array(
	array( '2302dh371', 'まずはここから', 'くまの小物入れ「桜トレイン」', '12時間以内・★1', '手のひらサイズ。缶のふたを開けると、小さな世界。最初のひとつに。' ),
	array( '20101DH138', '部屋をひとつ作る', '犬と暮らす部屋（クリスマスパーティー）', '12時間ほど・★2', '部屋をまるごとひとつ。アクリルケースつきで、そのまま飾れます。' ),
	array( '2208dh342', 'じっくり大作', '旅館「雅泉（まさみ）」', '50時間以上・★3', '当店でいちばん選ばれているキット。もみじの庭と、オルゴールつき。時間をかけたい方に。' ),
);
$mm_top  = moinmoin_id_by_code( '2208dh342' );
?>
<div id="primary" class="mm-inner mm-doc mm-dhg">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span><a href="<?php echo esc_url( $mm_dh ); ?>">ドールハウス・ミニチュア</a><span>›</span>はじめてのドールハウス</nav>

	<section class="mm-dhg__hero">
		<?php if ( $mm_top ) : ?>
			<div class="mm-dhg__heroimg"><img src="<?php echo esc_url( usces_the_itemImageURL( 0, 'return', get_post( $mm_top ) ) ); ?>" alt="完成したドールハウス"></div>
		<?php endif; ?>
		<div class="mm-dhg__herotext">
			<p class="mm-en">Dollhouse</p>
			<h1>指先ほどの木が、<br>椅子になる。</h1>
			<p>最初は、ただの小さな木です。<br>ふたつ貼り合わせると、それが椅子になります。<br>そうやってひとつずつ、小さな世界ができていきます。</p>
			<a class="mm-btn" href="#dhg-pick">はじめての方におすすめの3つを見る</a>
		</div>
	</section>

	<section class="mm-doc__sec">
		<div class="mm-dhg__joys">
			<div><p class="mm-en">01</p><h3>ただの木が、世界になっていく。</h3><p>小さな木をふたつ貼ると椅子に。もうひとつ貼るとテーブルに。ちょっとしたことの積み重ねで、気づけば部屋がひとつできています。</p></div>
			<div><p class="mm-en">02</p><h3>帰ってきて、少しだけ別の世界へ。</h3><p>楽しくない日もあります。そんな日に、小さな部屋を少しだけ作る。手を動かしているあいだは、不思議とほかのことを忘れています。</p></div>
			<div><p class="mm-en">03</p><h3>動画を見ながらで、いいんです。</h3><p>YouTube や TikTok を見る時間も、いい時間です。見ながら空いた手で、ちょっとだけ何か貼ってみませんか。見終わるころには、椅子がひとつできているかもしれません。</p></div>
			<div><p class="mm-en">04</p><h3>最後に、明かりを灯す。</h3><p>LEDをつけると、作ってきたものが「部屋」になります。ここがいちばんのごほうびです。</p></div>
		</div>
	</section>

	<section class="mm-doc__sec">
		<h2>はじめる前の、よくある質問</h2>
		<details class="mm-faq" open><summary>不器用でも作れますか？</summary><p>作れます。はじめての方は、小さめで日本語説明書つきのキットからどうぞ。パーツは多いですが、ひとつひとつは「切る・折る・貼る」の繰り返しです。</p></details>
		<details class="mm-faq"><summary>どのくらい時間がかかりますか？</summary><p>小さなキットで12時間ほど、大きなキットは50時間以上かかります。一日で終わらせるものではなく、何日かに分けて楽しむものです。商品ページにそれぞれの目安を書いています。</p></details>
		<details class="mm-faq"><summary>説明書は日本語ですか？</summary><p>キットによって違います。日本語説明書つきのキットには印をつけています。どのキットにも、当店オリジナルの日本語スタートガイド（接着のコツ、LEDの点灯テストなど）を同梱しています。</p></details>
		<details class="mm-faq"><summary>パーツが足りない・壊してしまったら？</summary><p>無料でお送りします。期限はなく、何度でも使えます（くわしくは下の「パーツ保証」）。</p></details>
		<details class="mm-faq"><summary>子どもと一緒に作れますか？</summary><p>作れます。小さなパーツや刃物、接着剤を使うので、小学生のお子さまは大人の方と一緒にどうぞ。親子で少しずつ進めて、夏休みの思い出に作ってくださる方もいます。</p></details>
	</section>

	<section class="mm-doc__sec" id="dhg-pick">
		<h2>はじめての方におすすめの3つ</h2>
		<div class="mm-dhg__picks">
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
		<?php if ( $mm_ja ) : ?>
		<p class="mm-doc__btns"><a class="mm-more" href="<?php echo esc_url( get_category_link( $mm_ja ) ); ?>">日本語説明書つきのキットをすべて見る（<?php echo (int) $mm_ja->count; ?>点）　→</a></p>
		<?php endif; ?>
	</section>

	<section class="mm-doc__sec mm-dhg__parts">
		<h2>パーツ保証</h2>
		<p class="mm-dhg__lead">作り始めてから気づくことが、ほとんどです。</p>
		<p>パーツが足りない。うっかり折ってしまった。そんなときは、そのパーツを無料でお送りします。</p>
		<ul>
			<li>パーツ代・送料とも無料</li>
			<li>期限なし。何度でも</li>
			<li>最短1週間でお届け（お取り寄せのときは1か月ほど。その場合は必ずご連絡します）</li>
		</ul>
		<p>最後まで作りきってもらうことが、私たちの願いです。</p>
		<p class="mm-doc__btns"><a class="mm-btn" href="https://moin-moin.shop/dh-parts/">パーツ保証のお申し込み</a></p>
	</section>

	<section class="mm-doc__sec mm-dhg__last">
		<h2>まずはひとつ、作ってみませんか。</h2>
		<p class="mm-doc__btns"><a class="mm-btn" href="#dhg-pick">おすすめの3つに戻る</a>　<a class="mm-btn mm-btn--line" href="<?php echo esc_url( $mm_dh ); ?>">ドールハウスをすべて見る</a></p>
	</section>
</div>
<?php
get_footer();
