# -*- coding: utf-8 -*-
"""体験ページ「ここで生まれた、それぞれの一本」用の作品画像を取り込む。

「ここに画像を入れる」フォルダの画像（白い背景にブレスレットが写ったもの。
1本だけでも、3×3 のように並んだ一覧でもよい）を1本ずつに切り分け、
テーマの assets/images/ws-made/ に m28.webp, m29.webp ... と続き番号で保存し、
manifest.json の枚数を書き換える。ページ側のスクリプトはこの枚数を読む。
"""
import datetime
import json
import os
import shutil
import sys

from PIL import Image

HERE = os.path.dirname(os.path.abspath(__file__))
INBOX = os.path.join(HERE, 'ここに画像を入れる')
DONE = os.path.join(HERE, '取り込み済み')
OUT = os.path.normpath(os.path.join(
    HERE, '..', 'kyo-kaon.jp', 'wp-content', 'themes',
    'welcart_basic-beldad', 'assets', 'images', 'ws-made'))
SIZE = 400          # 出力は 400×400 の正方形
WHITE = 238         # これより明るい画素は「白い背景」とみなす
EXTS = ('.png', '.jpg', '.jpeg', '.webp')


def load_on_white(path):
    im = Image.open(path)
    if im.mode in ('RGBA', 'LA', 'P'):
        im = im.convert('RGBA')
        bg = Image.new('RGBA', im.size, (255, 255, 255, 255))
        im = Image.alpha_composite(bg, im)
    return im.convert('RGB')


def bands(counts, min_ink, min_gap, min_len):
    """counts（行または列ごとの「白でない画素」の数）を、白い帯で区切る。"""
    out, start, gap = [], None, 0
    for i, c in enumerate(counts):
        if c > min_ink:
            if start is None:
                start = i
            gap = 0
        elif start is not None:
            gap += 1
            if gap >= min_gap:
                out.append((start, i - gap + 1))
                start, gap = None, 0
    if start is not None:
        out.append((start, len(counts) - gap))
    return [(a, b) for a, b in out if b - a >= min_len]


def split_cells(im):
    """白い背景で区切られたブレスレットを、1本ずつの範囲に分ける。"""
    W, H = im.size
    mask = im.convert('L').point(lambda v: 255 if v < WHITE else 0)
    px = mask.load()
    min_len = int(min(W, H) * 0.12)
    rows = [sum(1 for x in range(0, W, 2) if px[x, y]) for y in range(H)]
    cells = []
    for y0, y1 in bands(rows, 1, max(8, int(H * 0.015)), min_len):
        cols = [sum(1 for y in range(y0, y1, 2) if px[x, y]) for x in range(W)]
        for x0, x1 in bands(cols, 1, max(8, int(W * 0.015)), min_len):
            box = mask.crop((x0, y0, x1, y1)).getbbox()
            if box:
                cells.append((x0 + box[0], y0 + box[1], x0 + box[2], y0 + box[3]))
    return cells, mask


def save_cell(im, box, path):
    cx, cy = (box[0] + box[2]) / 2, (box[1] + box[3]) / 2
    half = max(box[2] - box[0], box[3] - box[1]) / 2 * 1.06
    size = int(round(half * 2))
    canvas = Image.new('RGB', (size, size), (255, 255, 255))
    canvas.paste(im, (int(round(half - cx)), int(round(half - cy))))
    canvas.resize((SIZE, SIZE), Image.LANCZOS).save(path, 'WEBP', quality=82, method=6)


def current_count():
    n = 0
    for f in os.listdir(OUT):
        if f.startswith('m') and f.endswith('.webp') and f[1:-5].isdigit():
            n = max(n, int(f[1:-5]))
    return n


def main():
    if not os.path.isdir(OUT):
        print('保存先のフォルダが見つかりません: ' + OUT)
        return 1
    os.makedirs(INBOX, exist_ok=True)
    os.makedirs(DONE, exist_ok=True)
    files = sorted(f for f in os.listdir(INBOX) if f.lower().endswith(EXTS))
    n = start = current_count()
    if not files:
        print('「ここに画像を入れる」フォルダに画像がありません。（いま %d 本）' % n)
    for f in files:
        src = os.path.join(INBOX, f)
        try:
            im = load_on_white(src)
        except Exception as e:  # 壊れた画像などは飛ばして続ける
            print('× 読めませんでした: %s （%s）' % (f, e))
            continue
        cells, mask = split_cells(im)
        ink = sum(mask.resize((64, 64)).point(lambda v: 1 if v else 0).getdata()) / 4096.0
        if not cells or ink > 0.75:
            print('× 飛ばしました: %s （背景が白くないか、ブレスレットを見分けられません）' % f)
            continue
        for box in cells:
            n += 1
            save_cell(im, box, os.path.join(OUT, 'm%02d.webp' % n))
        stamp = datetime.datetime.now().strftime('%Y%m%d-%H%M%S_')
        shutil.move(src, os.path.join(DONE, stamp + f))
        print('○ %s → %d 本を追加' % (f, len(cells)))
    with open(os.path.join(OUT, 'manifest.json'), 'w', encoding='utf-8') as fp:
        json.dump({'count': n, 'updated': datetime.date.today().isoformat()}, fp)
    print('')
    print('合計 %d 本（今回 +%d 本）。' % (n, n - start))
    if n > start:
        print('10分ほどで自動的にサイトへ送られ、体験ページに出てきます。')
    return 0


if __name__ == '__main__':
    sys.exit(main())
