/* 猫のシルエット。区切りの線の上で座る・寝る・歩く。スクロール中にときどき顔を出す。 */
(function () {
	var S = 'fill="none" stroke="currentColor" stroke-width="6" stroke-linecap="round"';
	var SVG = {
		sit: '<svg viewBox="0 0 100 80"><path class="c-tail" d="M70 73 C92 77 99 58 88 50" ' + S + '/><path d="M33 38 C24 50 23 72 33 77 L72 77 C81 70 79 52 68 42 C60 34 46 32 40 34 Z"/><circle cx="38" cy="26" r="13"/><path class="c-ear" d="M27 20 L26 5 L38 14 Z"/><path d="M40 14 L50 5 L50 20 Z"/></svg>',
		paw: '<svg viewBox="0 0 100 80"><path class="c-tail" d="M70 73 C92 77 99 58 88 50" ' + S + '/><path d="M33 38 C24 50 23 72 33 77 L72 77 C81 70 79 52 68 42 C60 34 46 32 40 34 Z"/><circle cx="38" cy="26" r="13"/><path d="M27 20 L26 5 L38 14 Z"/><path d="M40 14 L50 5 L50 20 Z"/><path class="c-arm" d="M34 46 L16 52" ' + S + '/></svg>',
		curl: '<svg viewBox="0 0 110 52"><g class="c-breath"><ellipse cx="60" cy="34" rx="40" ry="17"/></g><circle cx="26" cy="35" r="12"/><path d="M16 29 L15 17 L25 24 Z"/><path d="M27 23 L36 16 L36 28 Z"/><path d="M98 38 C92 51 50 51 34 45" ' + S + '/></svg>',
		back: '<svg viewBox="0 0 122 52"><ellipse cx="64" cy="38" rx="34" ry="12"/><circle cx="24" cy="38" r="11"/><path d="M15 32 L5 27 L13 42 Z"/><path d="M15 43 L7 51 L23 49 Z"/><path class="c-arm" d="M46 30 C44 22 46 16 50 13" ' + S + '/><path d="M57 28 C57 20 59 16 63 14" ' + S + '/><path class="c-arm2" d="M80 29 C82 20 86 16 90 16" ' + S + '/><path d="M88 32 C94 26 98 24 102 24" ' + S + '/><path class="c-tail" d="M96 42 C108 44 114 40 117 32" ' + S + '/></svg>',
		walk: '<svg viewBox="0 0 136 72"><path class="c-tail" d="M26 34 C14 32 10 18 16 6" ' + S + '/><path class="l2" d="M74 44 L74 66" ' + S + '/><path class="l4" d="M30 44 L30 66" ' + S + '/><path d="M22 36 C30 26 70 24 88 30 C96 34 94 48 84 50 L32 50 C22 50 18 44 22 36 Z"/><circle cx="96" cy="24" r="11"/><path d="M88 18 L88 5 L97 13 Z"/><path d="M98 13 L106 5 L106 18 Z"/><path class="l1" d="M84 44 L84 66" ' + S + '/><path class="l3" d="M40 44 L40 66" ' + S + '/><g class="c-ball"><circle cx="124" cy="60" r="8"/><path d="M118 60 C122 56 126 56 130 60" fill="none" stroke="#FBF1EF" stroke-width="1.4"/></g></svg>',
		peek: '<svg viewBox="0 0 64 36"><circle cx="32" cy="32" r="17"/><path d="M18 22 L15 4 L29 16 Z"/><path d="M35 16 L49 4 L46 22 Z"/><ellipse cx="9" cy="33" rx="6" ry="4"/><ellipse cx="55" cy="33" rx="6" ry="4"/><ellipse cx="25" cy="29" rx="2.2" ry="3" fill="#FBF1EF"/><ellipse cx="39" cy="29" rx="2.2" ry="3" fill="#FBF1EF"/></svg>'
	};

	var still = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var io = ('IntersectionObserver' in window) ? new IntersectionObserver(function (es) {
		es.forEach(function (e) {
			var el = e.target;
			if (!e.isIntersecting) { return; }
			if (el.className.indexOf('mm-cat--walk') > -1) {
				if (el.getAttribute('data-busy')) { return; }
				var w = el.parentNode.offsetWidth - el.offsetLeft - el.offsetWidth - (parseInt(el.getAttribute('data-pad'), 10) || 8);
				el.style.setProperty('--mm-go', Math.max(60, w) + 'px');
				el.style.animationDuration = Math.max(8, Math.round(w / 38)) + 's';
				el.classList.remove('is-in');
				void el.offsetWidth;
				el.classList.add('is-in');
				el.setAttribute('data-busy', '1');
			} else {
				el.classList.add('is-in');
			}
		});
	}, { threshold: 0.6 }) : null;

	function put(host, pose, css, flip) {
		if (!host) { return; }
		host.classList.add('mm-cat-host');
		var el = document.createElement('span');
		el.className = 'mm-cat mm-cat--' + pose + (flip ? ' is-flip' : '');
		el.setAttribute('aria-hidden', 'true');
		el.innerHTML = SVG[pose];
		for (var k in css) { el.style[k] = css[k]; }
		host.appendChild(el);
		if (pose === 'walk') {
			el.addEventListener('animationend', function (ev) { if (ev.target === el) { el.removeAttribute('data-busy'); } });
		}
		if (io && !still) { io.observe(el); } else { el.classList.add('is-in', 'is-still'); }
	}
	function q(s) { return document.querySelector(s); }

	/* 商品ページ：「商品について」の線を歩いて、カートのボタンへ飛び乗る */
	function jumpCat() {
		var wrap = q('.mm-item__wrap'), desc = q('.mm-desc'), btn = q('.mm-buy .skubutton');
		if (!desc) { return; }
		if (!wrap || !btn || still || !io || !document.body.animate) { put(desc, 'walk', { left: '0' }); return; }
		wrap.classList.add('mm-cat-host');
		var el = document.createElement('span');
		el.className = 'mm-cat mm-cat--walk mm-cat--jump';
		el.setAttribute('aria-hidden', 'true');
		el.innerHTML = SVG.walk;
		wrap.appendChild(el);
		var done = false;
		var ob = new IntersectionObserver(function (es) {
			if (done || !es[0].isIntersecting) { return; }
			done = true;
			ob.disconnect();
			var wr = wrap.getBoundingClientRect(), dr = desc.getBoundingClientRect(), br = btn.getBoundingClientRect();
			var h = el.offsetHeight, w = el.offsetWidth;
			var y0 = dr.top - wr.top - h + 1;
			var x1 = Math.max(40, Math.min(br.left - wr.left + br.width * 0.25, wr.width - w - 10));
			var x2 = br.left - wr.left + br.width * 0.72 - w / 2;
			var y2 = br.top - wr.top - h + 2;
			function t(x, y, r) { return 'translate(' + x + 'px,' + y + 'px) rotate(' + (r || 0) + 'deg)'; }
			var a1 = el.animate(
				[{ transform: t(-10, y0), opacity: 0 }, { transform: t(x1 * 0.06, y0), opacity: 1, offset: 0.06 }, { transform: t(x1, y0), opacity: 1 }],
				{ duration: Math.max(2500, x1 * 24), easing: 'linear', fill: 'forwards' }
			);
			a1.onfinish = function () {
				el.classList.add('is-crouch');
				setTimeout(function () {
					el.classList.remove('is-crouch');
					el.classList.add('is-air');
					var top = Math.min(y0, y2) - 70;
					var a2 = el.animate(
						[
							{ transform: t(x1, y0, 0), opacity: 1, easing: 'cubic-bezier(.2,.7,.4,1)' },
							{ transform: t((x1 + x2) / 2, top, -24), opacity: 1, offset: 0.55, easing: 'cubic-bezier(.5,0,.8,.5)' },
							{ transform: t(x2, y2, 6), opacity: 1 }
						],
						{ duration: 900, fill: 'forwards' }
					);
					a2.onfinish = function () {
						el.className = 'mm-cat mm-cat--sit mm-cat--jump is-in is-landed';
						el.innerHTML = SVG.sit;
						a1.cancel(); a2.cancel();
						el.style.transform = t(br.left - wr.left + br.width * 0.72 - el.offsetWidth / 2, br.top - wr.top - el.offsetHeight + 3);
						btn.classList.add('mm-bump');
						setTimeout(function () { btn.classList.remove('mm-bump'); }, 500);
					};
				}, 420);
			};
		}, { threshold: 0.2, rootMargin: '0px 0px -25% 0px' });
		ob.observe(desc);
		window.addEventListener('resize', function () { if (el.className.indexOf('is-landed') > -1) { el.style.display = 'none'; } });
	}

	/* トップ */
	put(q('.mm-band'), 'curl', { right: '9%' });
	var heads = document.querySelectorAll('.mm-front .mm-section > .mm-head');
	var poses = [['walk'], ['sit', true], ['back'], ['paw'], ['curl', true], ['sit']];
	for (var i = 0; i < heads.length; i++) {
		var p = poses[i % poses.length];
		put(heads[i], p[0], p[0] === 'walk' ? { left: '42%' } : { right: (150 + (i % 3) * 40) + 'px' }, p[1]);
		if (p[0] === 'walk') { heads[i].lastChild.setAttribute('data-pad', '120'); }
	}
	/* 商品ページ */
	jumpCat();
	put(q('.mm-desc'), 'curl', { right: '5%' });
	put(q('.mm-buy__notes'), 'sit', { right: '6px' }, true);
	put(q('.mm-item > .mm-section > .mm-head'), 'back', { right: '160px' });
	/* 一覧 */
	put(q('.mm-pager'), 'paw', { left: '50%', marginLeft: '120px' });
	/* フッターの上 */
	put(q('.mm-othershops'), 'sit', { left: '8%' });
	put(q('.mm-footer'), 'walk', { left: '0' });
	put(q('.mm-footer'), 'back', { right: '10%' });

	/* ロゴマークが猫になって、スクロールに合わせてピョンピョン降りてくる。フッターに着いたら白いマークに戻る */
	(function () {
		var top = q('.mm-logo .mm-mark'), foot = q('.mm-footer__logo .mm-mark');
		if (!top || !foot || still || !document.body.animate) { return; }
		var b = document.createElement('span');
		b.className = 'mm-buddy';
		b.setAttribute('aria-hidden', 'true');
		b.innerHTML = SVG.sit;
		document.body.appendChild(b);
		foot.classList.add('is-away');
		var state = 'home', pos = null, step = -1, busy = false, queued = false;

		function at(el) { var r = el.getBoundingClientRect(); return { x: r.left + r.width / 2 - b.offsetWidth / 2, y: r.bottom - b.offsetHeight }; }
		function gutter(n) {
			var vw = window.innerWidth, vh = window.innerHeight;
			var max = Math.max(1, document.documentElement.scrollHeight - vh);
			var x = Math.min(vw - b.offsetWidth - 10, vw / 2 + 600) + (n % 2 ? -16 : 0);
			return { x: x, y: vh * (0.2 + 0.56 * Math.min(1, window.pageYOffset / max)) };
		}
		function tr(p, r) { return 'translate(' + p.x + 'px,' + p.y + 'px) rotate(' + (r || 0) + 'deg)'; }
		function hop(to, after, big) {
			busy = true;
			var from = pos || to;
			var lift = (big ? 70 : 26) + Math.abs(to.y - from.y) * 0.15;
			var mid = { x: (from.x + to.x) / 2, y: Math.min(from.y, to.y) - lift };
			if (Math.abs(to.x - from.x) > 3) { b.classList.toggle('is-flip', to.x > from.x); }
			var a = b.animate(
				[
					{ transform: tr(from, 0), easing: 'cubic-bezier(.2,.7,.4,1)' },
					{ transform: tr(mid, to.x > from.x ? 10 : -10), offset: 0.5, easing: 'cubic-bezier(.5,0,.8,.5)' },
					{ transform: tr(to, 0) }
				],
				{ duration: big ? 620 : 360 }
			);
			b.style.transform = tr(to, 0);
			pos = to;
			a.onfinish = function () { busy = false; if (after) { after(); } if (queued) { queued = false; tick(); } };
		}
		function want() {
			if (window.pageYOffset < 90) { return 'home'; }
			var r = foot.getBoundingClientRect();
			return (r.top < window.innerHeight - 50) ? 'foot' : 'out';
		}
		function tick() {
			if (busy) { queued = true; return; }
			var w = want();
			if (w === 'out') {
				var n = Math.floor(window.pageYOffset / 320);
				if (state !== 'out') {
					var src = state === 'home' ? top : foot;
					pos = at(src);
					src.classList.add('is-away');
					b.classList.toggle('is-white', state === 'foot');
					b.style.transform = tr(pos, 0);
					b.style.opacity = 1;
					state = 'out'; step = n;
					hop(gutter(n), function () { b.classList.remove('is-white'); }, true);
				} else if (n !== step) {
					step = n;
					hop(gutter(n));
				}
			} else if (state === 'out') {
				var dst = w === 'home' ? top : foot;
				state = w;
				if (w === 'foot') { b.classList.add('is-white'); }
				hop(at(dst), function () {
					if (want() !== state) { state = 'out'; step = -1; b.classList.remove('is-white'); tick(); return; }
					b.style.opacity = 0;
					b.classList.remove('is-white');
					dst.classList.remove('is-away');
				}, true);
			} else if (w !== state) {
				/* 上から下へ一気に飛んだとき */
				(state === 'home' ? top : foot).classList.add('is-away');
				(w === 'home' ? top : foot).classList.remove('is-away');
				state = w;
			}
		}
		var raf = null;
		function onScroll() { if (raf) { return; } raf = requestAnimationFrame(function () { raf = null; tick(); }); }
		window.addEventListener('scroll', onScroll, { passive: true });
		window.addEventListener('resize', function () { if (state === 'out' && !busy) { pos = gutter(step); b.style.transform = tr(pos, 0); } });
		tick();
	})();

	/* スクロール中にときどき顔を出す */
	if (!still) {
		var pk = document.createElement('span');
		pk.className = 'mm-peek';
		pk.setAttribute('aria-hidden', 'true');
		pk.innerHTML = SVG.peek;
		document.body.appendChild(pk);
		var last = window.pageYOffset, moved = 0, timer = null;
		window.addEventListener('scroll', function () {
			var y = window.pageYOffset;
			moved += Math.abs(y - last);
			last = y;
			if (moved > 1500 && !timer) {
				moved = 0;
				pk.style.left = (8 + Math.random() * 78) + '%';
				pk.classList.add('is-up');
				timer = setTimeout(function () { pk.classList.remove('is-up'); timer = null; }, 2600);
			}
		}, { passive: true });
	}
})();
