(function () {
	'use strict';

	var bar = document.querySelector('.wprp-bar');
	if (!bar) return;
	var fill = bar.querySelector('span');

	var selector = (window.wprpSettings && wprpSettings.target) || 'article';
	var target = document.querySelector(selector) || document.body;
	var ticking = false;

	function update() {
		var rect = target.getBoundingClientRect();
		var total = rect.height - window.innerHeight;
		var done = total > 0 ? Math.min(Math.max(-rect.top / total, 0), 1) : 1;
		var pct = Math.round(done * 100);
		fill.style.transform = 'scaleX(' + done + ')';
		bar.setAttribute('aria-valuenow', pct);
		ticking = false;
	}

	function onScroll() {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(update);
		}
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll);
	update();
})();
