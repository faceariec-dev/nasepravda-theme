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
