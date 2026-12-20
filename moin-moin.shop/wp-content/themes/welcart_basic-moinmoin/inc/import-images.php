<?php
/**
 * 商品画像のまとめ取り込み（管理画面：ツール → 商品画像の取り込み）。
 *
 * メディアに上げた zip（名前が mmimg で始まるもの）を開いて、中の画像を1枚ずつメディアに登録する。
 * 画像の題名＝ファイル名（拡張子なし）になるので、「商品コード.jpg」はメイン画像、
 * 「商品コード__01.jpg」はサブ画像として Welcart が自動でひも付ける。
 * 同じ題名の画像がすでにあれば飛ばす。全部済んだ zip はメディアから消す。
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function moinmoin_image_zips() {
	return get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'post_mime_type' => 'application/zip',
			'posts_per_page' => 500,
			's'              => 'mmimg',
			'orderby'        => 'title',
			'order'          => 'ASC',
			'fields'         => 'ids',
		)
	);
}

add_action(
	'admin_menu',
	function () {
		add_management_page( '商品画像の取り込み', '商品画像の取り込み', 'manage_options', 'moinmoin-images', 'moinmoin_images_page' );
	}
);

function moinmoin_images_page() {
	$zips = moinmoin_image_zips();
	?>
	<div class="wrap">
		<h1>商品画像の取り込み</h1>
		<p>メディアにある「mmimg…zip」を開いて、中の画像を登録します。zip は <?php echo count( $zips ); ?> 本あります。</p>
		<p><button class="button button-primary" id="mm-start" <?php disabled( ! $zips ); ?>>取り込みを始める</button></p>
		<pre id="mm-log" style="background:#fff;border:1px solid #ccc;padding:12px;max-height:420px;overflow:auto"></pre>
	</div>
	<script>
	(function () {
		var zips = <?php echo wp_json_encode( array_map( 'intval', $zips ) ); ?>;
		var nonce = <?php echo wp_json_encode( wp_create_nonce( 'moinmoin_unzip' ) ); ?>;
		var log = document.getElementById('mm-log');
		var total = { added: 0, skipped: 0, errors: 0 };
		function say(t) { log.textContent += t + "\n"; log.scrollTop = log.scrollHeight; }
		function step(i, offset, tries) {
			if (i >= zips.length) { say('すべて終わりました。登録 ' + total.added + ' ／ 飛ばした ' + total.skipped + ' ／ 失敗 ' + total.errors); window.mmDone = true; return; }
			var body = new URLSearchParams({ action: 'moinmoin_unzip', _wpnonce: nonce, zip_id: zips[i], offset: offset });
			fetch(ajaxurl, { method: 'POST', credentials: 'same-origin', body: body })
				.then(function (r) { return r.json(); })
				.then(function (j) {
					if (!j.success) { say('zip ' + zips[i] + ' で止まりました: ' + (j.data || '')); total.errors++; step(i + 1, 0, 0); return; }
					var d = j.data; total.added += d.added; total.skipped += d.skipped; total.errors += d.errors.length;
					d.errors.forEach(function (e) { say('  失敗: ' + e); });
					say(d.name + '  ' + d.next + ' / ' + d.total);
					if (d.done) { step(i + 1, 0, 0); } else { step(i, d.next, 0); }
				})
				.catch(function (e) {
					if (tries < 3) { say('  つなぎ直します…'); setTimeout(function () { step(i, offset, tries + 1); }, 4000); }
					else { say('zip ' + zips[i] + ' で通信が切れました: ' + e); window.mmDone = true; }
				});
		}
		document.getElementById('mm-start').addEventListener('click', function () { this.disabled = true; window.mmDone = false; step(0, 0, 0); });
	})();
	</script>
	<?php
}

add_action(
	'wp_ajax_moinmoin_unzip',
	function () {
		check_ajax_referer( 'moinmoin_unzip' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( '権限がありません' );
		}
		if ( ! class_exists( 'ZipArchive' ) ) {
			wp_send_json_error( 'このサーバーでは zip を開けません' );
		}
		$zip_id = isset( $_POST['zip_id'] ) ? (int) $_POST['zip_id'] : 0;
		$offset = isset( $_POST['offset'] ) ? max( 0, (int) $_POST['offset'] ) : 0;
		$path   = get_attached_file( $zip_id );
		if ( ! $path || ! file_exists( $path ) || 'application/zip' !== get_post_mime_type( $zip_id ) ) {
			wp_send_json_error( 'zip が見つかりません' );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		@set_time_limit( 120 );

		$zip = new ZipArchive();
		if ( true !== $zip->open( $path ) ) {
			wp_send_json_error( 'zip を開けませんでした' );
		}
		global $wpdb;
		$total   = $zip->numFiles;
		$added   = 0;
		$skipped = 0;
		$errors  = array();
		$start   = microtime( true );
		$i       = $offset;

		for ( ; $i < $total; $i++ ) {
			if ( $i > $offset && ( microtime( true ) - $start ) > 18 ) {
				break;
			}
			$name = basename( $zip->getNameIndex( $i ) );
			if ( ! preg_match( '/^([A-Za-z0-9_\-]+)\.(jpe?g|png)$/i', $name, $m ) ) {
				continue;
			}
			$title = $m[1];
			$exist = $wpdb->get_var( $wpdb->prepare( "SELECT ID FROM $wpdb->posts WHERE post_title = %s AND post_type = 'attachment' LIMIT 1", $title ) );
			if ( $exist ) {
				$skipped++;
				continue;
			}
			$tmp = wp_tempnam( $name );
			$in  = $zip->getStream( $zip->getNameIndex( $i ) );
			if ( ! $in || ! $tmp ) {
				$errors[] = $name;
				continue;
			}
			file_put_contents( $tmp, $in );
			fclose( $in );
			$id = media_handle_sideload(
				array(
					'name'     => $name,
					'tmp_name' => $tmp,
				),
				0,
				null,
				array( 'post_title' => $title )
			);
			if ( is_wp_error( $id ) ) {
				@unlink( $tmp );
				$errors[] = $name . ' ' . $id->get_error_message();
			} else {
				$added++;
			}
		}
		$zip->close();
		$done = ( $i >= $total );
		$zipname = get_the_title( $zip_id );
		if ( $done && ! $errors ) {
			wp_delete_attachment( $zip_id, true );
		}
		wp_send_json_success(
			array(
				'name'    => $zipname,
				'next'    => $i,
				'total'   => $total,
				'done'    => $done,
				'added'   => $added,
				'skipped' => $skipped,
				'errors'  => $errors,
			)
		);
	}
);
