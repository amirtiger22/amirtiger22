/**
 * Stylist theme interactions.
 *
 * @package Stylist
 */

(function () {
	'use strict';

	var WISHLIST_KEY = 'stylist:wishlist';

	function all(selector, root) {
		return Array.prototype.slice.call((root || document).querySelectorAll(selector));
	}

	function one(selector, root) {
		return (root || document).querySelector(selector);
	}

	function toPersian(value) {
		return String(value).replace(/\d/g, function (digit) {
			return '۰۱۲۳۴۵۶۷۸۹'[Number(digit)];
		});
	}

	/* ---------------------------------------------------------------- header */
	var header = document.getElementById('site-header');

	function syncHeader() {
		if (!header) {
			return;
		}

		var scrolled = window.scrollY > 12;
		header.classList.toggle('border-line', scrolled);
		header.classList.toggle('bg-ivory/95', scrolled);
		header.classList.toggle('backdrop-blur-md', scrolled);
		header.classList.toggle('border-transparent', !scrolled);
		header.classList.toggle('bg-ivory', !scrolled);
	}

	window.addEventListener('scroll', syncHeader, { passive: true });
	syncHeader();

	/* --------------------------------------------------------- overlay state */
	function setOverlay(node, open) {
		if (!node) {
			return;
		}

		node.classList.toggle('hidden', !open);
		document.documentElement.classList.toggle('overflow-hidden', open);
	}

	var mobileMenu = one('[data-mobile-menu]');
	var searchOverlay = one('[data-search-overlay]');
	var cartDrawer = one('[data-cart-drawer]');

	function closeAll() {
		setOverlay(mobileMenu, false);
		setOverlay(searchOverlay, false);
		setOverlay(cartDrawer, false);
	}

	all('[data-open-menu]').forEach(function (button) {
		button.addEventListener('click', function () {
			setOverlay(mobileMenu, true);
			button.setAttribute('aria-expanded', 'true');
		});
	});

	all('[data-close-menu]').forEach(function (button) {
		button.addEventListener('click', function () {
			setOverlay(mobileMenu, false);
		});
	});

	all('[data-open-search]').forEach(function (button) {
		button.addEventListener('click', function () {
			setOverlay(searchOverlay, true);
			var input = one('#stylist-search');
			if (input) {
				window.setTimeout(function () {
					input.focus();
				}, 60);
			}
		});
	});

	all('[data-close-search]').forEach(function (button) {
		button.addEventListener('click', function () {
			setOverlay(searchOverlay, false);
		});
	});

	all('[data-open-cart]').forEach(function (button) {
		button.addEventListener('click', function () {
			setOverlay(cartDrawer, true);
		});
	});

	all('[data-close-cart]').forEach(function (button) {
		button.addEventListener('click', function () {
			setOverlay(cartDrawer, false);
		});
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			closeAll();
		}
	});

	// Opening the bag right after an add-to-cart round trip.
	if (/[?&]added=/.test(window.location.search)) {
		setOverlay(cartDrawer, true);
	}

	/* -------------------------------------------------------------- wishlist */
	function readWishlist() {
		try {
			var raw = window.localStorage.getItem(WISHLIST_KEY);
			var parsed = raw ? JSON.parse(raw) : [];
			return Array.isArray(parsed) ? parsed.map(String) : [];
		} catch (error) {
			return [];
		}
	}

	function writeWishlist(ids) {
		try {
			window.localStorage.setItem(WISHLIST_KEY, JSON.stringify(ids));
		} catch (error) {
			/* storage unavailable — the wishlist simply does not persist */
		}
	}

	function syncWishlist() {
		var ids = readWishlist();

		all('[data-wishlist-toggle]').forEach(function (button) {
			var active = ids.indexOf(String(button.getAttribute('data-wishlist-toggle'))) !== -1;
			var icon = one('.heart-icon', button) || one('svg', button);

			button.setAttribute('aria-pressed', active ? 'true' : 'false');
			if (icon) {
				icon.classList.toggle('fill-coral', active);
				icon.classList.toggle('text-coral', active);
			}
		});

		all('[data-wishlist-count]').forEach(function (badge) {
			badge.textContent = toPersian(ids.length);
			badge.classList.toggle('hidden', ids.length === 0);
			badge.classList.toggle('flex', ids.length > 0);
		});

		var page = one('[data-wishlist-page]');
		if (page) {
			var shown = 0;

			all('[data-wishlist-item]', page).forEach(function (item) {
				var visible = ids.indexOf(String(item.getAttribute('data-wishlist-item'))) !== -1;
				item.classList.toggle('hidden', !visible);
				if (visible) {
					shown++;
				}
			});

			var empty = one('[data-wishlist-empty]', page);
			if (empty) {
				empty.classList.toggle('hidden', shown > 0);
			}

			var grid = one('[data-wishlist-grid]', page);
			if (grid) {
				grid.classList.toggle('hidden', shown === 0);
			}
		}
	}

	document.addEventListener('click', function (event) {
		var button = event.target.closest('[data-wishlist-toggle]');

		if (!button) {
			return;
		}

		event.preventDefault();

		var id = String(button.getAttribute('data-wishlist-toggle'));
		var ids = readWishlist();
		var index = ids.indexOf(id);

		if (index === -1) {
			ids.push(id);
		} else {
			ids.splice(index, 1);
		}

		writeWishlist(ids);
		syncWishlist();
	});

	syncWishlist();

	/* --------------------------------------------------------------- gallery */
	all('[data-gallery-thumb]').forEach(function (thumb) {
		thumb.addEventListener('click', function () {
			var main = one('[data-gallery-main]');

			if (!main) {
				return;
			}

			main.setAttribute('src', thumb.getAttribute('data-src'));
			all('[data-gallery-thumb]').forEach(function (other) {
				other.classList.remove('border-ink');
				other.classList.add('border-transparent');
			});
			thumb.classList.remove('border-transparent');
			thumb.classList.add('border-ink');
		});
	});

	/* ------------------------------------------------------- quantity inputs */
	all('[data-qty-step]').forEach(function (button) {
		button.addEventListener('click', function () {
			var input = one(button.getAttribute('data-qty-target') || '#qty');

			if (!input) {
				return;
			}

			var step = Number(button.getAttribute('data-qty-step')) || 1;
			var next = Math.max(1, Math.min(20, (Number(input.value) || 1) + step));

			input.value = next;
			input.dispatchEvent(new Event('change', { bubbles: true }));
		});
	});

	/* ------------------------------------------------------ filter controls */
	all('[data-filter-toggle]').forEach(function (button) {
		button.addEventListener('click', function () {
			var panel = one('[data-filter-panel]');

			if (panel) {
				panel.classList.toggle('hidden');
			}
		});
	});

	all('[data-auto-submit]').forEach(function (field) {
		field.addEventListener('change', function () {
			if (field.form) {
				field.form.submit();
			}
		});
	});

	/* ------------------------------------------------------------ newsletter */
	all('[data-newsletter]').forEach(function (form) {
		form.addEventListener('submit', function (event) {
			event.preventDefault();

			var input = one('input[type="email"]', form);
			var message = one('[data-newsletter-message]');
			var pattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

			if (!input || !message) {
				return;
			}

			if (!pattern.test(input.value.trim())) {
				message.innerHTML = '<p class="text-[11px] text-coral">لطفاً یک ایمیل معتبر وارد کنید.</p>';
				input.setAttribute('aria-invalid', 'true');
				return;
			}

			input.setAttribute('aria-invalid', 'false');
			input.value = '';
			message.innerHTML = '<p class="inline-flex items-center gap-1.5 text-[11px] text-ink/70"><span class="text-gold">✓</span> عضو خبرنامه شدید.</p>';
		});
	});

	/* -------------------------------------------------------- scroll reveals */
	var revealables = all('.reveal');

	if (revealables.length && 'IntersectionObserver' in window) {
		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.12 }
		);

		revealables.forEach(function (node) {
			observer.observe(node);
		});
	} else {
		revealables.forEach(function (node) {
			node.classList.add('is-visible');
		});
	}

	/* ------------------------------------------------------------- parallax */
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (!reduceMotion) {
		var hero = one('[data-hero]');
		var heroImage = one('[data-hero-image]');

		if (hero && heroImage) {
			hero.addEventListener('pointermove', function (event) {
				var rect = hero.getBoundingClientRect();
				var x = (event.clientX - rect.left) / rect.width - 0.5;
				var y = (event.clientY - rect.top) / rect.height - 0.5;
				heroImage.style.transform = 'translate3d(' + x * 14 + 'px,' + y * 10 + 'px,0) scale(1.05)';
			});

			hero.addEventListener('pointerleave', function () {
				heroImage.style.transform = 'translate3d(0,0,0) scale(1)';
			});
		}

		var campaign = one('[data-campaign]');
		var campaignImage = one('[data-campaign-image]');
		var frame = 0;

		if (campaign && campaignImage) {
			var updateCampaign = function () {
				frame = 0;
				var rect = campaign.getBoundingClientRect();
				var offset = (rect.top + rect.height / 2 - window.innerHeight / 2) / window.innerHeight;
				campaignImage.style.transform = 'translate3d(0,' + Math.max(-70, Math.min(70, offset * -60)) + 'px,0) scale(1.12)';
			};

			var onScroll = function () {
				if (!frame) {
					frame = window.requestAnimationFrame(updateCampaign);
				}
			};

			updateCampaign();
			window.addEventListener('scroll', onScroll, { passive: true });
		}
	}
})();
