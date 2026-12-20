<?php
/**
 * よくあるご質問（/faq/）。答えは ご利用ガイド と同じ決まりで書いてある。
 */

$mm_faq = array(
	'ご注文・お届け' => array(
		array( 'いつ発送されますか？', '国内の倉庫から、最短で当日、通常はご注文から3日以内に出荷します。出荷のときにメールでお知らせします。配達は土日祝も行われます。' ),
		array( '送料はいくらですか？', '全国一律550円（税込）です。' . moinmoin_free_shipping_text() . 'になります。離島・一部地域でも追加の送料はかかりません。' ),
		array( 'お届けの日時は指定できますか？', 'お届け日時のご指定も可能です。ただ、システムの都合によりお受けできない場合がございます。その場合は、ご注文後の最初のメールでお知らせいたします。' ),
		array( '注文をキャンセルできますか？', 'ご注文後すぐに出荷の手配が始まるため、手配が始まったあとのキャンセルはお受けできません。お急ぎのうえ、お問い合わせフォームからご連絡ください。' ),
		array( '海外へ送れますか？', '申し訳ありませんが、海外への発送は行っておりません。' ),
	),
	'返品・交換' => array(
		array( '返品できますか？', '不良・破損・ご注文と違う商品が届いたときは、到着後7日以内にご連絡ください。送料は当店が負担し、交換または返金で対応します。お客様のご都合による返品は、未開封・未使用で到着後7日以内にご連絡いただいたものに限り承ります（往復の送料はお客様のご負担となります）。' ),
		array( '届いた商品が壊れていました。', 'ご不便をおかけして申し訳ありません。お問い合わせフォームかLINEから、ご注文のお名前と状態（お写真があると助かります）をお知らせください。交換・お取り替えで対応します。' ),
	),
	'ドールハウス' => array(
		array( 'パーツ保証はどうすればいいですか？', '組み立て中に足りないパーツや破損が見つかったときは、「パーツ保証のお申し込み」ページから、説明書のパーツ番号をお知らせください。そのパーツをお送りします。お取り寄せにお時間をいただく場合があります。' ),
		array( '説明書は日本語ですか？', 'キットによって、日本語・英語のどちらかになります。商品名とカテゴリ（日本語説明書つきキット／英語説明書のキット）でご確認いただけます。どのキットにも、当店オリジナルの日本語スタートガイドを同梱しています。' ),
		array( '初心者でも作れますか？', 'はい。写真つきの説明書に沿って、切る・貼る・組み立てるを順に進めます。接着のコツやLEDの点灯テストは、同梱のスタートガイドでご案内しています。はじめての方は、小さめのキットからがおすすめです。' ),
		array( '接着剤や工具は付いていますか？', '商品によって付属品が異なります。各商品ページの説明をご確認ください。接着剤（ボンド）は別途ご用意をお願いします。' ),
	),
	'お支払い・会員・そのほか' => array(
		array( '支払い方法は何がありますか？', 'クレジットカード（VISA・Mastercard・JCB・American Express・Diners）がご利用いただけます。' ),
		array( '領収書や適格請求書（インボイス）は発行できますか？', 'はい。お問い合わせフォームからお知らせください。' ),
		array( '会員登録は必要ですか？', '登録なしでもご購入いただけます。登録すると、次回からお届け先の入力が省け、ご注文の履歴もご覧いただけます。' ),
		array( 'まとめ買い・法人の注文はできますか？', 'ノベルティや卸売りなど、まとまった数のご注文も承っています。お問い合わせフォームからご相談ください。' ),
		array( 'Amazonや楽天のお店と同じ商品ですか？', 'はい、同じ商品です。ポイントを貯めているお店や、使い慣れたお店からもお買い求めいただけます。' ),
	),
);

add_action(
	'wp_head',
	function () use ( $mm_faq ) {
		$list = array();
		foreach ( $mm_faq as $rows ) {
			foreach ( $rows as $r ) {
				$list[] = array( '@type' => 'Question', 'name' => $r[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $r[1] ) );
			}
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $list ), JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
);

get_header();
?>
<div id="primary" class="mm-inner mm-doc">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>よくあるご質問</nav>
	<header class="mm-list__head">
		<p class="mm-en">FAQ</p>
		<h1>よくあるご質問</h1>
	</header>

	<?php foreach ( $mm_faq as $mm_title => $mm_rows ) : ?>
	<section class="mm-doc__sec">
		<h2><?php echo esc_html( $mm_title ); ?></h2>
		<?php foreach ( $mm_rows as $mm_r ) : ?>
		<details class="mm-faq">
			<summary><?php echo esc_html( $mm_r[0] ); ?></summary>
			<p><?php echo esc_html( $mm_r[1] ); ?></p>
		</details>
		<?php endforeach; ?>
	</section>
	<?php endforeach; ?>

	<section class="mm-doc__sec">
		<p>解決しないときは、<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">お問い合わせフォーム</a> または <a href="<?php echo esc_url( moinmoin_line_url() ); ?>" target="_blank" rel="noopener">LINE</a> からどうぞ。ドールハウスの足りないパーツは <a href="https://moin-moin.shop/dh-parts/">パーツ保証のお申し込み</a> へ。くわしい決まりは <a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド</a> にあります。</p>
	</section>
</div>
<?php
get_footer();
