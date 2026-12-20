<?php
/**
 * パーツ保証 申請フォーム（/parts/）。もとは別の WordPress（/dh-parts/）にあったものを、項目・文言・メールの書式をそのままに移した。
 * 送信の処理は inc/parts.php。
 */

get_header();
?>
<div class="mm-parts">
	<header class="mm-parts__head">
		<p class="mm-parts__en">Parts Guarantee</p>
		<h1>パーツ保証 申請フォーム</h1>
		<p class="mm-parts__lead">パーツが足りない、壊れていた——<br>そんなときは、無料で交換パーツをお送りします。</p>
		<ul class="mm-parts__points">
			<li><b>パーツ代・送料ともに無料です</b></li>
			<li>何度でもご利用いただけます</li>
			<li>ご購入から時間が経っていても大丈夫です。期限はありません</li>
			<li>最短1週間でお届けします（お取り寄せの場合は1ヶ月ほど。その際は必ずご連絡します）</li>
		</ul>
		<p class="mm-parts__note">作り始めてから気づくことがほとんどです。「もう時間が経ってしまったから」と諦めないでください。最後まで作りきっていただくことが、私たちの願いです。</p>
	</header>

	<form id="mm-parts-form" class="mm-parts__form" enctype="multipart/form-data" novalidate>
		<h2>ご注文について</h2>
		<table>
			<tr><th>種別<i>必須</i></th><td>
				<label class="mm-parts__chk"><input type="checkbox" name="type[]" value="パーツ保証"> パーツ保証</label>
				<label class="mm-parts__chk"><input type="checkbox" name="type[]" value="パーツ購入"> パーツ購入</label>
				<label class="mm-parts__chk"><input type="checkbox" name="type[]" value="その他"> その他</label>
				<p class="mm-parts__err" data-for="type"></p>
			</td></tr>
			<tr><th>ご購入店舗<i>必須</i></th><td>
				<?php foreach ( array( 'Amazon', '楽天市場', 'Yahoo!ショッピング', 'Qoo10', '上記以外・贈り物でいただいた' ) as $mm_shop ) : ?>
				<label class="mm-parts__chk"><input type="radio" name="shop" value="<?php echo esc_attr( $mm_shop ); ?>"> <?php echo esc_html( $mm_shop ); ?></label>
				<?php endforeach; ?>
				<p class="mm-parts__err" data-for="shop"></p>
			</td></tr>
			<tr class="mm-other-only"><td colspan="2"><p class="mm-other-notice">Amazon・楽天市場・Yahoo!ショッピング・Qoo10 でご購入の場合は、お手数ですが上でそのお店をお選びください。ご注文番号は購入履歴からすぐにご確認いただけます（下の「ご注文番号の調べ方」をご覧ください）。<br>ご注文番号をいただけると、商品とパーツをこちらで正確に特定でき、行き違いなくお届けできます。</p></td></tr>
			<tr><th>ご注文番号<i>必須</i></th><td>
				<input type="text" name="no" placeholder="123-4567891-2345678 または moin-moin-12345678" autocomplete="off">
				<p class="mm-parts__err" data-for="no"></p>
				<p class="mm-parts__desc">ご注文番号を入力してください。</p>
				<details class="mm-help">
