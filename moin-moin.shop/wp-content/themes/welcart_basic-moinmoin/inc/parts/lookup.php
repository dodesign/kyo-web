<?php
/**
 * ご注文番号から商品名を引いて、フォームに反映する（Ajax）
 *
 * ・1商品   … 商品名を自動で入れる
 * ・2商品以上 … 商品ページのリンク付きで選ばせる
 * ・わからない … 外箱のお写真をお願いする一文を出す
 *
 * @package moinmoin-child
 */

defined( 'ABSPATH' ) || exit;

/**
 * 長い商品名を、お客様が見分けられる長さに詰める。
 *
 * @param string $name 商品名.
 * @return string
 */
function mm_shorten_item_name( $name ) {
	$name = wp_strip_all_tags( (string) $name );
	// 【】や［］の装飾を落とす.
	$name = preg_replace( '/[【\[［][^】\]］]{0,30}[】\]］]/u', '', $name );
	$name = preg_replace( '/\s+/u', ' ', $name );
	$name = trim( $name );

	// 先頭についた販促文句と記号を、なくなるまで繰り返し落とす.
	$promo = '最短当日出荷|当日出荷|翌日発送|あす楽|送料無料|ポイント\d+倍|P\d+倍|最大\d+%?(OFF|オフ)|期間限定|数量限定|タイムセール|セール|SALE|クーポン|楽天\d*位|ランキング\d*位|レビュー\d+件|新作|人気|話題';
	$mark  = '[◆◇★☆■□●○▲△※｜\|\/／・,、!！\-–—~〜\s]';
	for ( $i = 0; $i < 8; $i++ ) {
		$before = $name;
		$name   = preg_replace( '/\A(?:' . $promo . ')/ui', '', $name );
		$name   = preg_replace( '/\A' . $mark . '+/u', '', $name );
		$name   = trim( $name );
		if ( $name === $before ) {
			break;
		}
	}

	return $name;
}

/**
 * 候補が複数あるとき、全部に共通する頭の部分を削って見分けやすくする。
 *
 * 「moin moin ドールハウス 手作りキット 〜」が全部に付いていると
 * 40文字で切ったときに全部同じに見えてしまうため。
 *
 * @param array $labels 表示名の配列.
 * @return array
 */
function mm_strip_common_prefix( $labels ) {
	$count = count( $labels );
	if ( $count < 2 ) {
		return $labels;
	}

	$words = array();
	foreach ( $labels as $label ) {
		$words[] = preg_split( '/\s+/u', $label, -1, PREG_SPLIT_NO_EMPTY );
	}

	// どの候補にも出てくる語を数える.
	$appears = array();
	foreach ( $words as $w ) {
		foreach ( array_unique( $w ) as $token ) {
			$appears[ $token ] = isset( $appears[ $token ] ) ? $appears[ $token ] + 1 : 1;
		}
	}

	$common = array();
	foreach ( $appears as $token => $n ) {
		if ( $n === $count ) {
			$common[ $token ] = true;
		}
	}

	if ( ! $common ) {
		return $labels;
	}

	$out = array();
	foreach ( $words as $i => $w ) {
		$kept = array();
		foreach ( $w as $token ) {
			if ( ! isset( $common[ $token ] ) ) {
				$kept[] = $token;
			}
		}
		$joined = trim( implode( ' ', $kept ) );
		// 削りすぎて何も分からなくなったら元に戻す.
		$out[] = ( mb_strlen( $joined ) >= 4 ) ? $joined : $labels[ $i ];
	}

	return $out;
}

/**
 * Ajax本体。ログインしていない訪問者も使うので nopriv も登録する。
 */
