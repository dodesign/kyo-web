/*
 * 1) 商品ページ：スクロールしてもついてくる「カートに入れる／ほかのお店」の帯
 * 2) ロゴの猫が1匹だけ、ページの中をついてくる
 *    上ではヘッダーのロゴマーク（耳をパタパタ・手を振る）。スクロールすると細身の猫になって、
 *    区切りの線・写真・帯の上へ飛び降りる。座る・忍び足・匂いをかぐ・ちょいちょい・振り向く・
 *    丸まって寝る→足が出る→へそ天。しっぽや耳の動きは数秒ごとにランダムに入れ替わる。
 *    マウスやタップには、すりすり・猫パンチ・シャー・逃げる・へそ天。
 *    追いかける前に画面の下から覗くこともある。フッターのロゴが見えたら白いマークに戻る。
 */
(function () {
	var buy = document.querySelector('.mm-buy');
	if (!buy) { return; }
	var btn = buy.querySelector('.skubutton'), img = document.getElementById('mm-main-img');
	var name = buy.querySelector('.mm-buy__name'), price = buy.querySelector('.mm-buy__price');
	var bar = document.createElement('div');
	bar.className = 'mm-buybar';
	var h = '<div class="mm-buybar__in">';
	if (img) { h += '<img class="mm-buybar__img" src="' + img.getAttribute('src') + '" alt="">'; }
	h += '<div class="mm-buybar__txt"><span class="mm-buybar__name"></span><span class="mm-buybar__price"></span></div>';
	h += '<div class="mm-buybar__act">' + (btn ? '<button type="button" class="mm-buybar__cart">カートに入れる</button>' : '<span class="mm-buybar__sold">売り切れ</span>') + '<span class="mm-buybar__shops"></span></div></div>';
	bar.innerHTML = h;
	bar.querySelector('.mm-buybar__name').textContent = name ? name.textContent : '';
	bar.querySelector('.mm-buybar__price').textContent = price ? price.textContent.replace(/\s+/g, ' ').trim() : '';
	var shops = buy.querySelectorAll('.mm-othershop__links a'), box = bar.querySelector('.mm-buybar__shops');
	for (var i = 0; i < shops.length; i++) {
		var a = document.createElement('a');
		a.href = shops[i].href; a.target = '_blank'; a.rel = 'noopener';
		a.textContent = shops[i].textContent.replace('で買う', '').replace('市場', '');
		box.appendChild(a);
	}
	document.body.appendChild(bar);
	var c = bar.querySelector('.mm-buybar__cart');
	if (c) { c.addEventListener('click', function () { btn.click(); }); }
	function upd() {
		var on = buy.getBoundingClientRect().bottom < 40;
		bar.classList.toggle('is-on', on);
		document.body.classList.toggle('mm-has-buybar', on);
	}
	window.addEventListener('scroll', upd, { passive: true });
	window.addEventListener('resize', upd);
	upd();
})();

