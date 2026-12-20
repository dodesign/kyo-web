<?php
/**
 * ご利用ガイド（/guide/）。決まりは楽天市場店の会社概要に合わせてある（送料だけ自社の550円）。
 */

get_header();
$mm_contact = home_url( '/contact/' );
?>
<div id="primary" class="mm-inner mm-doc">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>ご利用ガイド</nav>
	<header class="mm-list__head">
		<p class="mm-en">Shopping Guide</p>
		<h1>ご利用ガイド</h1>
	</header>

	<nav class="mm-subcats">
		<a href="#g-order">ご注文</a><a href="#g-pay">お支払い</a><a href="#g-ship">送料・配送</a><a href="#g-return">キャンセル・返品・交換</a><a href="#g-stock">在庫</a><a href="#g-member">会員</a><a href="#g-contact">お問い合わせ</a><a href="<?php echo esc_url( home_url( '/faq/' ) ); ?>">よくあるご質問 →</a>
	</nav>

	<section class="mm-doc__sec" id="g-order">
		<h2>ご注文について</h2>
		<p>商品ページの「カートに入れる」からご注文いただけます。ご注文が完了すると、確認のメールをお送りします。メールが届かないときは、迷惑メールのフォルダをご確認のうえ、<a href="<?php echo esc_url( $mm_contact ); ?>">お問い合わせフォーム</a>からご連絡ください。</p>
		<p>ノベルティや卸売りなど、まとまった数のご注文も承っています。お問い合わせフォームからご相談ください。</p>
	</section>

	<section class="mm-doc__sec" id="g-pay">
		<h2>お支払いについて</h2>
		<dl class="mm-doc__dl">
			<dt>クレジットカード</dt>
			<dd>VISA・Mastercard・JCB・American Express・Diners がご利用いただけます。<br>ご注文者さまと名義の異なるカードはご利用いただけません。</dd>
			<dt>領収書・適格請求書</dt>
			<dd>ご入用の方はお問い合わせフォームからお知らせください。適格請求書発行事業者の登録番号は T5130001068853 です。</dd>
		</dl>
	</section>

	<section class="mm-doc__sec" id="g-ship">
		<h2>送料・配送について</h2>
		<dl class="mm-doc__dl">
			<dt>送料</dt>
			<dd>全国一律 550円（税込）。<?php echo esc_html( moinmoin_free_shipping_text() ); ?>です。<br>離島・一部地域でも追加の送料はかかりません。</dd>
			<dt>出荷のタイミング</dt>
			<dd>国内の倉庫から、最短で当日、通常はご注文から3日以内に出荷します。出荷のときにメールでお知らせします。<br>配達は土日祝も行われます。学校や会社あてのご注文は、お受け取りいただける日にご注意ください。</dd>
			<dt>配送業者</dt>
			<dd>ヤマト運輸・佐川急便・日本郵便・Amazon のいずれかでお届けします。配送業者のご指定は承っておりません。</dd>
			<dt>お受け取りいただけなかったとき</dt>
			<dd>ご不在などで保管期間を過ぎると、商品は当店へ戻ります。その際はメールでご連絡します。再発送をご希望の場合は、再発送の送料550円をご負担ください。キャンセルをご希望の場合は、発送時の送料550円を差し引いてご返金します。ご連絡から7日以内にお返事をいただけない場合も、同じ扱いとさせていただきます。</dd>
			<dt>海外への発送</dt>
			<dd>海外への発送は行っておりません。</dd>
		</dl>
	</section>

	<section class="mm-doc__sec" id="g-return">
		<h2>キャンセル・返品・交換について</h2>
		<dl class="mm-doc__dl">
			<dt>ご注文後のキャンセル</dt>
			<dd>ご注文後すぐに出荷の手配が始まるため、出荷の手配が始まったあとのキャンセルはお受けできません。お急ぎのうえ、お問い合わせフォームからご連絡ください。</dd>
			<dt>商品の不具合による返品・交換</dt>
			<dd>不良・破損・ご注文と違う商品が届いたときは、商品到着後7日以内にご連絡ください。送料は当店が負担し、交換または返金で対応します。</dd>
			<dt>お客様のご都合による返品</dt>
			<dd>未開封・未使用で、商品到着後7日以内にご連絡いただいたものに限り承ります。往復の送料はお客様のご負担となります。お客様のご都合による交換は承っておりません。</dd>
			<dt>ドールハウスのパーツ保証</dt>
			<dd>組み立て中に足りないパーツや破損が見つかったときは、<a href="https://moin-moin.shop/dh-parts/">パーツ保証のお申し込み</a>から。そのパーツをお送りします。</dd>
		</dl>
	</section>

	<section class="mm-doc__sec" id="g-stock">
		<h2>在庫について</h2>
		<p>当店は複数の店舗で在庫を共有しています。タイミングによって在庫数にずれが生じ、ご注文いただいた商品が欠品となる場合があります。その際はメールでご連絡のうえ、ご返金します。あらかじめご了承ください。</p>
	</section>

	<section class="mm-doc__sec" id="g-member">
		<h2>会員登録について</h2>
		<p>会員登録をすると、次回からお届け先の入力が省け、ご注文の履歴もご覧いただけます。登録は無料です。登録なしでもご購入いただけます。</p>
	</section>

	<section class="mm-doc__sec" id="g-contact">
		<h2>お問い合わせ</h2>
		<p>お問い合わせは <a href="<?php echo esc_url( $mm_contact ); ?>">お問い合わせフォーム</a> または <a href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">LINE</a> からどうぞ。<br>対応時間：平日 11:00〜18:00（土日祝休み）。3営業日以内にお返事します。時間外のお問い合わせは、翌営業日の受付となります。</p>
	</section>
</div>
<?php
get_footer();
