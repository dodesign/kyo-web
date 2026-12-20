/*
 * ロゴの猫が1匹だけ、ページの中をついてくる。
 * ・いちばん上ではヘッダーのロゴマーク。スクロールするとマークが細身の猫になって、区切りの線や写真の上へ飛び降りる
 * ・その場で座る・歩く・丸まって寝る。寝ているときは遅れてついてくる
 * ・マウスが近づくと猫パンチか「シャー」
 * ・フッターのロゴが見えたら飛びこんで、白いロゴマークに戻る
 */
(function () {
	var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var top = document.querySelector('.mm-logo .mm-mark');
	var foot = document.querySelector('.mm-footer__logo .mm-mark');
	if (still || !top || !foot || !document.body.animate) { return; }

	var K = 'fill="none" stroke="currentColor" stroke-linecap="round" stroke-width=';
	var SVG = {
		sit: '<svg viewBox="0 0 64 83"><path class="c-tail" d="M16 79 C2 80 0 66 8 58" ' + K + '"4.5"/><path d="M14 80 C8 66 14 46 28 36 C32 30 36 26 40 24 L48 28 C48 40 45 50 45 80 Z"/><ellipse cx="22" cy="70" rx="12" ry="11"/><path d="M38 44 L40 80" ' + K + '"4.5"/><path class="c-arm" d="M44 44 L45 80" ' + K + '"4.5"/><ellipse cx="46" cy="18" rx="10" ry="8.5"/><path d="M39 13 L38 1 L46 9 Z"/><path class="c-ear" d="M48 9 L55 1 L55 13 Z"/><path d="M54 17 L59 21 L54 23 Z"/></svg>',
		walk: '<svg viewBox="0 0 118 65"><path class="c-tail" d="M22 30 C8 30 2 18 8 6" ' + K + '"4.5"/><path class="l2" d="M78 40 L78 62" ' + K + '"4.5"/><path class="l4" d="M30 40 L30 62" ' + K + '"4.5"/><path d="M20 30 C34 22 66 22 84 26 L96 14 L102 28 C96 40 90 44 82 46 C64 50 40 50 28 46 C18 44 14 34 20 30 Z"/><ellipse cx="100" cy="20" rx="9.5" ry="8"/><path d="M93 15 L93 3 L100 11 Z"/><path d="M101 11 L108 3 L108 15 Z"/><path d="M108 19 L113 23 L108 25 Z"/><path class="l1" d="M84 40 L84 62" ' + K + '"4.5"/><path class="l3" d="M36 40 L36 62" ' + K + '"4.5"/></svg>',
		sleep: '<svg viewBox="0 0 96 41"><g class="c-breath"><path d="M12 39 C8 21 30 9 54 9 C78 9 92 23 88 39 Z"/></g><ellipse cx="20" cy="29" rx="11" ry="9"/><path d="M11 24 L9 13 L18 20 Z"/><path d="M21 19 L29 13 L29 23 Z"/><path class="c-tip" d="M86 35 C80 43 44 42 30 38" ' + K + '"4.5"/></svg>',
		hiss: '<svg viewBox="0 0 112 71"><path class="c-tail" d="M20 44 C12 34 12 16 20 4" ' + K + '"8"/><path d="M26 44 L24 68" ' + K + '"4.5"/><path d="M34 44 L34 68" ' + K + '"4.5"/><path d="M80 44 L82 68" ' + K + '"4.5"/><path d="M88 42 L92 68" ' + K + '"4.5"/><path d="M18 48 C18 22 38 6 58 6 C76 6 90 18 94 36 L96 48 L84 50 C76 40 44 38 30 50 Z"/><ellipse cx="98" cy="40" rx="9.5" ry="8"/><path d="M90 36 L84 28 L95 32 Z"/><path d="M98 32 L102 24 L105 34 Z"/><path d="M103 42 L109 44.5 L103 47 Z" fill="#FBF1EF"/></svg>'
	};

	var b = document.createElement('span');
	b.className = 'mm-buddy';
	b.setAttribute('aria-hidden', 'true');
	b.innerHTML = '<span class="mm-buddy__flip"><span class="mm-buddy__in"></span></span>';
	document.body.appendChild(b);
	var inn = b.querySelector('.mm-buddy__in');
	foot.classList.add('is-away');

	var S = { mode: 'home', pose: '', x: 0, y: 0, ledge: null, busy: false, cool: 0, timer: null, pending: null, mouse: null };
	var TOPS = '.mm-band,.mm-guide,.mm-othershops,.mm-footer,.mm-desc,.mm-buy__notes,.mm-buy .skubutton,.mm-gallery__main,.mm-pager,.mm-note,.mm-card__img,.mm-hero__img';
	var BOTS = '.mm-front .mm-head';

	function rnd(a, c) { return a + Math.random() * (c - a); }
	function clamp(v, a, c) { return Math.max(a, Math.min(c, v)); }
	function sy() { return window.pageYOffset; }
	function vh() { return window.innerHeight; }
	function tr(p) { return 'translate(' + Math.round(p.x) + 'px,' + Math.round(p.y) + 'px)'; }
	function place(x, y) { S.x = x; S.y = y; b.style.transform = tr(S); }
	function pose(p) {
		if (S.pose !== p) { S.pose = p; inn.innerHTML = SVG[p]; }
		inn.className = 'mm-buddy__in is-' + p;
	}
	function face(d) { b.classList.toggle('is-left', d < 0); }
	function stopIdle() { clearTimeout(S.timer); S.timer = null; }

	function ledgeOf(el, bottom) {
		var r = el.getBoundingClientRect();
		if (r.width < 50 || r.height === 0) { return null; }
		var pad = Math.min(24, r.width * 0.2);
		return { el: el, bottom: bottom, y: (bottom ? r.bottom - 1 : r.top) + sy(), x0: r.left + window.pageXOffset + pad, x1: r.right + window.pageXOffset - pad };
	}
	function ledges() {
		var out = [], i, l, a = document.querySelectorAll(TOPS), c = document.querySelectorAll(BOTS);
		for (i = 0; i < a.length; i++) { l = ledgeOf(a[i], false); if (l) { out.push(l); } }
		for (i = 0; i < c.length; i++) { l = ledgeOf(c[i], true); if (l) { out.push(l); } }
		return out;
	}
	function inView() { return S.y > sy() + 80 && S.y < sy() + vh() - 10; }
	function recentMouse() { return S.mouse && Date.now() - S.mouse.t < 5000 ? S.mouse : null; }

	/* 画面の中から、次に乗る場所を選ぶ */
	function pick() {
		var all = ledges(), y0 = sy() + 130, y1 = sy() + vh() - 30, c = [], i;
		for (i = 0; i < all.length; i++) { if (all[i].y > y0 && all[i].y < y1 && all[i].el !== (S.ledge && S.ledge.el)) { c.push(all[i]); } }
		if (!c.length) { return null; }
		var m = recentMouse(), ref = m ? m.y : sy() + vh() * 0.55;
		c.sort(function (p, q) { return Math.abs(p.y - ref) - Math.abs(q.y - ref); });
		var l = c[Math.floor(Math.pow(Math.random(), 2) * Math.min(3, c.length))];
		var x = m ? clamp(m.x + (Math.random() < 0.5 ? -1 : 1) * rnd(70, 150), l.x0, l.x1) : rnd(l.x0, l.x1);
		return { ledge: l, x: clamp(x, 20, document.documentElement.clientWidth - 20), y: l.y, all: all };
	}

	/* 1回の跳躍。しゃがむ → 弧を描いて飛ぶ（降りるときは頭から）→ 着地で沈む */
	function hop(to, cb) {
		S.busy = true;
		stopIdle();
		face(to.x >= S.x ? 1 : -1);
		pose('walk');
		inn.classList.add('is-crouch');
		setTimeout(function () {
			inn.classList.remove('is-crouch');
			inn.classList.add('is-air');
			var from = { x: S.x, y: S.y }, dx = to.x - from.x, dy = to.y - from.y;
			var dist = Math.sqrt(dx * dx + dy * dy), down = dy > 30;
			var dur = clamp(300 + dist * 0.75, 380, 980);
			var mid = { x: from.x + dx * (down ? 0.38 : 0.62), y: Math.min(from.y, to.y) - (26 + Math.min(70, Math.abs(dx) * 0.18 + Math.abs(dy) * 0.08)) };
			var a = b.animate(
				[
					{ transform: tr(from), easing: 'cubic-bezier(.25,.6,.5,1)' },
					{ transform: tr(mid), offset: down ? 0.36 : 0.6, easing: 'cubic-bezier(.5,0,.85,.55)' },
					{ transform: tr(to) }
				],
				{ duration: dur }
			);
			inn.animate(
				[{ transform: 'rotate(-20deg)' }, { transform: 'rotate(' + (down ? 34 : 6) + 'deg)', offset: 0.72 }, { transform: 'rotate(4deg)' }],
				{ duration: dur }
			);
			place(to.x, to.y);
			a.onfinish = function () {
				inn.classList.remove('is-air');
				inn.classList.add('is-land');
				setTimeout(function () { inn.classList.remove('is-land'); cb(); }, 190);
			};
		}, 200);
	}

	/* 画面の外にいるときは、端まで来てから、途中の段をはさんでピョンピョンと追いつく */
	function follow() {
		var t = pick();
		if (!t) { S.busy = false; return; }
		if (S.y < sy() - 60) { place(clamp(S.x, 30, document.documentElement.clientWidth - 30), sy() - 50); }
		if (S.y > sy() + vh() + 60) { place(clamp(S.x, 30, document.documentElement.clientWidth - 30), sy() + vh() + 60); }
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

	/* その場での過ごし方 */
	function idle() {
		stopIdle();
		S.timer = setTimeout(act, rnd(3500, 8000));
	}
	function act() {
		if (S.busy || S.mode !== 'out') { return; }
		resync();
		var r = Math.random();
		if (S.pose === 'sleep') { pose('sit'); idle(); return; }
		if (r < 0.42 && S.ledge) {
			var l = ledgeOf(S.ledge.el, S.ledge.bottom);
			if (l && l.x1 - l.x0 > 70) {
				var x = rnd(l.x0, l.x1);
				if (Math.abs(x - S.x) < 40) { x = (S.x - l.x0 > l.x1 - S.x) ? l.x0 : l.x1; }
				walkTo(clamp(x, S.x - 260, S.x + 260));
				return;
			}
		}
		if (r < 0.72) {
			pose('sleep');
			S.timer = setTimeout(function () { if (!S.busy) { pose('sit'); idle(); } }, rnd(9000, 18000));
			return;
		}
		if (r > 0.92) { S.busy = true; follow(); return; }
		idle();
	}
	function walkTo(x) {
		S.busy = true;
		face(x >= S.x ? 1 : -1);
		pose('walk');
		var a = b.animate([{ transform: tr(S) }, { transform: tr({ x: x, y: S.y }) }], { duration: Math.abs(x - S.x) / 40 * 1000, easing: 'linear' });
		place(x, S.y);
		a.onfinish = function () { S.busy = false; pose('sit'); idle(); check(); };
	}
	/* 画像の読み込みなどで段の高さが変わったら合わせ直す */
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
			b.style.opacity = 0;
			b.classList.remove('is-white');
			el.classList.remove('is-away');
			S.mode = mode; S.ledge = null; S.busy = false;
			check();
		});
	}
	function leaveMark() {
		var el = S.mode === 'home' ? top : foot, p = markPos(el);
		place(p.x, p.y);
		el.classList.add('is-away');
		b.classList.toggle('is-white', S.mode === 'foot');
		setTimeout(function () { b.classList.remove('is-white'); }, 350);
		b.style.opacity = 1;
		S.mode = 'out'; S.ledge = null; S.busy = true;
		pose('sit');
		setTimeout(follow, 260);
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
		/* 寝ていたら、しばらくしてから起きて追いかける */
		var asleep = S.pose === 'sleep';
		S.pending = setTimeout(function () {
			S.pending = null;
			if (S.busy || want() !== 'out' || inView()) { check(); return; }
			S.busy = true;
			stopIdle();
			if (asleep) { pose('sit'); setTimeout(follow, 500); } else { follow(); }
		}, asleep ? rnd(1600, 3200) : rnd(350, 1000));
	}

	/* マウスが近づいたら、猫パンチか「シャー」 */
	function react(dx) {
		stopIdle();
		face(dx >= 0 ? 1 : -1);
		if (S.pose === 'sleep') { pose('sit'); inn.classList.add('is-startle'); idle(); return; }
		S.busy = true;
		if (Math.random() < 0.3) {
			pose('hiss');
			setTimeout(function () { S.busy = false; pose('sit'); idle(); check(); }, 1100);
		} else {
			pose('sit');
			inn.classList.add('is-punch');
			setTimeout(function () { S.busy = false; pose('sit'); idle(); check(); }, 900);
		}
	}
	document.addEventListener('mousemove', function (e) {
		S.mouse = { x: e.pageX, y: e.pageY, t: Date.now() };
		if (S.mode !== 'out' || S.busy || Date.now() < S.cool) { return; }
		var dx = e.pageX - S.x, dy = e.pageY - (S.y - 18);
		if (dx * dx + dy * dy < 75 * 75) { S.cool = Date.now() + 1700; react(dx); }
	}, { passive: true });

	var raf = null;
	window.addEventListener('scroll', function () {
		if (raf) { return; }
		raf = requestAnimationFrame(function () { raf = null; check(); });
	}, { passive: true });
	window.addEventListener('resize', function () { resync(); check(); });
	setInterval(function () { resync(); check(); }, 900);
	check();
})();
