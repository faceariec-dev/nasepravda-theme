/* Naše pravda – jediný skript šablony. Žádné knihovny. */
(function () {
	'use strict';
	var NP = window.NP || {};

	// Počítadlo zobrazení pro „Nejčtenější“. Odesílá se až po 4 s na stránce,
	// aby se nepočítala okamžitá odchodová kliknutí.
	if (NP.post && NP.rest && !navigator.webdriver) {
		setTimeout(function () {
			var url = NP.rest + NP.post;
			if (navigator.sendBeacon) {
				navigator.sendBeacon(url);
			} else {
				fetch(url, { method: 'POST', keepalive: true }).catch(function () {});
			}
		}, 4000);
	}

	// Tlačítko „Kopírovat odkaz“.
	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.share-copy');
		if (!btn) return;
		var url = btn.getAttribute('data-url');
		var done = function () {
			var old = btn.textContent;
			btn.textContent = 'Zkopírováno';
			setTimeout(function () { btn.textContent = old; }, 2000);
		};
		if (navigator.share && window.matchMedia('(pointer: coarse)').matches) {
			navigator.share({ title: document.title, url: url }).catch(function () {});
			return;
		}
		if (navigator.clipboard) {
			navigator.clipboard.writeText(url).then(done, function () { window.prompt('', url); });
		} else {
			window.prompt('', url);
		}
	});

	// Video: náhled se po kliknutí změní na přehrávač YouTube (verze bez cookies).
	document.addEventListener('click', function (e) {
		var b = e.target.closest('.yt');
		if (!b) return;
		var id = b.getAttribute('data-id');
		if (!/^[A-Za-z0-9_-]{11}$/.test(id)) return;
		var f = document.createElement('iframe');
		f.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0';
		f.title = b.getAttribute('aria-label') || 'YouTube';
		f.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
		f.allowFullscreen = true;
		f.className = 'yt-frame';
		b.replaceWith(f);
	});

	// Po otevření hledání skočit kurzorem do pole.
	document.querySelectorAll('.search-toggle').forEach(function (d) {
		d.addEventListener('toggle', function () {
			if (d.open) {
				var i = d.querySelector('input[type=search]');
				if (i) i.focus();
			}
		});
	});
})();

/* Demoverze: sdílení podle adresy stránky a hledání bez serveru. */
(function () {
	'use strict';
	var url = location.href.split('#')[0];
	var title = document.title;
	var enc = encodeURIComponent;
	var share = {
		facebook: 'https://www.facebook.com/sharer/sharer.php?u=' + enc(url),
		x: 'https://x.com/intent/post?url=' + enc(url) + '&text=' + enc(title),
		whatsapp: 'https://wa.me/?text=' + enc(title + ' ' + url),
		telegram: 'https://t.me/share/url?url=' + enc(url) + '&text=' + enc(title),
		email: 'mailto:?subject=' + enc(title) + '&body=' + enc(url)
	};
	document.querySelectorAll('[data-share]').forEach(function (a) {
		a.href = share[a.getAttribute('data-share')] || '#';
	});
	document.querySelectorAll('.share-copy').forEach(function (b) { b.setAttribute('data-url', url); });

	// Tlačítko Zpět nahoru: ukáže se po odrolování o víc než jednu obrazovku
	var top = document.querySelector('.to-top');
	if (top) {
		top.hidden = false;
		var onScroll = function () { top.classList.toggle('show', window.scrollY > window.innerHeight); };
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
		top.addEventListener('click', function (ev) {
			ev.preventDefault();
			var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
			var m = document.getElementById('obsah'); if (m) { m.setAttribute('tabindex', '-1'); m.focus({ preventScroll: true }); }
		});
	}

	// Hamburger menu
	var panel = document.getElementById('np-menu');
	var mbtn = document.querySelector('.menu-btn');
	if (panel && mbtn) {
		var setMenu = function (open) {
			panel.hidden = !open;
			mbtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			document.body.classList.toggle('menu-open', open);
			if (open) { var f = panel.querySelector('.menu-close'); if (f) f.focus(); } else { mbtn.focus(); }
		};
		mbtn.addEventListener('click', function () { setMenu(true); });
		panel.addEventListener('click', function (ev) { if (ev.target.closest('[data-menu-close]')) setMenu(false); });
		document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape' && !panel.hidden) setMenu(false); });
	}

	var box = document.getElementById('search-results');
	if (!box || !window.NP_INDEX) return;
	var q = (new URLSearchParams(location.search).get('s') || '').trim();
	document.querySelectorAll('input[name=s]').forEach(function (i) { i.value = q; });
	if (!q) return;
	var norm = function (s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };
	var words = norm(q).split(/\s+/).filter(Boolean);
	var hits = window.NP_INDEX.filter(function (p) {
		var hay = norm(p.t + ' ' + p.d + ' ' + p.c);
		return words.every(function (w) { return hay.indexOf(w) !== -1; });
	});
	var esc = function (s) { return s.replace(/[&<>"]/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]; }); };
	document.getElementById('search-title').textContent = 'Výsledky pro „' + q + '“';
	var n = hits.length;
	document.getElementById('search-count').textContent = n === 1 ? 'Nalezen 1 článek' : (n >= 2 && n <= 4 ? 'Nalezeny ' + n + ' články' : 'Nalezeno ' + n + ' článků');
	document.title = 'Hledání: ' + q + ' – Naše pravda';
	box.innerHTML = hits.map(function (p) {
		return '<article class="row-item search-hit"><a class="card-media" href="' + p.u + '" tabindex="-1" aria-hidden="true"><div class="ph square"><img src="' + p.i + '" alt="" loading="lazy" referrerpolicy="no-referrer" onerror="this.onerror=null;this.src=\'' + p.f + '\'"></div></a>' +
			'<div><div class="kick-row">' + (p.ty ? '<span class="type">' + esc(p.ty) + '</span>' : '') + '<a class="kicker" href="' + p.c_u + '">' + esc(p.c) + '</a></div>' +
			'<h3 class="card-title"><a href="' + p.u + '">' + esc(p.t) + '</a></h3><div class="meta">' + esc(p.dt) + '</div></div></article>';
	}).join('');
	document.getElementById('search-empty').hidden = n > 0;
})();