<summary>ご注文番号の調べ方</summary>
<div class="mm-help-body">
<div class="mm-mall"><b>Amazon</b><br /><code>123-4567891-2345678</code><br />ご注文時のメール「Amazon.co.jp ご注文の確認」に記載されています。<br /><a href="https://www.amazon.co.jp/gp/css/order-history" target="_blank" rel="noopener">Amazonの注文履歴を開く</a></div>
<div class="mm-mall"><b>楽天市場</b><br /><code>404477-20260815-0123456789</code><br />ご注文時のメール「【楽天市場】注文内容ご確認（自動配信メール）」に記載されています。<br /><a href="https://order.my.rakuten.co.jp/" target="_blank" rel="noopener">楽天の購入履歴を開く</a></div>
<div class="mm-mall"><b>Yahoo!ショッピング</b><br /><code>moin-moin-12345678</code><br />ご注文時のメール「【Yahoo!ショッピング】ご注文の確認」に記載されています。<br /><a href="https://odhistory.shopping.yahoo.co.jp/order-history/list" target="_blank" rel="noopener">Yahoo!の注文履歴を開く</a></div>
<div class="mm-mall"><b>Qoo10</b><br />ご注文時の「注文確認メール」に記載されています。<br /><a href="https://www.qoo10.jp/gmkt.inc/MyQoo10/" target="_blank" rel="noopener">My Qoo10の購入履歴を開く</a></div>
<p class="mm-help-note">どうしても見つからない場合は、空欄のままお送りいただいても構いません。お名前とご住所から確認いたします。</p>
</div>
</details>
			</td></tr>
			<tr class="mm-other-only"><th>ご購入時期<i>必須</i></th><td>
				<input type="text" name="buy-when" placeholder="例：2025年3月ごろ">
				<p class="mm-parts__err" data-for="buy-when"></p>
				<p class="mm-parts__desc">おおよそで結構です。商品をお調べする手がかりになります</p>
			</td></tr>
			<tr class="mm-other-only"><th>ご購入の経緯<i class="is-any">任意</i></th><td>
				<input type="text" name="buy-how" placeholder="例：贈り物でいただいた">
				<p class="mm-parts__desc">差し支えのない範囲で結構です</p>
			</td></tr>
		</table>

		<h2>パーツについて</h2>
		<table>
			<tr><th>商品名<i class="is-any">任意</i></th><td>
				<textarea name="product-name" rows="2" placeholder="老舗旅館 雅泉"></textarea>
				<p class="mm-parts__desc">空欄でも大丈夫です。ご注文番号から確認いたします。<br>複数の商品をまとめてご注文いただいた場合は、どの商品かご記入ください。</p>
			</td></tr>
			<tr><th>パーツ番号と数量<i>必須</i></th><td>
				<textarea name="product-parts-name" rows="4" placeholder="B9 2個&#10;C25 1個"></textarea>
				<p class="mm-parts__err" data-for="product-parts-name"></p>
				<p class="mm-parts__desc">説明書のパーツ一覧をご覧のうえ、番号と数量をご記入ください。<br>複数ある場合は、改行して続けてご記入ください。</p>
			</td></tr>
			<tr><th>お写真<i class="is-any">任意</i></th><td>
				<input type="file" name="img1" accept="image/*">
				<input type="file" name="img2" accept="image/*">
				<p class="mm-parts__err" data-for="img"></p>
				<p class="mm-parts__desc">番号に自信がないときは、パーツのお写真があると確実です。<br>破損・汚れの場合も、状態がわかるお写真をいただけると助かります。<br>スマホで撮ったものをそのままで結構です。</p>
			</td></tr>
		</table>

		<h2>お届け先</h2>
		<table>
			<tr><th>お名前<i>必須</i></th><td>
				<input type="text" name="your-name" placeholder="田中 花子" autocomplete="name">
				<p class="mm-parts__err" data-for="your-name"></p>
				<p class="mm-parts__desc">パーツのお届け先のお名前をご記入ください</p>
			</td></tr>
			<tr><th>メールアドレス<i>必須</i></th><td>
				<input type="email" name="mail" placeholder="hanako@example.com" autocomplete="email">
				<p class="mm-parts__err" data-for="mail"></p>
				<p class="mm-parts__desc">携帯電話のアドレスをお使いの場合、当店からのメールが届かないことがあります。「@moin-moin.shop」からのメールを受信できるようご設定をお願いいたします。</p>
			</td></tr>
			<tr><th>郵便番号<i>必須</i></th><td>
				<input type="text" name="zip" placeholder="123-4567" inputmode="numeric" autocomplete="postal-code" class="is-short">
				<p class="mm-parts__err" data-for="zip"></p>
				<p class="mm-parts__desc">郵便番号をご入力いただくと、住所が自動で入力されます</p>
			</td></tr>
			<tr><th>ご住所<i>必須</i></th><td>
				<textarea name="address" rows="2"></textarea>
				<p class="mm-parts__err" data-for="address"></p>
				<p class="mm-parts__desc">郵便番号から自動で入ります。都道府県・市区町村までをご確認ください。<br>ご注文番号をいただいておりますが、モールの仕様上、当店ではお届け先を確認できないためご入力をお願いしております。</p>
			</td></tr>
			<tr><th>番地・建物名<i>必須</i></th><td>
				<input type="text" name="address2" placeholder="例：1-2-3 モインハイツ 101号室">
				<p class="mm-parts__err" data-for="address2"></p>
				<p class="mm-parts__desc">番地と、マンション名・部屋番号までご入力ください。<br><b>ここが抜けているとお届けできません。もっとも多い不備です。</b></p>
			</td></tr>
		</table>
		<input type="hidden" name="sku" value="">
		<input type="text" name="website" tabindex="-1" autocomplete="off" class="mm-ask__hp" aria-hidden="true">
		<input type="hidden" name="nonce" value="<?php echo esc_attr( wp_create_nonce( 'mm_parts' ) ); ?>">
		<p class="mm-parts__send"><button type="submit">この内容で申請する</button></p>
		<p class="mm-parts__msg" role="alert"></p>
	</form>

	<div id="mm-parts-done" class="mm-parts__done" hidden>
		<h2>パーツ保証のご申請を受付致しました</h2>
		<p>ご申請の内容を確認し、2営業日以内に担当より発送予定日をご連絡いたします。<br>（土日祝を除く／営業時間 平日11:00〜18:00）</p>
		<p>パーツ代・送料はいただきません。<br>作り進めるうちに他にも足りないものが見つかったときは、そのときまとめてお知らせください。一度でお届けできます。</p>
		<p>お届けまでは最短1週間ほどです。<br>お取り寄せが必要な場合は1ヶ月ほどお時間をいただくことがございますが、その際はいつ頃になるかを必ず事前にご連絡いたします。</p>
		<p>パーツが届くまで、手を止めていただく必要はありません。<br>家具や小物を先に仕上げる、壁紙や床を貼っておく、塗装を済ませておく——ドールハウスは組み立ての順番を入れ替えられるところがたくさんあります。<br>先に進めておくと、パーツが届いたその日に続きから組み立てられます。</p>
		<p class="mm-parts__desc">確認メールが届かない場合は、迷惑メールフォルダをご確認ください。<br>ご不明な点は、お送りした確認メールにそのままご返信ください。</p>
	</div>

	<section class="mm-parts__faq">
		<h2>よくあるご質問</h2>
		<details>
				<summary>どのくらいで届きますか</summary>
				<p>通常、3〜4営業日ほどで発送し、そこから3〜4日ほどでお届けいたします（土日祝を除く）。<br>パーツの在庫がない場合はお取り寄せとなり、1ヶ月ほどお時間をいただくことがございます。その際は必ず、いつ頃になるかを事前にご連絡いたします。</p>
			</details><details>
				<summary>2回目以降も無料ですか</summary>
				<p>はい。同じ商品で再度不足が見つかった場合も、無料でお送りします。何度でもご遠慮なくお申し付けください。<br>できるだけ一度にまとめてお知らせいただけると助かります。</p>
			</details><details>
				<summary>追跡番号はつきますか</summary>
				<p>通常、定形外郵便でお送りするため、追跡番号はございません。ポストへのお届けとなります。</p>
			</details><details>
				<summary>どのお写真を送ればよいですか</summary>
				<p>お写真は任意です。<br>パーツ番号に自信がないときや、破損・汚れがある場合は、状態がわかるお写真をいただけると確実です。<br>スマホで撮ったものをそのままお送りいただいて結構です。</p>
			</details><details>
				<summary>ボンドと電池は送ってもらえますか</summary>
				<p>申し訳ございません。ボンドと電池はもともとキットに同梱しておりません（その分、商品価格をお安くしております）。そのためパーツ保証の対象外となります。<br>ボンドは当店でも販売しております。<a href="https://www.amazon.co.jp/dp/B082L5NXV7" target="_blank" rel="noopener">Amazonで見る</a> ／ <a href="https://item.rakuten.co.jp/moin-moin/c/0000000167/" target="_blank" rel="noopener">楽天市場で見る</a></p>
			</details><details>
				<summary>アクリルケースが見当たりません</summary>
				<p>アクリルケースは組み立て式です。板の状態で5枚ほど、傷を防ぐための茶色い保存紙に包まれて箱の中に入っております。まずは箱の中をご確認ください。<br>白く曇って見える場合は、両面に保護シートが貼られています。剥がすと透明になります。<br>なお、商品によってはアクリルケースが付属しないものもございます。同封の案内書、または商品ページをご確認ください。</p>
			</details><details>
				<summary>オルゴールが見当たりません</summary>
				<p>商品によっては、オルゴールが付属しないものがございます。同封の案内書、または商品ページをご確認ください。</p>
			</details><details>
				<summary>パーツを追加で購入したいのですが</summary>
				<p>承っております。「この家具をもう1点置きたい」「ランプを増やしたい」「作り直したい」など、上のフォームの種別で「パーツ購入」をお選びのうえ、お気軽にお申し付けください。<br>お問い合わせ → お見積り → お支払い → 発送 の流れです。お支払いはAmazon・楽天市場・Yahoo!ショッピングを通じてお願いしております。<br>お見積りの目安：パーツ代金（大部分は50〜100円程度です。アクリルケースやオルゴール、大きな木材パーツ、既製品パーツは100円を超過します）＋送料（84円〜サイズにより異なります）＋システム利用料（左記の合計の30%程度）の総額をご提示致します。</p>
			</details>
	</section>

	<section class="mm-parts__story">
		<p class="mm-parts__thanks">ご協力ありがとうございます</p>
		<details class="mm-parts__omoi"><summary>パーツ保証の成り立ちについて、詳しく見る</summary><p>パーツ保証は、作り手目線からはじめたサービスです。<br>
				<br>
				ドールハウスのキットは、「作る過程を楽しんでいただくこと」がいちばん大切だと思っています。<br>
				ご自身で手間ひまをかけて組み立てるからこそ、世界で1点の、愛着のある作品になります。<br>
				<br>
				もしパーツが足りなくて、作りかけのまま返品になってしまったら。<br>
				そこまで積み上げた時間も、これから完成するはずだった景色も、なくなってしまいます。<br>
				それが、いちばん悲しいことだと思っています。<br>
				<br>
				だから「足りなかったらお送りする」をはじめました。<br>
				回数の制限もなくしました。何度でも、無料でお送りします。<br>
				商品の価格も、保証をはじめる前と変えていません。<br>
				<br>
				<span class="mm-omoi-hr"></span>
				<br>
				ひとつだけ、お伝えしたいことがあります。<br>
				<br>
				このキットのパーツは、本当に小さいものが多いです。<br>
				私たちも検品のたびに、目を凝らしています。<br>
				<br>
				そして、「ない」と思っていたパーツが、あとから出てくることがよくあります。<br>
				<br>
				<span class="mm-omoi-list">
				・袋の底や角に、ぺたんと貼りついている<br>
				・緩衝材や紙のあいだに、まぎれこんでいる<br>
				・透明や白のパーツが、台紙と同化して見えない<br>
				・別の袋に、いっしょに入っている
				</span><br>
				<br>
				もし「ないかも」と思われたら、もう一度だけ、袋の隅をのぞいてみてください。<br>
				それでも見つからなければ、どうぞ遠慮なくお申し付けください。すぐにお送りします。<br>
				<br>
				そして、あとからひょっこり出てきたときは、よかったら教えてください。<br>
				「見つかりました」の一言だけで、私たちはうれしいです。<br>
				<br>
				<span class="mm-omoi-hr"></span>
				<br>
				私たちは、お客様と一緒に、ひとつの作品を完成させたいと思っています。<br>
				困ったときは、いつでも頼ってください。<br>
				<br>
				「お求めやすい価格で」「品質を高く保って」「安心のアフターサービスを」。<br>
				この3つを軸に、これからもよいものをお届けできるよう努めてまいります。<br>
				<br>
				今後ともmoin moinをよろしくお願い申し上げます。</p></details>
	</section>