function mm_ajax_lookup_order() {
	check_ajax_referer( 'mm_lookup', 'nonce' );

	$shop = isset( $_POST['shop'] ) ? sanitize_text_field( wp_unslash( $_POST['shop'] ) ) : '';
	$no   = isset( $_POST['no'] ) ? sanitize_text_field( wp_unslash( $_POST['no'] ) ) : '';
	$no   = mm_normalize_order_no( $no );

	if ( '' === $no ) {
		wp_send_json_success( array( 'status' => 'skip' ) );
	}

	if ( ! mm_spapi_rate_ok() ) {
		wp_send_json_success( array( 'status' => 'skip' ) );
	}

	$items = null;

	if ( 'Amazon' === $shop && function_exists( 'mm_spapi_get_order_items' ) ) {
		$result = mm_spapi_get_order_items( $no );
		if ( false === $result ) {
			wp_send_json_success( array( 'status' => 'notfound' ) );
		}
		if ( is_array( $result ) ) {
			$items = array();
			foreach ( $result as $item ) {
				$items[] = array(
					'label' => mm_shorten_item_name( $item['name'] ),
					'value' => $item['name'],
					'url'   => ! empty( $item['asin'] ) ? 'https://www.amazon.co.jp/dp/' . rawurlencode( $item['asin'] ) : '',
					'sku'   => isset( $item['sku'] ) ? $item['sku'] : '',
				);
			}
		}
	} elseif ( '楽天市場' === $shop && function_exists( 'mm_rakuten_get_order_items' ) ) {
		$result = mm_rakuten_get_order_items( $no );
		if ( false === $result ) {
			wp_send_json_success( array( 'status' => 'notfound' ) );
		}
		if ( is_array( $result ) ) {
			$items = array();
			foreach ( $result as $item ) {
				$items[] = array(
					'label' => mm_shorten_item_name( $item['name'] ),
					'value' => $item['name'],
					'url'   => isset( $item['url'] ) ? $item['url'] : '',
					'sku'   => isset( $item['sku'] ) ? $item['sku'] : '',
				);
			}
		}
	}

	if ( null === $items ) {
		wp_send_json_success( array( 'status' => 'unknown' ) );
	}

	// 同じ商品名が複数行に分かれている場合はまとめる.
	$uniq = array();
	foreach ( $items as $item ) {
		if ( '' === $item['value'] ) {
			continue;
		}
		$uniq[ $item['value'] ] = $item;
	}
	$items = array_values( $uniq );

	if ( ! $items ) {
		wp_send_json_success( array( 'status' => 'unknown' ) );
	}

	$labels = mm_strip_common_prefix( wp_list_pluck( $items, 'label' ) );
	foreach ( $items as $i => $item ) {
		$label = isset( $labels[ $i ] ) ? trim( $labels[ $i ] ) : '';
		if ( '' === $label ) {
			$label = $item['label'];
		}
		$items[ $i ]['label'] = mb_strlen( $label ) > 42 ? mb_substr( $label, 0, 42 ) . '…' : $label;
	}

	wp_send_json_success(
		array(
			'status' => 'found',
			'items'  => $items,
		)
	);
}
add_action( 'wp_ajax_mm_lookup_order', 'mm_ajax_lookup_order' );
add_action( 'wp_ajax_nopriv_mm_lookup_order', 'mm_ajax_lookup_order' );

/**
 * フォームのあるページにだけ、動きをつけるスクリプトを出す。
 */
function mm_lookup_inline_script() {
	if ( is_admin() ) {
		return;
	}

	$config = array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'mm_lookup' ),
		'shops'   => array(),
	);

	foreach ( mm_order_no_rules() as $shop => $rule ) {
		$config['shops'][ $shop ] = array(
			'example' => $rule['example'],
			'api'     => ( 'Amazon' === $shop || '楽天市場' === $shop ),
		);
	}
	?>
