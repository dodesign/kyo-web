<?php
/**
 * 特定商取引法に基づく表記（/law/）。決まりは ご利用ガイド と同じ。
 * 電話番号はページに出す（2026-12-21 沙織さん「電話番号を出していいよ」。楽天の会社概要と同じ番号）。
 */

get_header();
$mm_contact = home_url( '/contact/' );
$mm_rows    = array(
	'販売業者'           => '株式会社アポポ',
	'運営統括責任者'     => '高森 沙織',
	'所在地'             => '〒606-8231 京都府京都市左京区田中上古川町34-35-203',
	'電話番号'           => '075-285-2784（平日 11:00〜18:00）<br>お問い合わせは、なるべく<a href="' . esc_url( $mm_contact ) . '">お問い合わせフォーム</a>または <a href="' . esc_url( moinmoin_line_url() ) . '" target="_blank" rel="noopener">LINE</a> からお願いいたします。',
	'メールアドレス'     => 'info@moin-moin.shop',
	'お問い合わせ対応時間' => '平日 11:00〜18:00（土日祝休み）',
	'販売価格'           => '各商品ページに、税込価格で表示しています。',
	'商品代金以外に必要な料金' => '送料：全国一律550円（税込）。' . esc_html( moinmoin_free_shipping_text() ) . 'です。離島・一部地域でも追加の送料はかかりません。',
	'お支払い方法'       => 'クレジットカード（VISA・Mastercard・JCB・American Express・Diners）',
	'お支払いの時期'     => 'ご注文の確定時にお手続きいただきます。',
	'商品のお届け時期'   => '国内の倉庫から、最短で当日、通常はご注文から3日以内に出荷します。',
	'ご注文後のキャンセル' => 'ご注文後すぐに出荷の手配が始まるため、出荷の手配が始まったあとのキャンセルはお受けできません。',
	'不良品の返品・交換' => '不良・破損・ご注文と違う商品が届いたときは、商品到着後7日以内にご連絡ください。送料は当店が負担し、交換または返金で対応します。',
	'お客様のご都合による返品' => '未開封・未使用で、商品到着後7日以内にご連絡いただいたものに限り承ります。往復の送料はお客様のご負担となります。お客様のご都合による交換は承っておりません。',
	'適格請求書（インボイス）' => '発行できます。登録番号 T5130001068853',
);
?>
<div id="primary" class="mm-inner mm-doc">
	<nav class="mm-crumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">ホーム</a><span>›</span>特定商取引法に基づく表記</nav>
	<header class="mm-list__head">
		<p class="mm-en">Legal Notice</p>
		<h1>特定商取引法に基づく表記</h1>
	</header>
	<section class="mm-doc__sec">
		<table class="mm-law">
			<?php foreach ( $mm_rows as $mm_k => $mm_v ) : ?>
			<tr><th><?php echo esc_html( $mm_k ); ?></th><td><?php echo wp_kses_post( $mm_v ); ?></td></tr>
			<?php endforeach; ?>
		</table>
		<p class="mm-law__note">くわしくは <a href="<?php echo esc_url( home_url( '/guide/' ) ); ?>">ご利用ガイド</a> をご覧ください。</p>
	</section>
</div>
<?php
get_footer();