(function () {
	var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var top = document.querySelector('.mm-logo .mm-mark');
	var foot = document.querySelector('.mm-footer__logo .mm-mark');
	if (still || !top || !foot || !document.body.animate) { return; }

	var K = 'fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width=';
	var HEAD = '<ellipse cx="48" cy="18" rx="10" ry="8.5"/><path class="c-ear2" d="M41 13 L40 1 L48 9 Z"/><path class="c-ear" d="M50 9 L57 1 L57 13 Z"/><path d="M56 17 L61 21 L56 23 Z"/>';
	var SVG = {
		sit: '<svg viewBox="0 0 70 84"><path class="c-tail" d="M18 79 C6 81 -4 76 -8 64" ' + K + '"4.2"/><path d="M16 81 C9 66 15 46 29 36 C33 30 38 26 42 24 L50 28 C50 40 47 52 47 81 Z"/><ellipse cx="24" cy="70" rx="12" ry="11"/><path d="M39 46 L41 80" ' + K + '"4.5"/><g class="c-arm"><path d="M45 46 L46 63" ' + K + '"4.5"/><g class="c-fore"><path d="M46 63 L47 78" ' + K + '"4.5"/><ellipse cx="48.5" cy="80" rx="4.2" ry="2.6"/></g></g><g class="c-head">' + HEAD + '</g></svg>',
		walk: '<svg viewBox="0 0 150 68"><path class="c-tail" d="M30 33 C16 34 8 44 4 52 C2 58 6 60 10 56" ' + K + '"4"/>'
			+ '<g ' + K + '"4.3"><g class="leg f2"><path d="M97 42 L95 54"/><g class="shin"><path d="M95 54 L97 64 L101 64"/></g></g><g class="leg h2"><path d="M33 40 L40 52"/><g class="shin"><path d="M40 52 L33 58 L35 64 L39 64"/></g></g></g>'
			+ '<path d="M28 31 C38 24 58 26 72 28 C84 25 96 25 104 28 C110 30 112 38 108 44 C98 49 84 48 74 46 C62 49 46 50 36 46 C28 43 24 36 28 31 Z"/>'
			+ '<g class="c-head"><path d="M98 27 L118 20 L122 34 L104 44 Z"/><ellipse cx="124" cy="26" rx="10" ry="8.5"/><path d="M131 23 L138 28 L131 32 Z"/><path d="M116 20 L115 8 L123 17 Z"/><path d="M124 17 L130 8 L131 20 Z"/></g>'
			+ '<g ' + K + '"4.5"><g class="leg f1"><path d="M102 42 L100 54"/><g class="shin"><path d="M100 54 L102 64 L106 64"/></g></g><g class="leg h1"><path d="M38 40 L45 52"/><g class="shin"><path d="M45 52 L38 58 L40 64 L44 64"/></g></g></g></svg>',
		sleep: '<svg viewBox="0 0 96 41"><path class="c-hang" d="M84 33 C92 37 93 51 88 62" ' + K + '"4.2"/><path class="c-out c-out2" d="M66 14 C68 6 72 2 76 1" ' + K + '"4.3"/><path class="c-out c-out1" d="M56 34 C58 42 58 48 56 53" ' + K + '"4.3"/><g class="c-breath"><path d="M12 39 C8 21 30 9 54 9 C78 9 92 23 88 39 Z"/></g><ellipse cx="20" cy="29" rx="11" ry="9"/><path class="c-ear2" d="M11 24 L9 13 L18 20 Z"/><path class="c-ear" d="M21 19 L29 13 L29 23 Z"/></svg>',
		back: '<svg viewBox="0 0 110 46"><path class="c-hang" d="M88 36 C98 38 100 50 96 62" ' + K + '"4.2"/><ellipse cx="58" cy="34" rx="32" ry="10"/><circle cx="22" cy="34" r="10"/><path d="M14 29 L4 25 L12 39 Z"/><path d="M15 40 L7 46 L22 45 Z"/><path class="c-kick" d="M42 27 C40 18 43 13 47 11" ' + K + '"4.3"/><path d="M52 25 C52 17 55 13 59 12" ' + K + '"4.3"/><path class="c-kick2" d="M72 25 C74 17 78 14 82 14" ' + K + '"4.3"/><path d="M80 28 C86 22 90 20 94 20" ' + K + '"4.3"/></svg>',
		hiss: '<svg viewBox="0 0 112 71"><path class="c-tail" d="M20 44 C12 34 12 16 20 4" ' + K + '"8"/><path d="M26 44 L24 68" ' + K + '"4.5"/><path d="M34 44 L34 68" ' + K + '"4.5"/><path d="M80 44 L82 68" ' + K + '"4.5"/><path d="M88 42 L92 68" ' + K + '"4.5"/><path d="M18 48 C18 22 38 6 58 6 C76 6 90 18 94 36 L96 48 L84 50 C76 40 44 38 30 50 Z"/><ellipse cx="98" cy="40" rx="9.5" ry="8"/><path d="M90 36 L84 28 L95 32 Z"/><path d="M98 32 L102 24 L105 34 Z"/><path d="M103 42 L109 44.5 L103 47 Z" fill="#FBF1EF"/></svg>',
		peek: '<svg viewBox="0 0 64 36"><circle cx="32" cy="32" r="17"/><path d="M18 22 L15 4 L29 16 Z"/><path d="M35 16 L49 4 L46 22 Z"/><ellipse cx="9" cy="33" rx="6" ry="4"/><ellipse cx="55" cy="33" rx="6" ry="4"/><ellipse cx="25" cy="29" rx="2.2" ry="3" fill="#FBF1EF"/><ellipse cx="39" cy="29" rx="2.2" ry="3" fill="#FBF1EF"/></svg>'
	};
	/* しっぽ・耳の動きのバリエーション（数秒ごとに入れ替える） */
	var VAR = {
		sit: ['v-pata', 'v-pata v-ears', 'v-thump', 'v-thump', 'v-slow', 'v-slow v-ears', 'v-ears', 'v-tip'],
		sleep: ['v-tail', 'v-tail', 'v-ear', 'v-both', 'v-quiet', 'v-flick'],
		back: ['v-tail', 'v-kick', 'v-both', 'v-quiet']
	};

	var b = document.createElement('span');
	b.className = 'mm-buddy';
	b.setAttribute('aria-hidden', 'true');
	b.innerHTML = '<span class="mm-buddy__flip"><span class="mm-buddy__in"></span></span>';
	document.body.appendChild(b);
	var inn = b.querySelector('.mm-buddy__in');
	var pk = document.createElement('span');
	pk.className = 'mm-peek';
	pk.setAttribute('aria-hidden', 'true');
	pk.innerHTML = SVG.peek;
	document.body.appendChild(pk);
	foot.classList.add('is-away');

	var S = { mode: 'home', pose: '', cls: '', x: 0, y: 0, ledge: null, busy: false, cool: 0, timer: null, naps: [], pending: null, mouse: null };
	var TOPS = '.mm-buybar.is-on,.mm-totop.is-on,.mm-band,.mm-guide,.mm-othershops,.mm-footer,.mm-desc,.mm-buy__notes,.mm-buy .skubutton,.mm-gallery__main,.mm-pager,.mm-note,.mm-card__img,.mm-hero__img';
	var BOTS = '.mm-head';

	function rnd(a, c) { return a + Math.random() * (c - a); }
	function clamp(v, a, c) { return Math.max(a, Math.min(c, v)); }
	function sy() { return window.pageYOffset; }
	function vh() { return window.innerHeight; }
	function vw() { return document.documentElement.clientWidth; }
	function tr(p) { return 'translate(' + Math.round(p.x) + 'px,' + Math.round(p.y) + 'px)'; }
	function place(x, y) { S.x = x; S.y = y; b.style.transform = tr(S); }
	function dress() {
		var v = VAR[S.pose];
		inn.className = 'mm-buddy__in is-' + S.pose + (S.cls ? ' ' + S.cls : '') + (v ? ' ' + v[Math.floor(Math.random() * v.length)] : '');
	}
	function pose(p, cls) {
		if (S.pose !== p) { S.pose = p; inn.innerHTML = SVG[p]; }
		S.cls = cls || '';
		dress();
	}
	function dir() { return b.classList.contains('is-left') ? -1 : 1; }
	function face(d) { b.classList.toggle('is-left', d < 0); }
	function stopIdle() {
		clearTimeout(S.timer); S.timer = null;
		for (var i = 0; i < S.naps.length; i++) { clearTimeout(S.naps[i]); }
		S.naps = [];
	}
	function asleep() { return S.pose === 'sleep' || S.pose === 'back'; }
	function hello(el) { el.classList.remove('is-hello'); void el.offsetWidth; el.classList.add('is-hello'); setTimeout(function () { el.classList.remove('is-hello'); }, 1900); }

	function ledgeOf(el, bottom) {
		var r = el.getBoundingClientRect();
		if (r.width < 50 || r.height === 0) { return null; }
		var pad = Math.min(24, r.width * 0.2);
		return { el: el, bottom: bottom, fixed: /mm-buybar|mm-totop/.test(el.className), y: (bottom ? r.bottom - 1 : r.top) + sy(), x0: r.left + window.pageXOffset + pad, x1: r.right + window.pageXOffset - pad };
	}
	function ledges() {
		var out = [], i, l, a = document.querySelectorAll(TOPS), c = document.querySelectorAll(BOTS);
		for (i = 0; i < a.length; i++) { l = ledgeOf(a[i], false); if (l) { out.push(l); } }
		for (i = 0; i < c.length; i++) { l = ledgeOf(c[i], true); if (l) { out.push(l); } }
		return out;
	}
	function inView() { return S.y > sy() + 80 && S.y < sy() + vh() + 4; }
	function recentMouse() { return S.mouse && Date.now() - S.mouse.t < 5000 ? S.mouse : null; }

	function pick() {
		var all = ledges(), y0 = sy() + 130, y1 = sy() + vh() + 2, c = [], i;
		for (i = 0; i < all.length; i++) { if (all[i].y > y0 && all[i].y < y1 && all[i].el !== (S.ledge && S.ledge.el)) { c.push(all[i]); } }
		if (!c.length) { return null; }
		var m = recentMouse(), ref = m ? m.y : sy() + vh() * 0.55;
		c.sort(function (p, q) { return Math.abs(p.y - ref) - Math.abs(q.y - ref); });
		var l = c[Math.floor(Math.pow(Math.random(), 2) * Math.min(3, c.length))];
		var x = m ? clamp(m.x + (Math.random() < 0.5 ? -1 : 1) * rnd(70, 150), l.x0, l.x1) : rnd(l.x0, l.x1);
		return { ledge: l, x: clamp(x, 24, vw() - 24), y: l.y, all: all };
	}

	/* 1回の跳躍。しゃがむ → 弧を描いて飛ぶ（降りるときは頭から）→ 着地で沈む。mid は飛んでいる途中で呼ぶ */
	function hop(to, cb, mid) {
		S.busy = true;
		stopIdle();
		face(to.x >= S.x ? 1 : -1);
		pose('walk', 'is-crouch');
		setTimeout(function () {
			pose('walk', 'is-air');
			var from = { x: S.x, y: S.y }, dx = to.x - from.x, dy = to.y - from.y;
			var dist = Math.sqrt(dx * dx + dy * dy), down = dy > 30;
			var dur = clamp(300 + dist * 0.75, 380, 980);
			var apex = { x: from.x + dx * (down ? 0.38 : 0.62), y: Math.min(from.y, to.y) - (26 + Math.min(70, Math.abs(dx) * 0.18 + Math.abs(dy) * 0.08)) };
			var a = b.animate(
				[
					{ transform: tr(from), easing: 'cubic-bezier(.25,.6,.5,1)' },
					{ transform: tr(apex), offset: down ? 0.36 : 0.6, easing: 'cubic-bezier(.5,0,.85,.55)' },
					{ transform: tr(to) }
				],
				{ duration: dur }
			);
			inn.animate(
				[{ transform: 'rotate(-20deg)' }, { transform: 'rotate(' + (down ? 34 : 6) + 'deg)', offset: 0.72 }, { transform: 'rotate(4deg)' }],
				{ duration: dur }
			);
			place(to.x, to.y);
			if (mid) { setTimeout(mid, dur * 0.5); }
			a.onfinish = function () {
				pose('walk', 'is-land');
				setTimeout(function () { cb(); }, 190);
			};
		}, 200);
	}

	function follow() {
		var t = pick();
		if (!t) { S.busy = false; pose('sit'); idle(); return; }
		if (S.y < sy() - 60) { place(clamp(S.x, 30, vw() - 30), sy() - 50); }
		if (S.y > sy() + vh() + 60) { place(clamp(S.x, 30, vw() - 30), sy() + vh() + 60); }
		var lo = Math.min(S.y, t.y) + 90, hi = Math.max(S.y, t.y) - 90, mids = [], i;
		for (i = 0; i < t.all.length; i++) {
			var l = t.all[i];
			if (l.y > lo && l.y < hi && l.y > sy() + 60 && l.y < sy() + vh() - 20) { mids.push(l); }
		}
		mids.sort(function (p, q) { return (p.y - q.y) * (t.y > S.y ? 1 : -1); });
		var steps = [];
		if (mids.length) {
			var m = mids[Math.floor(mids.length / 2)];
			steps.push({ x: clamp((S.x + t.x) / 2 + rnd(-60, 60), m.x0, m.x1), y: m.y });
		}
		steps.push({ x: t.x, y: t.y });
		(function next() {
			var s = steps.shift();
			hop(s, function () {
				if (steps.length) { setTimeout(next, 140); return; }
				S.ledge = t.ledge;
				S.busy = false;
				pose('sit');
				idle();
				check();
			});
		})();
	}

	/* 画面の下から覗いてから、追いかける */
	function peekThenFollow() {
		b.style.opacity = 0;
		var x = recentMouse() ? clamp(S.mouse.x + rnd(-120, 120), 40, vw() - 40) : rnd(vw() * 0.15, vw() * 0.85);
		pk.style.left = x + 'px';
		pk.classList.add('is-up');
		setTimeout(function () {
			pk.classList.remove('is-up');
			setTimeout(function () {
				place(x, sy() + vh() + 50);
				b.style.opacity = 1;
				follow();
			}, 380);
		}, 1900);
	}

	/* その場での過ごし方 */
	function idle() {
		stopIdle();
		S.timer = setTimeout(act, rnd(3000, 7000));
	}
	function during(p, cls, ms) {
		S.busy = true;
		stopIdle();
		pose(p, cls);
		setTimeout(function () { S.busy = false; pose('sit'); idle(); check(); }, ms);
	}
	function nap() {
		stopIdle();
		pose('sleep');
		S.naps.push(setTimeout(function () { pose('sleep', 'is-s1'); }, rnd(6000, 9000)));
		S.naps.push(setTimeout(function () { pose('sleep', 'is-s1 is-s2'); }, rnd(13000, 16000)));
		S.naps.push(setTimeout(function () { pose('back'); }, rnd(19000, 23000)));
		S.naps.push(setTimeout(function () { if (!S.busy) { pose('sit'); idle(); } }, rnd(32000, 46000)));
	}
	function belly(ms) {
		stopIdle();
		pose('back', 'is-wiggle');
		S.naps.push(setTimeout(function () { if (!S.busy) { pose('sit'); idle(); } }, ms));
	}
	function act() {
		if (S.busy || S.mode !== 'out') { return; }
		resync();
		var r = Math.random();
		if (r < 0.26 && S.ledge) {
			var l = ledgeOf(S.ledge.el, S.ledge.bottom);
			if (l && l.x1 - l.x0 > 70) {
				var x = rnd(l.x0, l.x1);
				if (Math.abs(x - S.x) < 40) { x = (S.x - l.x0 > l.x1 - S.x) ? l.x0 : l.x1; }
				walkTo(clamp(x, S.x - 240, S.x + 240));
				return;
			}
		}
		if (r < 0.40) { during('walk', 'is-sniff', 2600); return; }
		if (r < 0.52) { during('sit', 'is-poke', 1900); return; }
		if (r < 0.62) { face(-dir()); during('sit', 'is-stare', 2800); return; }
		if (r < 0.66) { during('hiss', '', 1000); return; }
		if (r < 0.86) { nap(); return; }
		if (r < 0.95 || (S.ledge && S.ledge.fixed)) { S.busy = true; follow(); return; }
		idle();
	}
	function walkTo(x) {
		S.busy = true;
		face(x >= S.x ? 1 : -1);
		pose('walk');
		var a = b.animate([{ transform: tr(S) }, { transform: tr({ x: x, y: S.y }) }], { duration: Math.abs(x - S.x) / 26 * 1000, easing: 'linear' });
		place(x, S.y);
		a.onfinish = function () { S.busy = false; pose('sit'); idle(); check(); };
	}
	function resync() {
		if (S.busy || S.mode !== 'out' || !S.ledge) { return; }
		var l = ledgeOf(S.ledge.el, S.ledge.bottom);
		if (l && Math.abs(l.y - S.y) > 1) { place(clamp(S.x, l.x0, l.x1), l.y); }
	}

	/* ロゴマークへ出入りする */
	function markPos(el) { var r = el.getBoundingClientRect(); return { x: r.left + window.pageXOffset + r.width / 2, y: r.bottom + sy() }; }
	function goMark(el, mode) {
		S.busy = true;
		stopIdle();
		clearTimeout(S.pending); S.pending = null;
		(el === top ? foot : top).classList.add('is-away');
		var to = markPos(el);
		if (!inView()) { place(to.x + (Math.random() < 0.5 ? -170 : 170), mode === 'home' ? sy() + vh() * 0.7 : sy() + 40); }
		if (mode === 'foot') { b.classList.add('is-white'); }
		b.style.opacity = 1;
		hop(to, function () {
			b.classList.remove('is-white');
			S.mode = mode; S.ledge = null; S.busy = false;
			hello(el);
			check();
		}, function () {
			/* 飛んでいる途中から、猫が消えながらマークが出てくる */
			b.style.opacity = 0;
			el.classList.remove('is-away');
		});
	}
	function leaveMark() {
		var el = S.mode === 'home' ? top : foot, white = S.mode === 'foot';
		S.mode = 'out'; S.ledge = null; S.busy = true;
		hello(el);
		setTimeout(function () {
			var p = markPos(el);
			place(p.x, p.y);
			b.classList.toggle('is-white', white);
			setTimeout(function () { b.classList.remove('is-white'); }, 420);
			pose('sit');
			el.classList.add('is-away');
			b.style.opacity = 1;
			setTimeout(follow, 160);
		}, 620);
	}

	function want() {
		if (sy() < 60) { return 'home'; }
		return foot.getBoundingClientRect().top < vh() - 40 ? 'foot' : 'out';
	}
	function check() {
		if (S.busy) { return; }
		var w = want();
		if (w !== 'out') { if (S.mode !== w) { goMark(w === 'home' ? top : foot, w); } return; }
		if (S.mode !== 'out') { leaveMark(); return; }
		if (inView() || S.pending) { return; }
		var slow = asleep();
		S.pending = setTimeout(function () {
			S.pending = null;
			if (S.busy || want() !== 'out' || inView()) { check(); return; }
			S.busy = true;
			stopIdle();
			if (slow) { pose('sit'); setTimeout(follow, 500); }
			else if (Math.random() < 0.28) { peekThenFollow(); }
			else { follow(); }
		}, slow ? rnd(1600, 3200) : rnd(350, 1000));
	}

	/* 寝ているときに構われた：耳だけ動かす／しっぽだけ動かす／急に起きる／へそ天になる */
	function drowsy(wake, roll) {
		var r = Math.random();
		if (r < wake) { during('sit', 'is-startle', 1400); return; }
		if (r < wake + roll && S.pose === 'sleep') { belly(7000); return; }
		var base = S.cls.replace(/\s*r-\w+/g, '');
		pose(S.pose, base + (Math.random() < 0.55 ? ' r-ear' : ' r-tail'));
		S.naps.push(setTimeout(function () { if (asleep()) { pose(S.pose, base); } }, 2200));
	}

	/* マウスが近づいたとき */
	function hover(dx) {
		if (asleep()) { drowsy(0.2, 0); return; }
		face(dx >= 0 ? 1 : -1);
		var r = Math.random();
		if (r < 0.45) { during('sit', 'is-punch', 950); }
		else if (r < 0.65) { during('hiss', '', 1000); }
		else { during('sit', 'is-stare', 1500); }
	}
	/* タップ・クリックされたとき */
	function tap(dx) {
		var r = Math.random();
		if (asleep()) { drowsy(0.22, 0.25); return; }
		face(dx >= 0 ? 1 : -1);
		if (r < 0.26) { during('walk', 'is-rub', 2200); }
		else if (r < 0.48) { during('sit', 'is-punch', 950); }
		else if (r < 0.62) { during('hiss', '', 1100); }
		else if (r < 0.82) { S.busy = true; stopIdle(); follow(); }
		else { belly(6000); }
	}
	function near(e, d) { var dx = e.pageX - S.x, dy = e.pageY - (S.y - 20); return dx * dx + dy * dy < d * d ? (dx || 1) : 0; }
	document.addEventListener('mousemove', function (e) {
		S.mouse = { x: e.pageX, y: e.pageY, t: Date.now() };
		if (S.mode !== 'out' || S.busy || Date.now() < S.cool) { return; }
		var dx = near(e, 70);
		if (dx) { S.cool = Date.now() + 2600; hover(dx); }
	}, { passive: true });
	document.addEventListener('pointerdown', function (e) {
		if (S.mode !== 'out' || S.busy) { return; }
		var dx = near(e, 62);
		if (dx) { S.cool = Date.now() + 2600; tap(dx); }
	}, { passive: true });
	top.addEventListener('mouseenter', function () { if (S.mode === 'home') { hello(top); } });

	var raf = null;
	window.addEventListener('scroll', function () {
		if (raf) { return; }
		raf = requestAnimationFrame(function () { raf = null; if (S.ledge && S.ledge.fixed) { resync(); } check(); });
	}, { passive: true });
	window.addEventListener('resize', function () { resync(); check(); });
	setInterval(function () { resync(); check(); }, 900);
	/* しっぽ・耳の動きを数秒ごとに入れ替える */
	setInterval(function () { if (!S.busy && S.mode === 'out' && VAR[S.pose] && Math.random() < 0.7) { dress(); } }, 3800);
	setTimeout(function () { if (S.mode === 'home') { hello(top); } }, 900);
	check();
})();
