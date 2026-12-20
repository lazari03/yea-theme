/**
 * Scroll reveal: blocks fade and rise into place as they enter the viewport.
 * Content is never hidden without this script, anything already on screen is shown
 * immediately, and nothing moves for visitors who ask for reduced motion.
 */
(function () {
	'use strict';

	if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	var selector = [
		'.section-head',
		'.impact-card',
		'.program-card',
		'.mosaic > figure',
		'.community-copy > *',
		'.logo-wall-card',
		'.cta-band',
		'.cta-banner-premium',
		'.posts-grid > li',
		'.project-directory-card',
		'.team-card',
		'.editorial-feature',
		'.entry-content > .wp-block-image',
		'.entry-content > .wp-block-gallery',
		'.yac-card'
	].join(',');

	var items = Array.prototype.slice.call(document.querySelectorAll(selector));
	if (!items.length) {
		return;
	}

	var viewport = window.innerHeight || document.documentElement.clientHeight;

	items.forEach(function (el) {
		var box = el.getBoundingClientRect();
		if (box.top < viewport * 0.92 && box.bottom > 0) {
			return; // already visible: leave it alone
		}
		var siblings = el.parentElement ? Array.prototype.indexOf.call(el.parentElement.children, el) : 0;
		el.style.setProperty('--reveal-delay', Math.min(siblings, 5) * 70 + 'ms');
		el.classList.add('yea-reveal');
	});

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-in');
				observer.unobserve(entry.target);
			}
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

	items.forEach(function (el) {
		if (el.classList.contains('yea-reveal')) {
			observer.observe(el);
		}
	});
})();
