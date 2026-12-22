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
	function syncPhoneLabel() {
		var row = document.getElementById('billing_phone_field');
		var label = row && row.querySelector('label');
		var input = row && row.querySelector('input');
		if (!label || !input) { return; }

		var rule = (window.afaCheckout && window.afaCheckout.phone) || 'delivery';
		var required = rule === 'always' || (rule === 'delivery' && currentType() === 'delivery');

		label.querySelectorAll('.optional, .required').forEach(function (n) { n.remove(); });
		var mark = document.createElement('span');
		if (required) {
			mark.className = 'required';
			mark.setAttribute('aria-hidden', 'true');
			mark.textContent = '*';
		} else {
			mark.className = 'optional';
			mark.textContent = '(optional)';
		}
		label.appendChild(document.createTextNode(' '));
		label.appendChild(mark);

		row.classList.toggle('validate-required', required);
		input.setAttribute('aria-required', required ? 'true' : 'false');
		if (!required) {
			['woocommerce-invalid', 'woocommerce-invalid-required-field'].forEach(function (c) { row.classList.remove(c); });
		}
	}

	function syncCheckout() {
		if (!body.classList.contains('woocommerce-checkout')) { return; }
		syncPhoneLabel();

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
		var closer = event.target.closest('[data-afa-close]');
		if (closer) {
			// A link to the page you're already on should just close the drawer.
			if (closer.tagName === 'A' && closer.pathname === window.location.pathname) { event.preventDefault(); }
			closeDrawer();
		}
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

	/* ---------- Quantity: plus and minus buttons ---------- */

	function stepQuantity(input, dir) {
		var min = parseFloat(input.min);
		var max = parseFloat(input.max);
		var inc = parseFloat(input.step) || 1;
		var val = parseFloat(input.value);
		if (isNaN(val)) { val = isNaN(min) ? 0 : min; }
		var next = val + dir * inc;
		if (!isNaN(max) && next > max) { next = max; }
		if (!isNaN(min) && next < min) { next = min; }
		if (next === val) { return; }
		input.value = next;
		input.dispatchEvent(new Event('input', { bubbles: true }));
		input.dispatchEvent(new Event('change', { bubbles: true }));
	}

	function qtyButton(kind, label, symbol) {
		var btn = document.createElement('button');
		btn.type = 'button';
		btn.className = 'afa-qty__btn afa-qty__btn--' + kind;
		btn.setAttribute('aria-label', label);
		btn.textContent = symbol;
		return btn;
	}

	function enhanceQuantity(scope) {
		(scope || document).querySelectorAll('.quantity').forEach(function (wrap) {
			var input = wrap.querySelector('input.qty');
			if (!input || input.type !== 'number' || wrap.classList.contains('afa-qty')) { return; }

			var minus = qtyButton('minus', 'Decrease quantity', '\u2212');
			var plus = qtyButton('plus', 'Increase quantity', '+');
			wrap.classList.add('afa-qty');
			wrap.insertBefore(minus, input);
			wrap.appendChild(plus);

			function refresh() {
				var val = parseFloat(input.value) || 0;
				var min = parseFloat(input.min);
				var max = parseFloat(input.max);
				minus.disabled = !isNaN(min) && val <= min;
				plus.disabled = !isNaN(max) && val >= max;
			}

			minus.addEventListener('click', function () { stepQuantity(input, -1); });
			plus.addEventListener('click', function () { stepQuantity(input, 1); });
			input.addEventListener('input', refresh);
			input.addEventListener('change', refresh);
			refresh();
		});
	}

	enhanceQuantity();
	if ($) {
		$(document.body).on('updated_cart_totals updated_wc_div', function () { enhanceQuantity(); });
	}

	/* ---------- Cart page: update automatically when a quantity changes ---------- */

	var cartTimer = null;

	function autoUpdateCart() {
		var form = document.querySelector('.woocommerce-cart-form');
		var btn = form && form.querySelector('button[name="update_cart"]');
		if (!btn) { return; }
		// Wait if WooCommerce is still busy with a previous update.
		if (form.classList.contains('processing')) {
			cartTimer = setTimeout(autoUpdateCart, 400);
			return;
		}
		btn.disabled = false;
		btn.removeAttribute('aria-disabled');
		btn.click();
	}

	['input', 'change'].forEach(function (type) {
		document.addEventListener(type, function (event) {
			var el = event.target;
			if (!el.matches || !el.matches('.woocommerce-cart-form input.qty')) { return; }
			clearTimeout(cartTimer);
			cartTimer = setTimeout(autoUpdateCart, 700);
		});
	});

	/* ---------- Toasts: success messages pop up and fade away ---------- */

	var toastBox = null;

	function showToast(text, action, kind) {
		if (!toastBox) {
			toastBox = document.createElement('div');
			toastBox.className = 'afa-toasts';
			toastBox.setAttribute('role', 'status');
			toastBox.setAttribute('aria-live', 'polite');
			document.body.appendChild(toastBox);
		}

		var toast = document.createElement('div');
		toast.className = 'afa-toast';

		var icon = document.createElement('span');
		icon.className = 'afa-toast__icon';
		icon.setAttribute('aria-hidden', 'true');
		icon.textContent = kind === 'error' ? '!' : '\u2713';
		if (kind === 'error') { toast.classList.add('afa-toast--error'); }

		var msg = document.createElement('p');
		msg.textContent = text;

		toast.appendChild(icon);
		toast.appendChild(msg);

		if (action && action.href) {
			var link = document.createElement('a');
			link.className = 'afa-toast__action';
			link.href = action.href;
			link.textContent = action.label || 'View';
			toast.appendChild(link);
		}

		var close = document.createElement('button');
		close.type = 'button';
		close.className = 'afa-toast__close';
		close.setAttribute('aria-label', 'Dismiss');
		close.textContent = '\u00d7';
		toast.appendChild(close);

		var timer = null;
		function dismiss() {
			clearTimeout(timer);
			toast.classList.add('is-leaving');
			setTimeout(function () { toast.remove(); }, 250);
		}
		function arm(ms) { clearTimeout(timer); timer = setTimeout(dismiss, ms); }

		close.addEventListener('click', dismiss);
		toast.addEventListener('mouseenter', function () { clearTimeout(timer); });
		toast.addEventListener('mouseleave', function () { arm(2000); });
		toast.addEventListener('focusin', function () { clearTimeout(timer); });

		toastBox.appendChild(toast);
		arm(5000);
	}

	function noticeToToast(notice) {
		var copy = notice.cloneNode(true);
		var btn = copy.querySelector('a.button, a.wc-forward');
		var action = null;
		if (btn) {
			action = { href: btn.getAttribute('href'), label: btn.textContent.trim() };
			btn.remove();
		}
		var text = copy.textContent.replace(/\s+/g, ' ').trim();
		notice.remove();
		if (text) { showToast(text, action); }
	}

	function findNotices(root) {
		var found = [];
		if (!root || root.nodeType !== 1) { return found; }
		if (root.matches('.woocommerce-message:not(.woocommerce-info)')) { found.push(root); }
		root.querySelectorAll('.woocommerce-message:not(.woocommerce-info)').forEach(function (n) { found.push(n); });
		return found;
	}

	findNotices(document.body).forEach(noticeToToast);
	new MutationObserver(function (mutations) {
		mutations.forEach(function (m) {
			m.addedNodes.forEach(function (node) { findNotices(node).forEach(noticeToToast); });
		});
	}).observe(document.body, { childList: true, subtree: true });

	/* ---------- Add to cart, then adjust the quantity ---------- */

	var cartCfg = window.afaCart || null;
	var stepTimers = {};

	function boxesFor(id) {
		return document.querySelectorAll('.afa-buy[data-product-id="' + id + '"]');
	}

	function paintBuy(box, qty) {
		var max = parseInt(box.getAttribute('data-max'), 10);
		var out = box.querySelector('.afa-stepper__qty');
		var plus = box.querySelector('[data-afa-step="1"]');
		box.setAttribute('data-qty', qty);
		box.classList.toggle('is-in-cart', qty > 0);
		if (out) { out.textContent = qty; }
		if (plus) { plus.disabled = !isNaN(max) && qty >= max; }
	}

	function applyFragments(fragments) {
		Object.keys(fragments || {}).forEach(function (selector) {
			document.querySelectorAll(selector).forEach(function (el) {
				var tpl = document.createElement('template');
				tpl.innerHTML = String(fragments[selector]).trim();
				if (tpl.content.firstElementChild) { el.replaceWith(tpl.content.firstElementChild); }
			});
		});
	}

	function sendQuantity(productId, quantity) {
		var body = new URLSearchParams();
		body.set('product_id', productId);
		body.set('quantity', quantity);
		body.set('nonce', cartCfg.nonce);
		return fetch(cartCfg.url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: body.toString()
		}).then(function (response) { return response.json(); });
	}

	function commitQuantity(box, qty, firstAdd) {
		var id = box.getAttribute('data-product-id');
		var name = box.getAttribute('data-name') || '';
		var before = parseInt(box.getAttribute('data-synced') || '0', 10);

		box.setAttribute('data-busy', '1');
		box.classList.add('is-busy');

		return sendQuantity(id, qty).then(function (res) {
			if (!res || !res.success) {
				throw new Error((res && res.data && res.data.message) || '');
			}
			var data = res.data;
			boxesFor(id).forEach(function (b) {
				paintBuy(b, data.quantity);
				b.setAttribute('data-synced', data.quantity);
			});
			applyFragments(data.fragments);
			if (data.message) { showToast(data.message, null, 'error'); }
			if (firstAdd && data.quantity > 0) {
				if (box.classList.contains('afa-buy--single')) {
					showToast('\u201c' + name + '\u201d has been added to your cart.', { href: cartCfg.cartUrl, label: 'View cart' });
				} else {
					openDrawer();
				}
			}
		}).catch(function (err) {
			boxesFor(id).forEach(function (b) { paintBuy(b, before); });
			showToast(err && err.message ? err.message : 'We couldn\u2019t update your cart. Please try again.', null, 'error');
		}).then(function () {
			box.removeAttribute('data-busy');
			box.classList.remove('is-busy');
		});
	}

	document.addEventListener('click', function (event) {
		if (!cartCfg) { return; }

		var addBtn = event.target.closest('[data-afa-add]');
		if (addBtn) {
			var addBox = addBtn.closest('.afa-buy');
			if (!addBox || addBox.hasAttribute('data-busy')) { return; }
			paintBuy(addBox, 1);
			commitQuantity(addBox, 1, true);
			return;
		}

		var stepBtn = event.target.closest('[data-afa-step]');
		if (stepBtn) {
			var box = stepBtn.closest('.afa-buy');
			if (!box) { return; }
			var max = parseInt(box.getAttribute('data-max'), 10);
			var next = (parseInt(box.getAttribute('data-qty'), 10) || 0) + parseInt(stepBtn.getAttribute('data-afa-step'), 10);
			if (next < 0) { next = 0; }
			if (!isNaN(max) && next > max) { next = max; }
			paintBuy(box, next);

			// Group quick taps into one update.
			var id = box.getAttribute('data-product-id');
			clearTimeout(stepTimers[id]);
			var run = function () {
				if (box.hasAttribute('data-busy')) { stepTimers[id] = setTimeout(run, 300); return; }
				commitQuantity(box, parseInt(box.getAttribute('data-qty'), 10) || 0, false);
			};
			stepTimers[id] = setTimeout(run, 450);
		}
	});

	/* ---------- Login page: tabs and show/hide password ---------- */

	var auth = document.querySelector('.afa-auth');
	if (auth) {
		var tabButtons = auth.querySelectorAll('[data-afa-tab]');
		var panels = auth.querySelectorAll('[data-afa-panel]');
		var showTab = function (name) {
			tabButtons.forEach(function (b) { b.setAttribute('aria-selected', b.getAttribute('data-afa-tab') === name ? 'true' : 'false'); });
			panels.forEach(function (p) { p.hidden = p.getAttribute('data-afa-panel') !== name; });
		};
		if (tabButtons.length) {
			showTab(auth.classList.contains('is-register') || window.location.hash === '#register' ? 'register' : 'login');
			tabButtons.forEach(function (b) {
				b.addEventListener('click', function () { showTab(b.getAttribute('data-afa-tab')); });
			});
		}

		auth.querySelectorAll('[data-afa-switch]').forEach(function (link) {
			link.addEventListener('click', function () {
				showTab(link.getAttribute('data-afa-switch'));
				auth.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
		});

		// One tidy Show / Hide button per password field.
		auth.querySelectorAll('#password, #reg_password').forEach(function (pw) {
			if (!pw.parentNode) { return; }
			var toggle = document.createElement('button');
			toggle.type = 'button';
			toggle.className = 'afa-pw-toggle';
			toggle.textContent = 'Show';
			toggle.setAttribute('aria-label', 'Show password');
			toggle.setAttribute('aria-pressed', 'false');

			var wrap = document.createElement('span');
			wrap.className = 'afa-pw';
			pw.parentNode.insertBefore(wrap, pw);
			wrap.appendChild(pw);
			wrap.appendChild(toggle);

			toggle.addEventListener('click', function () {
				var reveal = pw.type === 'password';
				pw.type = reveal ? 'text' : 'password';
				toggle.textContent = reveal ? 'Hide' : 'Show';
				toggle.setAttribute('aria-label', reveal ? 'Hide password' : 'Show password');
				toggle.setAttribute('aria-pressed', reveal ? 'true' : 'false');
			});
		});
	}

	/* ---------- Form validation: clear messages beside each field ---------- */

	var FIELD_TEXT = {
		email: 'Enter a valid email address, like name@example.com.',
		postcode: 'Enter a 5-digit ZIP code, like 75001.',
		phone: 'Enter a valid phone number, like 555-123-4567.',
		required: {
			'default': 'Please fill this in.',
			billing_first_name: 'Please enter your first name.',
			billing_last_name: 'Please enter your last name.',
			billing_email: 'Please enter your email address.',
			billing_phone: 'We need a phone number so we can reach you about your order.',
			billing_address_1: 'Please enter your street address.',
			billing_city: 'Please enter your city.',
			billing_state: 'Please choose your state.',
			billing_postcode: 'Please enter your ZIP code.',
			afa_ready_time: 'Please choose when you want it.',
			username: 'Please enter your username or email.',
			password: 'Please enter your password.',
			reg_email: 'Please enter your email address.',
			reg_username: 'Please choose a username.',
			reg_password: 'Please choose a password.',
			account_password: 'Please choose a password for your account.',
			terms: 'Please accept the terms to continue.'
		}
	};

	function rowField(row) {
		return row.querySelector('input:not([type="hidden"]), select, textarea');
	}

	function messageText(row, field) {
		if (row.classList.contains('woocommerce-invalid-email')) { return FIELD_TEXT.email; }
		if (row.classList.contains('woocommerce-invalid-postcode')) { return FIELD_TEXT.postcode; }
		if (row.classList.contains('woocommerce-invalid-phone')) { return FIELD_TEXT.phone; }
		if (row.getAttribute('data-afa-message')) { return row.getAttribute('data-afa-message'); }
		return FIELD_TEXT.required[field.id] || FIELD_TEXT.required['default'];
	}

	function syncFieldMessage(row) {
		var field = rowField(row);
		if (!field) { return; }
		var msg = row.querySelector('.afa-field-error');

		if (!row.classList.contains('woocommerce-invalid')) {
			if (msg) { msg.remove(); }
			field.removeAttribute('aria-invalid');
			row.removeAttribute('data-afa-message');
			return;
		}

		var text = messageText(row, field);
		if (!msg) {
			msg = document.createElement('span');
			msg.className = 'afa-field-error';
			msg.id = (field.id || 'field') + '-error';
			msg.setAttribute('role', 'alert');
			row.appendChild(msg);
		}
		if (msg.textContent !== text) { msg.textContent = text; }
		field.setAttribute('aria-invalid', 'true');
		field.setAttribute('aria-describedby', msg.id);
	}

	// WooCommerce marks fields with classes as people type and leave them; show text for them.
	new MutationObserver(function (mutations) {
		mutations.forEach(function (m) {
			if (m.target.nodeType === 1 && m.target.classList.contains('form-row')) { syncFieldMessage(m.target); }
		});
	}).observe(document.body, { subtree: true, attributes: true, attributeFilter: ['class'] });

	// Login, registration and password reset are checked here before they are sent.
	var INVALID = ['woocommerce-invalid', 'woocommerce-invalid-required-field', 'woocommerce-invalid-email'];

	function checkRequired(form) {
		var firstBad = null;
		form.querySelectorAll('input[required], input[aria-required="true"], select[required]').forEach(function (field) {
			var row = field.closest('.form-row');
			if (!row || field.type === 'hidden' || field.disabled || field.offsetParent === null) { return; }
			var value = field.value.trim();
			var empty = field.type === 'checkbox' ? !field.checked : !value;
			var badEmail = !empty && field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
			INVALID.forEach(function (c) { row.classList.remove(c); });
			if (empty || badEmail) {
				row.classList.add('woocommerce-invalid', empty ? 'woocommerce-invalid-required-field' : 'woocommerce-invalid-email');
				if (!firstBad) { firstBad = field; }
			}
		});
		return firstBad;
	}

	document.addEventListener('submit', function (event) {
		var form = event.target;
		if (!form.matches || !form.matches('.afa-auth form, form.lost_reset_password')) { return; }
		var bad = checkRequired(form);
		if (bad) {
			event.preventDefault();
			bad.focus();
		}
	});

	document.addEventListener('input', function (event) {
		var row = event.target.closest && event.target.closest('.afa-auth .form-row, form.lost_reset_password .form-row');
		if (row && row.classList.contains('woocommerce-invalid')) {
			INVALID.forEach(function (c) { row.classList.remove(c); });
		}
	});

	// Move each field's error out of the red summary box and put it under that field.
	// Errors that don't belong to a field (a declined card, say) stay in the box.
	function inlineCheckoutErrors() {
		var group = document.querySelector('.woocommerce-NoticeGroup-checkout');
		if (!group) { return; }

		group.querySelectorAll('li').forEach(function (li) {
			var link = li.querySelector('a[href^="#"], a[data-id]');
			var id = li.getAttribute('data-id') || (link && (link.getAttribute('data-id') || (link.getAttribute('href') || '').replace(/^#/, ''))) || '';
			if (!id) { return; }
			var text = li.textContent.replace(/\s+/g, ' ').trim();

			// Problems with the Pickup / Delivery choice go under those cards.
			if (id === 'afa_order_type') {
				var note = document.querySelector('[data-afa-type-note]');
				if (note) { note.textContent = text; note.hidden = false; li.remove(); }
				return;
			}

			var field = document.getElementById(id) || document.getElementById(id.replace(/_field$/, ''));
			var row = field ? field.closest('.form-row') : document.getElementById(id);
			if (!row || row.offsetParent === null) { return; }

			if (!row.classList.contains('woocommerce-invalid')) {
				row.setAttribute('data-afa-message', text);
				row.classList.add('woocommerce-invalid');
			}
			syncFieldMessage(row);
			li.remove();
		});

		if (!group.querySelector('li')) { group.remove(); }
	}

	// After a failed checkout, show each error beside its field and go to the first one.
	if ($) {
		$(document.body).on('checkout_error', function () {
			inlineCheckoutErrors();
			setTimeout(function () {
				var bad = document.querySelector('form.checkout .woocommerce-invalid input:not([type="hidden"]), form.checkout .woocommerce-invalid select, form.checkout .woocommerce-invalid textarea');
				if (!bad || bad.offsetParent === null) { return; }
				$('html, body').stop(true);
				bad.focus({ preventScroll: true });
				bad.scrollIntoView({ behavior: 'smooth', block: 'center' });
			}, 150);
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
