/**
 * African Food Arena: cart drawer, mobile menu, pickup/delivery choice.
 */
(function () {
	'use strict';

	var KEY = 'afa_order_type';
	var root = document.documentElement;
	var body = document.body;
	var $ = window.jQuery;

	/* ---------- Pickup / delivery preference ---------- */

	function currentType() {
		return root.classList.contains('afa-type-delivery') ? 'delivery' : 'pickup';
	}

	function saveType(type) {
		try { localStorage.setItem(KEY, type); } catch (e) { /* storage blocked */ }
	}

	function setType(type, persist) {
		root.classList.remove('afa-type-pickup', 'afa-type-delivery');
		root.classList.add('afa-type-' + type);

		document.querySelectorAll('[data-afa-mode]').forEach(function (btn) {
			btn.setAttribute('aria-pressed', btn.getAttribute('data-afa-mode') === type ? 'true' : 'false');
		});
		document.querySelectorAll('input[name="afa_order_type"]').forEach(function (radio) {
			radio.checked = radio.value === type;
		});

		var form = document.querySelector('form.checkout');
		if (form) { form.classList.toggle('afa-is-pickup', type === 'pickup'); }

		if (persist) { saveType(type); }
		syncCheckout();
	}

	/**
	 * On checkout, show only the shipping rate that matches the chosen type,
	 * pick it for the customer, and explain when delivery isn't available.
	 */
	function syncCheckout() {
		if (!body.classList.contains('woocommerce-checkout')) { return; }

		var type = currentType();
		var list = document.getElementById('shipping_method');
		var note = document.querySelector('[data-afa-type-note]');
		var hasMatch = false;

		if (list) {
			Array.prototype.forEach.call(list.querySelectorAll('li'), function (li) {
				var input = li.querySelector('input[name^="shipping_method"]');
				var isPickup = !!input && (input.value.indexOf('local_pickup') === 0 || input.value.indexOf('pickup_location') === 0);
				var match = (type === 'pickup') === isPickup;
				li.hidden = !match;
				if (match) { hasMatch = true; }
			});

			var checked = list.querySelector('input[type="radio"]:checked');
			if (hasMatch && checked && checked.closest('li').hidden) {
				var first = list.querySelector('li:not([hidden]) input[type="radio"]');
				if (first) {
					first.checked = true;
					first.dispatchEvent(new Event('change', { bubbles: true }));
				}
			}
		}

		if (note) {
			var message = '';
			if (type === 'delivery' && !hasMatch) {
				var zip = document.getElementById('billing_postcode');
				message = zip && zip.value.trim()
					? 'We don’t deliver to that ZIP code yet. Choose pickup, or try a different address.'
					: 'Enter your address to check delivery and see the fee.';
			}
			note.textContent = message;
			note.hidden = !message;
		}
	}

	document.addEventListener('click', function (event) {
		var modeBtn = event.target.closest('[data-afa-mode]');
		if (modeBtn) { setType(modeBtn.getAttribute('data-afa-mode'), true); }
	});

	document.addEventListener('change', function (event) {
		if (event.target.name === 'afa_order_type') { setType(event.target.value, true); }
	});

	/* ---------- Cart drawer ---------- */

	var drawer = document.getElementById('afa-drawer');
	var lastFocus = null;

	function openDrawer() {
		if (!drawer) { return; }
		lastFocus = document.activeElement;
		drawer.classList.add('is-open');
		drawer.setAttribute('aria-hidden', 'false');
		body.classList.add('afa-lock');
		var closeBtn = drawer.querySelector('.afa-drawer__x');
		if (closeBtn) { closeBtn.focus(); }
	}

	function closeDrawer() {
		if (!drawer || !drawer.classList.contains('is-open')) { return; }
		drawer.classList.remove('is-open');
		drawer.setAttribute('aria-hidden', 'true');
		body.classList.remove('afa-lock');
		if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
	}

	document.addEventListener('click', function (event) {
		var cartBtn = event.target.closest('[data-afa-cart]');
		var onCartPage = body.classList.contains('woocommerce-cart') || body.classList.contains('woocommerce-checkout');
		if (cartBtn && drawer && !onCartPage) {
			event.preventDefault();
			openDrawer();
			return;
		}
		if (event.target.closest('[data-afa-close]')) { closeDrawer(); }
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') { closeDrawer(); }
	});

	// Open the cart after a dish is added.
	if ($) {
		$(document.body).on('added_to_cart', function () {
			if (!body.classList.contains('woocommerce-cart') && !body.classList.contains('woocommerce-checkout')) {
				openDrawer();
			}
		});
		$(document.body).on('updated_checkout', syncCheckout);
	}

	/* ---------- Mobile menu ---------- */

	var navToggle = document.querySelector('[data-afa-navtoggle]');
	var nav = document.getElementById('afa-nav');
	if (navToggle && nav) {
		navToggle.addEventListener('click', function () {
			var open = nav.classList.toggle('is-open');
			navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	/* ---------- Init ---------- */

	setType(currentType(), false);

	// Browsers can restore an earlier radio selection after the page loads.
	// Whatever the customer sees selected is the truth.
	window.addEventListener('pageshow', function () {
		var checked = document.querySelector('input[name="afa_order_type"]:checked');
		if (checked && checked.value !== currentType()) { setType(checked.value, true); }
	});
})();