</div>
<script>
(function(){
	var form=document.getElementById('mm-parts-form'),done=document.getElementById('mm-parts-done');if(!form)return;
	var msg=form.querySelector('.mm-parts__msg'),btn=form.querySelector('button[type=submit]');
	/* 郵便番号 → 住所 */
	var zip=form.zip,last='';
	function fill(){var v=zip.value.replace(/[０-９]/g,function(c){return String.fromCharCode(c.charCodeAt(0)-65248)}).replace(/[^0-9]/g,'');if(v.length!==7||v===last)return;last=v;
		var prev=window.$yubin,s=document.createElement('script');
		window.$yubin=function(d){window.$yubin=prev;var x=d&&d[v];if(!x)return;var P=['','北海道','青森県','岩手県','宮城県','秋田県','山形県','福島県','茨城県','栃木県','群馬県','埼玉県','千葉県','東京都','神奈川県','新潟県','富山県','石川県','福井県','山梨県','長野県','岐阜県','静岡県','愛知県','三重県','滋賀県','京都府','大阪府','兵庫県','奈良県','和歌山県','鳥取県','島根県','岡山県','広島県','山口県','徳島県','香川県','愛媛県','高知県','福岡県','佐賀県','長崎県','熊本県','大分県','宮崎県','鹿児島県','沖縄県'];
			form.address.value=P[x[0]]+(x[1]||'')+(x[2]||'')+(x[3]||'');form.address2.focus();};
		s.src='https://yubinbango.github.io/yubinbango-data/data/'+v.slice(0,3)+'.js';s.onerror=function(){window.$yubin=prev};document.head.appendChild(s);}
	zip.addEventListener('input',fill);zip.addEventListener('change',fill);
	form.addEventListener('submit',function(e){e.preventDefault();
		var errs=form.querySelectorAll('.mm-parts__err');for(var i=0;i<errs.length;i++)errs[i].textContent='';
		btn.disabled=true;msg.className='mm-parts__msg';msg.textContent='送信しています…（お写真があると少し時間がかかります）';
		var fd=new FormData(form);fd.append('action','mm_parts_send');
		fetch(<?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>,{method:'POST',body:fd,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(j){
			btn.disabled=false;
			if(j&&j.success){form.hidden=true;done.hidden=false;done.scrollIntoView({behavior:'smooth',block:'start'});return;}
			var d=(j&&j.data)||{},first=null;
			for(var k in (d.errors||{})){var p=form.querySelector('.mm-parts__err[data-for="'+k+'"]');if(p){p.textContent=d.errors[k];if(!first)first=p;}}
			msg.className='mm-parts__msg is-ng';msg.textContent=d.message||'入力内容をご確認ください。';
			if(first)first.parentNode.scrollIntoView({behavior:'smooth',block:'center'});
		}).catch(function(){btn.disabled=false;msg.className='mm-parts__msg is-ng';msg.textContent='送信できませんでした。お手数ですが、時間をおいてもう一度お試しください。';});
	});
})();
</script>
<?php
if ( function_exists( 'mm_lookup_inline_script' ) ) {
	mm_lookup_inline_script();
}
get_footer();