<script>
(function () {
	var CFG = <?php echo wp_json_encode( $config ); ?>;

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	ready( function () {
		var noEl = document.querySelector( 'input[name="no"]' );
		if ( ! noEl ) { return; }

		var shopEls = document.querySelectorAll( '[name="shop"]' );
		var nameEl  = document.querySelector( '[name="product-name"]' );

		// 表示用の箱をつくる.
		var box = document.createElement( 'div' );
		box.className = 'mm-lookup';
		noEl.parentNode.insertBefore( box, noEl.nextSibling );

		var hint = document.createElement( 'p' );
		hint.className = 'mm-lookup-hint';
		hint.hidden = true;
		noEl.parentNode.insertBefore( hint, noEl );

		var defaultPlaceholder = noEl.getAttribute( 'placeholder' ) || '';
		var lastQuery = '';

		// ご注文番号の行の説明文（右端のセル）.
		var noRow  = noEl.closest ? noEl.closest( 'tr' ) : null;
		var noDesc = noRow ? noRow.querySelector( 'td:last-child p' ) : null;
		var defaultDesc = noDesc ? noDesc.innerHTML : '';

		function currentShop() {
			for ( var i = 0; i < shopEls.length; i++ ) {
				var el = shopEls[ i ];
				if ( el.type === 'radio' || el.type === 'checkbox' ) {
					if ( el.checked ) { return el.value; }
				} else if ( el.value ) {
					return el.value;
				}
			}
			return '';
		}

		function applyShop() {
			var shop = currentShop();
			var conf = CFG.shops[ shop ];
			if ( conf ) {
				noEl.setAttribute( 'placeholder', '例：' + conf.example );
			} else {
				noEl.setAttribute( 'placeholder', defaultPlaceholder );
			}
			if ( conf && conf.api ) {
				hint.textContent = 'ご注文番号を入力していただくと、' + shop + 'からご注文内容をお調べして、商品名を自動で入力します。';
				hint.hidden = false;
			} else {
				hint.hidden = true;
			}

			// 「上記以外・贈り物でいただいた」のときだけ、追加の項目を出す.
			var isOther = ( '' !== shop && ! conf );
			var extras  = document.querySelectorAll( 'tr.mm-other-only' );
			for ( var e = 0; e < extras.length; e++ ) {
				if ( isOther ) {
					extras[ e ].classList.add( 'is-shown' );
				} else {
					extras[ e ].classList.remove( 'is-shown' );
				}
			}
			if ( noDesc ) {
				noDesc.innerHTML = isOther
					? 'おわかりになる場合はご記入ください。どうしても分からないときは「不明」とご記入ください。'
					: defaultDesc;
			}
			if ( isOther ) {
				noEl.setAttribute( 'placeholder', 'おわかりになる場合はご記入ください' );
			}
			box.innerHTML = '';
			lastQuery = '';
			setSku( '' );
			lookup();
		}

		function esc( s ) {
			return String( s ).replace( /[&<>"']/g, function ( c ) {
				return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
			} );
		}

		var skuEl = document.querySelector( 'input[name="sku"]' );

		function setName( value ) {
			if ( ! nameEl ) { return; }
			nameEl.value = value;
		}

		function setSku( value ) {
			if ( ! skuEl ) { return; }
			skuEl.value = value;
		}

		function renderFound( items ) {
			if ( items.length === 1 ) {
				setName( items[0].value );
				setSku( items[0].sku || '' );
				box.innerHTML = '<p class="mm-lookup-ok">「' + esc( items[0].label ) + '」のご注文ですね。商品名は入力済みです。</p>';
				return;
			}

			var html = '<p class="mm-lookup-ask">このご注文には ' + items.length + '点 の商品が含まれています。<br>パーツが足りない商品をお選びください。</p><ul class="mm-lookup-list">';
			for ( var i = 0; i < items.length; i++ ) {
				var link = items[i].url
					? ' <a href="' + esc( items[i].url ) + '" target="_blank" rel="noopener">商品ページを見る</a>'
					: '';
				html += '<li><label><input type="radio" name="mm_pick" value="' + i + '"> ' + esc( items[i].label ) + '</label>' + link + '</li>';
			}
			html += '<li><label><input type="radio" name="mm_pick" value="unsure"> どちらか分かりません</label></li>';
			html += '</ul><p class="mm-lookup-note" hidden>だいじょうぶです。お写真の欄に<b>外箱</b>か<b>説明書の表紙</b>のお写真を1枚そえてください。こちらで商品を特定いたします。</p>';
			box.innerHTML = html;

			var note = box.querySelector( '.mm-lookup-note' );
			var radios = box.querySelectorAll( 'input[name="mm_pick"]' );
			for ( var j = 0; j < radios.length; j++ ) {
				radios[ j ].addEventListener( 'change', function () {
					if ( this.value === 'unsure' ) {
						var all = [];
						for ( var m = 0; m < items.length; m++ ) { all.push( items[ m ].value ); }
						var allSku = [];
						for ( var n = 0; n < items.length; n++ ) { if ( items[ n ].sku ) { allSku.push( items[ n ].sku ); } }
						setName( '【どちらか不明】' + all.join( '  ／  ' ) );
						setSku( allSku.join( ' / ' ) );
						note.hidden = false;
					} else {
						var picked = items[ parseInt( this.value, 10 ) ];
						setName( picked.value );
						setSku( picked.sku || '' );
						note.hidden = true;
					}
				} );
			}
		}

		function lookup() {
			var shop = currentShop();
			var conf = CFG.shops[ shop ];
			if ( ! conf || ! conf.api ) { return; }

			var no = ( noEl.value || '' ).trim();
			if ( no.length < 8 ) { return; }

			var key = shop + '|' + no;
			if ( key === lastQuery ) { return; }
			lastQuery = key;

			box.innerHTML = '<p class="mm-lookup-loading">ご注文を確認しています…</p>';

			var body = 'action=mm_lookup_order&nonce=' + encodeURIComponent( CFG.nonce ) +
				'&shop=' + encodeURIComponent( shop ) + '&no=' + encodeURIComponent( no );

			fetch( CFG.ajaxurl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body,
				credentials: 'same-origin'
			} )
			.then( function ( r ) { return r.json(); } )
			.then( function ( res ) {
				if ( ! res || ! res.success ) { box.innerHTML = ''; return; }
				var d = res.data;
				if ( d.status === 'found' ) {
					renderFound( d.items );
				} else if ( d.status === 'notfound' ) {
					box.innerHTML = '<p class="mm-lookup-ng">このご注文番号が見つかりませんでした。お手数ですが、もう一度ご確認ください。<br>お探しになっても見つからない場合は、ご購入店舗で「その他・覚えていない」をお選びください。</p>';
				} else {
					box.innerHTML = '';
				}
			} )
			.catch( function () { box.innerHTML = ''; } );
		}

		for ( var k = 0; k < shopEls.length; k++ ) {
			shopEls[ k ].addEventListener( 'change', applyShop );
		}
		noEl.addEventListener( 'blur', lookup );
		noEl.addEventListener( 'change', lookup );

		applyShop();
	} );
})();
</script>
	<?php
}
add_action( 'wp_footer', 'mm_lookup_inline_script', 20 );
