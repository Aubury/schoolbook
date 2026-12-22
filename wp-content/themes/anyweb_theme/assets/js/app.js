const btn = $('#bcktotop');
 $(window).scroll(function() {
  if ($(window).scrollTop() > 300) {
    btn.addClass('fixed');
  } else {
    btn.removeClass('fixed');
  }
});

btn.on('click', function(e) {

  e.preventDefault();

  $('html, body').animate({scrollTop:0}, '200');

});

document.addEventListener('DOMContentLoaded', function () {
	const woocommerce_checkout =document.querySelector('.woocommerce-checkout');
	const woocommerce_cart = document.querySelector('.woocommerce-cart');
	const headerTop = document.querySelector('.header-top-section');
	const cartAddedNotice = document.querySelector('#cart-added-notice');

	if (woocommerce_checkout) return;
	if (woocommerce_cart) return;
	if (!headerTop) return;

	const mobileHeader = window.matchMedia('(max-width: 580px)');

	const placeholder = document.createElement('div');
	placeholder.className = 'header-top-placeholder';
	headerTop.before(placeholder);

	let startPosition = 0;
	let ticking = false;

	function updateHeader() {
		if (!mobileHeader.matches) {
			headerTop.classList.remove('is-fixed');
			placeholder.style.display = 'none';
			ticking = false;
			return;
		}

		const adminBar = document.getElementById('wpadminbar');

		// Учитываем видимую часть панели WordPress.
		const adminOffset = adminBar
			? Math.max(0, adminBar.getBoundingClientRect().bottom)
			: 0;

		const styles = window.getComputedStyle(headerTop);

		const headerTopOffset = styles.paddingBottom;

		headerTop.style.setProperty(
			'--header-admin-offset',
			adminOffset + 'px'
		);

		cartAddedNotice.style.setProperty(
			'--header-offset',
			headerTopOffset
		);

		const fixed = window.scrollY + adminOffset > startPosition;

		// Сначала резервируем место, затем фиксируем шапку.
		placeholder.style.display = fixed ? 'block' : 'none';
		headerTop.classList.toggle('is-fixed', fixed);

		ticking = false;

	}

	function measureHeader() {
		const anchor = headerTop.classList.contains('is-fixed')
			? placeholder
			: headerTop;

		startPosition = anchor.getBoundingClientRect().top + window.scrollY;
		placeholder.style.height = headerTop.offsetHeight + 'px';

		updateHeader();
	}

	window.addEventListener('scroll', function () {
		if (ticking) return;

		ticking = true;
		requestAnimationFrame(updateHeader);
	}, { passive: true });

	window.addEventListener('resize', measureHeader);
	window.addEventListener('load', measureHeader);

	new ResizeObserver(measureHeader).observe(headerTop);

	measureHeader();
	mobileHeader.addEventListener('change', measureHeader);
});

////////////////////////////////////////////////////////////////////////

function initMobileDescription() {
	const description = document.querySelector(
		'.product-item-description'
	);

	if (!description) {
		return;
	}

	const limit = 180;

	// Сохраняем полный текст только один раз.
	if (!description.dataset.fullText) {
		description.dataset.fullText =
			description.textContent.trim();
	}

	const fullText = description.dataset.fullText;

	let button = document.querySelector(
		'.product-description-toggle'
	);

	if (!button) {
		button = document.createElement('button');
		button.type = 'button';
		button.className = 'product-description-toggle';

		description.insertAdjacentElement(
			'afterend',
			button
		);
	}

	// На десктопе выводим полный текст без кнопки.
	if (window.innerWidth > 576) {
		description.textContent = fullText;
		description.classList.remove('is-expanded');
		button.hidden = true;

		return;
	}

	// Если текст и так короткий.
	if (fullText.length <= limit) {
		description.textContent = fullText;
		button.hidden = true;

		return;
	}

	button.hidden = false;

	const shortText = fullText
		.slice(0, limit)
		.replace(/\s+\S*$/, '')
		.trim();

	const renderDescription = function (expanded) {
		description.classList.toggle(
			'is-expanded',
			expanded
		);

		description.textContent = expanded
			? fullText
			: shortText + '…';

		button.innerHTML = expanded
			? `
                <span>Згорнути</span>
                <span class="product-description-toggle__arrow">
					<svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
					  <path d="M1 3L5.5 8L10 3" stroke="#525252" stroke-width="2" stroke-linecap="round"/>
					</svg>
				</span>
              `
			: `
                <span>Читати більше</span>
                <span class="product-description-toggle__arrow">
					<svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
					  <path d="M1 3L5.5 8L10 3" stroke="#525252" stroke-width="2" stroke-linecap="round"/>
					</svg>
				</span>
              `;

		button.setAttribute(
			'aria-expanded',
			String(expanded)
		);
	};

	renderDescription(
		description.classList.contains('is-expanded')
	);

	if (!button.dataset.initialized) {
		button.dataset.initialized = 'true';

		button.addEventListener('click', function () {
			const expanded =
				button.getAttribute('aria-expanded') === 'true';

			renderDescription(!expanded);
		});
	}
}

document.addEventListener(
	'DOMContentLoaded',
	initMobileDescription
);

window.addEventListener(
	'resize',
	initMobileDescription
);

/////////////////////////////////////////////////////////////////////////

function initProductInfoTables() {
	document.querySelectorAll('.table-info').forEach(function (wrapper) {
		const table = wrapper.querySelector('table');
		const rows = wrapper.querySelectorAll('tbody tr');

		if (!table || rows.length <= 6) {
			return;
		}

		// Защита от повторного создания кнопки.
		if (wrapper.querySelector('.table-info-show-all')) {
			return;
		}

		wrapper.classList.add('table-info--collapsed');

		const button = document.createElement('button');

		button.type = 'button';
		button.className = 'table-info-show-all';
		button.setAttribute('aria-expanded', 'false');
		button.innerHTML = `
            <span class="table-info-show-all__text">
                Показати всі
            </span>
            <span class="table-info-show-all__arrow" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" viewBox="0 0 11 11" fill="none">
				  <path d="M1 3L5.5 8L10 3" stroke="#525252" stroke-width="2" stroke-linecap="round"/>
				</svg>
            </span>
        `;

		button.addEventListener('click', function () {
			const isExpanded = wrapper.classList.toggle(
				'table-info--expanded'
			);

			wrapper.classList.toggle(
				'table-info--collapsed',
				!isExpanded
			);

			button.setAttribute(
				'aria-expanded',
				String(isExpanded)
			);

			button.querySelector(
				'.table-info-show-all__text'
			).textContent = isExpanded
				? 'Згорнути'
				: 'Показати всі';
		});

		table.insertAdjacentElement('afterend', button);
	});
}

document.addEventListener(
	'DOMContentLoaded',
	initProductInfoTables
);

//////////////////////////////////////////////////////////////////////////

jQuery(function ($) {
	$('.aws-search-form').each(function () {
		const $form = $(this);
		const $field = $form.find('.aws-search-field');
		const $wrapper = $form.find('.aws-wrapper');

		if (!$field.length || !$wrapper.length) {
			return;
		}

		// Не добавляем повторно.
		if ($wrapper.find('.custom-aws-clear').length) {
			return;
		}

		const $clearButton = $('<button>', {
			type: 'button',
			class: 'custom-aws-clear',
			'aria-label': 'Очистити пошук',
			html: '&times;'
		});

		$wrapper.append($clearButton);

		function toggleClearButton() {
			$clearButton.toggleClass(
				'is-visible',
				$field.val().trim().length > 0
			);
		}

		$field.on('input change', toggleClearButton);

		$clearButton.on('pointerdown click', function (event) {
			event.preventDefault();
			event.stopPropagation();
			event.stopImmediatePropagation();

			// Очищаем строку поиска.
			$field.val('');

			// Сбрасываем скрытые поля только этой формы.
			$form.find('.awsFilterHidden').val('');
			$form.find('input[name="product_type"]').val('');
			$form.find('input[name="type_aws"]').val('');
			$form.find('input[name="aws_id"]').val('');

			// Убираем состояние открытого поиска.
			$form.removeClass('aws-focus');

			$('.aws-search-result').hide();

			$('.body-mask').removeClass('opened');

			$clearButton.removeClass('is-visible');

			// Уведомляем плагин об изменении поля.
			$field.trigger('input').trigger('change').trigger('keyup');

			// Фокус можно убрать, чтобы поиск снова не открылся.
			$field.trigger('blur');

			console.log('Поиск полностью очищен');
		});

		toggleClearButton();
	});
});

function changePlaceholder() {
	const input = document.querySelector('.aws-search-field');

	if (!input) return;

	input.placeholder = window.innerWidth <= 1200
		? 'ПOШУК'
		: 'ПOШУК за назвою книги, автором або категорією';
}

changePlaceholder();

new MutationObserver(changePlaceholder).observe(document.body, {
	childList: true,
	subtree: true
});

window.addEventListener('resize', changePlaceholder);

///////////////////////// BASKET ///////////////////////////////////////////

// jQuery(function ($) {
// 	let refreshTimer;
//
// 	$(document.body).on(
// 		'updated_wc_div.anywebHeaderCart ' +
// 		'updated_cart_totals.anywebHeaderCart',
// 		function () {
// 			clearTimeout(refreshTimer);
//
// 			refreshTimer = setTimeout(function () {
// 				$(document.body).trigger('wc_fragment_refresh');
// 			}, 100);
// 		}
// 	);
// });

jQuery(function ($) {
	if (!$('body').hasClass('woocommerce-cart')) {
		return;
	}

	let refreshTimer;

	function refreshHeaderCart() {
		clearTimeout(refreshTimer);

		refreshTimer = setTimeout(function () {
			$(document.body).trigger('wc_fragment_refresh');
		}, 150);
	}

	$(document.body)
		.off('.anywebHeaderCartSync')
		.on(
			'updated_wc_div.anywebHeaderCartSync ' +
			'updated_cart_totals.anywebHeaderCartSync ' +
			'wc_cart_emptied.anywebHeaderCartSync',
			refreshHeaderCart
		);

	// Обновляем также после обычной загрузки страницы.
	refreshHeaderCart();
});

jQuery(function ($) {
	$(document.body)
		.off('removed_from_cart.anywebCartSync')
		.on('removed_from_cart.anywebCartSync', function () {
			if (!$('body').hasClass('woocommerce-cart')) {
				return;
			}

			$(document.body).trigger('wc_update_cart');
		});
});

jQuery(function ($) {
	let reloading = false;

	$(document.body).on(
		'wc_cart_emptied.anywebEmptyCart',
		function () {
			if (
				!$('body').hasClass('woocommerce-cart') ||
				reloading
			) {
				return;
			}

			reloading = true;
			window.location.reload();
		}
	);
});

// jQuery(function ($) {
// 	function updateCartNoticeOffset() {
// 		const basket = document.querySelector(
// 			'.header-top-section .header-basket-section'
// 		);
//
// 		if (!basket || !basket.getClientRects().length) return;
//
// 		const viewportWidth = document.documentElement.clientWidth;
// 		const basketRight = basket.getBoundingClientRect().right;
// 		const offset = Math.max(0, viewportWidth - basketRight);
//
// 		document.documentElement.style.setProperty(
// 			'--cart-notice-right',
// 			`${offset}px`
// 		);
// 	}
//
// 	$(window).on('resize load', updateCartNoticeOffset);
// 	updateCartNoticeOffset();
// });

jQuery(function ($) {
	const root = document.documentElement;
	const header = document.querySelector('.header-top-section');
	const mobile = window.matchMedia('(max-width: 580px)');

	if (!header) return;

	function updateCartNoticeOffset() {
		const basket = header.querySelector('.header-basket-section');
		const icon = basket?.querySelector('.header-basket-block');

		if (!basket || !basket.getClientRects().length) return;

		const viewportWidth = root.clientWidth;
		const basketRight = basket.getBoundingClientRect().right;

		// Сохраняем прежний отступ для обычного положения окна.
		root.style.setProperty(
			'--cart-notice-right',
			`${Math.max(0, viewportWidth - basketRight)}px`
		);

		if (
			!mobile.matches ||
			!header.classList.contains('is-fixed') ||
			document.body.matches('.woocommerce-cart, .woocommerce-checkout') ||
			!icon?.getClientRects().length
		) return;

		const rect = icon.getBoundingClientRect();

		root.style.setProperty('--cart-notice-mobile-top', `${rect.bottom + 8}px`);
		root.style.setProperty(
			'--cart-notice-mobile-right',
			`${Math.max(8, viewportWidth - rect.right)}px`
		);
	}

	$(window).on('resize load', updateCartNoticeOffset);
	new MutationObserver(updateCartNoticeOffset).observe(header, {
		attributes: true,
		attributeFilter: ['class', 'style']
	});

	updateCartNoticeOffset();
});


jQuery(function ($) {
	let noticeTimer;

	function hideCartNotice() {
		clearTimeout(noticeTimer);
		$('#cart-added-notice').prop('hidden', true);
	}

	function showCartNotice(html) {
		clearTimeout(noticeTimer);

		$('#cart-added-notice')
			.html(html)
			.prop('hidden', false);

		noticeTimer = setTimeout(hideCartNotice, 5000);
	}

	$(document).on('click.cartAdd', '.add_to_cart_ajx', function (e) {
		const $button = $(this);

		// После добавления ссылка ведёт в корзину.
		if ($button.hasClass('is-in-cart')) {
			return;
		}

		e.preventDefault();

		if ($button.hasClass('is-loading')) {
			return;
		}

		$button.addClass('is-loading');

		$.ajax({
			url: soJsLet.ajaxurl,
			type: 'POST',
			dataType: 'json',
			data: {
				action: 'backsjax',
				nonce_code: soJsLet.nonce,
				id: this.id
			}
		})
			.done(function (response) {
				if (response.error) {
					alert(response.message);
					return;
				}

				// Обновляем все экземпляры корзины в шапке.
				$('.header-basket-block .bubble').text(response[0]);
				$('.basket-link-wrap').html(response[1]);
				$('.header-cart__content').html(response[2]);

				let buttonHTML;

				if ($button.hasClass('product-preorder')) {
					buttonHTML = '<span>У кошику</span>';
				} else if ($button.hasClass('product-item-detail-buy-button')) {
					buttonHTML = '<span class="text-block">У кошику</span>';
				} else
					if (window.innerWidth > 576) {
					buttonHTML = '<span class="text-block">У кошику</span>';
				} else {
					buttonHTML =
						'<span class="icon-block icon-red-backed"></span>';
				}

				const cartUrl = $('.header-basket-block')
					.first()
					.attr('href');

				$button
					.addClass('is-in-cart')
					.html(buttonHTML)
					.attr('href', cartUrl || '/cart/');

				showCartNotice(response[3]);

				// Обновляем товары и итоги на странице корзины.
				if (jQuery('body').hasClass('woocommerce-cart')) {
					jQuery(document.body).trigger('wc_update_cart');
				}
			})
			.fail(function (xhr) {
				console.error(
					'Ошибка добавления товара:',
					xhr.status,
					xhr.responseText
				);
			})
			.always(function () {
				$button.removeClass('is-loading');
			});
	});

	$(document).on(
		'click.cartNotice',
		'.cart-added-notice__close',
		hideCartNotice
	);
});

jQuery(function ($) {
	function updateMinusButtons() {
		$('.woocommerce-cart-form .quantity').each(function () {
			const $quantity = $(this);
			const value = Number($quantity.find('input.qty').val()) || 0;
			const disabled = value < 2;

			$quantity.find('.cart-qty-minus')
				.prop('disabled', disabled)
				.attr('aria-disabled', String(disabled))
				.toggleClass('is-disabled', disabled);
		});
	}

	// Блокируем действие также для минуса, сделанного ссылкой.
	document.addEventListener('click', function (event) {
		const minus = event.target.closest(
			'.woocommerce-cart-form .quantity .cart-qty-minus'
		);

		if (!minus) return;

		const input = minus.closest('.quantity').querySelector('input.qty');

		if (input && Number(input.value) < 2) {
			event.preventDefault();
			event.stopImmediatePropagation();
		}
	}, true);

	$(document).on(
		'input.anywebMinus change.anywebMinus',
		'.woocommerce-cart-form input.qty',
		updateMinusButtons
	);

	$(document.body).on(
		'updated_wc_div.anywebMinus updated_cart_totals.anywebMinus',
		updateMinusButtons
	);

	updateMinusButtons();
});

/////////////////////  CHECHOUT  ////////////////////////////////
jQuery(function ($) {
	function movePaymentMethods() {
		const $target = $('#anyweb-checkout-payment-methods');
		const $methods = $('#payment > ul.wc_payment_methods');

		if (!$target.length || !$methods.length) {
			return;
		}

		$target.empty().append($methods);

		$('#anyweb-checkout-payment').prop(
			'hidden',
			!$target.find('.wc_payment_method').length
		);
	}

	$(document.body)
		.off('updated_checkout.anywebPayment')
		.on(
			'updated_checkout.anywebPayment',
			movePaymentMethods
		);

	movePaymentMethods();
});

jQuery(function ($) {
	$('#createaccount')
		.closest('label')
		.find('span')
		.text('Зареєструвати новий особистий кабінет за цими даними');

	const $panel = $('#anyweb-checkout-login-panel');
	const $card = $panel.closest('.anyweb-checkout__billing');
	const $tabs = $card.find(
		'.anyweb-checkout-tabs__button[data-checkout-view]'
	);

	if (!$panel.length || $tabs.length !== 2) return;

	function setView(view) {
		const showLogin = view === 'login';

		$tabs.each(function () {
			this.setAttribute(
				'aria-pressed',
				String(this.dataset.checkoutView === view)
			);
		});

		$panel.prop('hidden', !showLogin);
		$card.toggleClass('is-login-open', showLogin);
	}

	setView('guest');

	const $loginForm = $('form.woocommerce-form-login').filter(function () {
		return !$(this).closest('form.checkout').length &&
			$(this).find('[name="woocommerce-login-nonce"]').length > 0;
	}).first();

	if (!$loginForm.length) {
		console.warn('Не знайдено форму входу WooCommerce на checkout.');
		return;
	}

	// Переносим поля, сохраняя их связь со штатной формой входа.
	const formId = $loginForm.attr('id') || 'anyweb-native-checkout-login';

	$loginForm.attr('id', formId);
	$loginForm.find('input, button, select, textarea').attr('form', formId);
	$panel.append($loginForm.contents());

	$('.woocommerce-form-login-toggle').hide();

	$tabs.on('click.anywebCheckoutTabs', function () {
		setView(this.dataset.checkoutView);

		if (this.dataset.checkoutView === 'login') {
			$panel.find('[name="username"]').trigger('focus');
		}
	});
});

jQuery(function ($) {
	const fields = [
		'form.checkout #billing_last_name',
		'form.checkout #billing_first_name',
		'form.checkout #billing_email',
		'form.checkout #billing_phone'
	].join(', ');
	const phoneField = 'form.checkout #billing_phone';
	const touched = new WeakSet();

	function phoneDigits(value) {
		const digits = value.replace(/\D/g, '');

		if (value.trim().startsWith('+380') || /^380\d{9}$/.test(digits)) {
			return digits.slice(3);
		}

		return /^0\d{9}$/.test(digits) ? digits.slice(1) : digits;
	}

	function formatPhone(input) {
		const digits = phoneDigits(input.value).slice(0, 9);

		const groups = [
			digits.slice(0, 2),
			digits.slice(2, 5),
			digits.slice(5, 7),
			digits.slice(7, 9)
		].filter(Boolean);

		const formatted = '+380' + (groups.length ? ' ' + groups.join(' ') : '');

		if (input.value !== formatted) {
			input.value = formatted;
		}
	}

	function validateField(input) {
		const $input = $(input);
		const $row = $input.closest('.form-row');
		const $label = $row.children('label').first();
		const value = input.value.trim();

		const isPhone = input.id === 'billing_phone';
		const isEmail = input.id === 'billing_email';
		const digits = isPhone ? phoneDigits(value) : '';
		let message = '';

		if (!value || (isPhone && !digits)) {
			message = 'обов’язкове поле';
		} else if (
			(isPhone && digits.length !== 9) ||
			(isEmail && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value))
		) {
			message = 'в невірному форматі';
		}

		let $error = $label.children('.anyweb-contact-error');

		if (!$error.length && message) {
			$error = $('<span>', {
				class: 'anyweb-contact-error',
				id: input.id + '-anyweb-error',
				'aria-live': 'polite'
			}).appendTo($label);
		}

		$error.text(message);
		$row.toggleClass('has-contact-error', Boolean(message));
		$input.attr('aria-invalid', String(Boolean(message)));

		const errorId = input.id + '-anyweb-error';
		const descriptions = ($input.attr('aria-describedby') || '')
			.split(/\s+/)
			.filter(id => id && id !== errorId);

		if (message) descriptions.push(errorId);

		if (descriptions.length) {
			$input.attr('aria-describedby', descriptions.join(' '));
		} else {
			$input.removeAttr('aria-describedby');
		}
	}

	$(document)
		.on('focusin.anywebContact', phoneField, function () {
			if (!this.value.trim()) this.value = '+380 ';
		})
		.on('input.anywebContact', fields, function () {
			if (this.id === 'billing_phone') formatPhone(this);
			if (touched.has(this)) validateField(this);
		})
		.on('focusout.anywebContact', fields, function () {
			if (this.id === 'billing_phone' && !phoneDigits(this.value)) {
				this.value = '';
			}

			touched.add(this);
			validateField(this);
		});

	$(document.body).on('checkout_error.anywebContact', function () {
		$(fields).filter(':visible').each(function () {
			touched.add(this);
			validateField(this);
		});
	});
});

jQuery(function ($) {
	const section = '.anyweb-checkout__shipping';
	const radio = '#shipping_method input[type="radio"].shipping_method';

	function placeShippingFields() {
		const $section = $(section).first();

		const $fields = $section.find('.woocommerce-additional-fields').first();

		if (!$fields.length) return;

		const $blocks = $section.closest('form.checkout')
			.find('.mrkv_ua_shipping_checkout_fields');

		$blocks.each(function () {
			if (!$fields[0].contains(this)) {
				$fields.append(this);
			}
		});


		const $list = $section.find('#shipping_method').first();
		const $selected = $list.find('input[type="radio"].shipping_method:checked');
		const $row = $selected.closest('li');

		if (!$fields.length || !$list.length) return;

		if (!$row.length) {
			$fields.insertBefore($list);
		} else if ($fields.parent()[0] !== $row[0]) {
			$fields.appendTo($row);
		}
	}

	// Перед пересчётом выносим поля из списка, который может быть заменён.
	$(document.body).on('update_checkout.anywebShippingFields', function () {
		const $section = $(section).first();
		const $list = $section.find('#shipping_method').first();
		const $fields = $list.find('.woocommerce-additional-fields')
			.has('.mrkv_ua_shipping_checkout_fields');

		if ($fields.length) $fields.insertBefore($list);
	});

	$(document.body)
		.on('updated_checkout.anywebShippingFields', placeShippingFields)
		.on('change.anywebShippingFields', `${section} ${radio}`, function () {
			requestAnimationFrame(placeShippingFields);
		});

	placeShippingFields();
});

jQuery(function ($) {
	function formatShippingPrices() {
		$('.anyweb-checkout__shipping #shipping_method > li > label').each(function () {
			if (this.querySelector('.anyweb-shipping-price')) return;

			for (const node of this.childNodes) {
				if (node.nodeType !== Node.TEXT_NODE) continue;

				const text = node.textContent;
				const match = text.match(
					/\s+(від\s+\d+(?:[.,]\d+)?\s*грн|БЕЗКОШТОВНО)\s*$/iu
				);

				if (!match) continue;

				const price = document.createElement('span');
				price.className = 'anyweb-shipping-price';
				price.textContent = match[1];

				node.textContent = text.slice(0, match.index);
				node.after(price);
				break;
			}
		});
	}

	formatShippingPrices();
	$(document.body).on('updated_checkout.anywebShippingPrice', formatShippingPrices);
});

jQuery(function ($) {
	$(document).on(
		'select2:open.anywebWarehousePlaceholder',
		'form.checkout select[id^="mrkv_ua_shipping_"][id$="_warehouse"]',
		function () {
			const select = this;
			const $select = $(select);

			requestAnimationFrame(function () {
				const results = document.getElementById(
					`select2-${select.id}-results`
				);

				if (!results || results.getAttribute('aria-expanded') !== 'true') {
					return;
				}

				function removePlaceholder() {
					const placeholder = Array.from(results.children).find(
						(item) =>
							item.matches('li[role="option"]') &&
							item.textContent.trim() === 'Виберіть відділення'
					);

					placeholder?.remove();
				}

				removePlaceholder();

				const observer = new MutationObserver(removePlaceholder);
				observer.observe(results, { childList: true });

				$select.one('select2:close', function () {
					observer.disconnect();
				});
			});
		}
	);
});

jQuery(function ($) {
	const inputSelector = '#anyweb-checkout-coupon-code';

	function applyCoupon() {
		const $input = $(inputSelector);

		if (!$input.length || $input.prop('readonly')) return;

		const code = $input.val().trim();

		if (!code) {
			$input.trigger('focus');
			return;
		}

		const $form = $('form.checkout_coupon').first();
		if (!$form.length || $form.hasClass('processing')) return;

		$form.find('input[name="coupon_code"]').val(code);
		$form.trigger('submit');
	}

	$(document).on(
		'click.anywebCheckoutCoupon',
		'#anyweb-checkout-coupon-panel .anyweb-checkout-coupon__apply',
		applyCoupon
	);

	$(document).on('keydown.anywebCheckoutCoupon', inputSelector, function (event) {
		if (event.key !== 'Enter') return;

		event.preventDefault();
		applyCoupon();
	});
});

jQuery(function ($) {
	const paymentInput = '#anyweb-checkout-payment-methods input[name="payment_method"]';

	function showPaymentError(show) {
		$('#anyweb-payment-error').prop('hidden', !show);
		$('#anyweb-checkout-payment').toggleClass('has-payment-error', show);
	}

	function isPaymentMissing() {
		const form = document.querySelector('form.checkout');

		return form
			&& $(paymentInput).filter(':enabled').length > 0
			&& !new FormData(form).get('payment_method');
	}

	$(document.body).on('checkout_error', function () {
		showPaymentError(Boolean(isPaymentMissing()));
	});

	$(document.body).on('updated_checkout change', function (event) {
		if (event.type === 'change' && !$(event.target).is(paymentInput)) {
			return;
		}

		if (!isPaymentMissing()) {
			showPaymentError(false);
		}
	});
});

jQuery(function ($) {
	function moveUkrposhtaPatronymic() {
		const fields = [
			{
				fieldId: 'mrkv_ua_shipping_ukr-poshta_patronymic_field',
				afterId: 'mrkv_ua_shipping_ukr-poshta_warehouse_field'
			},
			{
				fieldId: 'mrkv_ua_shipping_ukr-poshta_address_patronymic_field',
				afterId: 'mrkv_ua_shipping_ukr-poshta_address_flat_field'
			}
		];

		fields.forEach(function ({ fieldId, afterId }) {
			const field = document.getElementById(fieldId);
			const anchor = document.getElementById(afterId);

			if (
				field && anchor &&
				field.parentElement === anchor.parentElement &&
				anchor.nextElementSibling !== field
			) {
				anchor.after(field);
			}
		});
	}

	moveUkrposhtaPatronymic();
	$(document.body).on('updated_checkout', moveUkrposhtaPatronymic);
});

jQuery(function ($) {
	const shippingSelects = 'form.checkout select[id^="mrkv_ua_shipping_"]';

	const placeholders = {
		city: 'Почніть вводити й оберіть зі списку',
		warehouse: 'Почніть вводити й оберіть зі списку',
		street: 'Почніть вводити й оберіть зі списку',
		house: 'Введіть номер'
	};

	$(document.body).on('select2:open.anywebShipping', shippingSelects, function () {
		const select2 = $(this).data('select2');
		const fieldType = this.id.split('_').pop();
		const placeholder = placeholders[fieldType];

		const noResults = window.mrkv_ua_ship_helper?.select2_texts?.noResults
			|| 'Не знайдено результатів.';

		const translations = select2?.options?.get('translations');

		if (translations) {
			translations.all().noResults = () => noResults;
		}

		// На первом открытии Select2 уже мог показать английский текст.
		select2?.results?.$results
			?.find('.select2-results__message')
			.filter(function () {
				return $(this).text().trim() === 'No results found';
			})
			.text(noResults);

		if (placeholder) {
			select2?.dropdown?.$search?.attr('placeholder', placeholder);
		}
	});
});

jQuery(document).on(
	'select2:opening.anywebInlineShipping',
	'form.checkout select[id^="mrkv_ua_shipping_"]',
	function () {
		const instance = jQuery(this).data('select2');
		const control = instance?.$container?.[0];
		const dropdown = instance?.dropdown;

		if (!control || !dropdown?.$dropdownParent) {
			return;
		}

		let host = control.nextElementSibling;

		if (!host?.classList.contains('anyweb-shipping-dropdown-host')) {
			host = document.createElement('span');
			host.className = 'anyweb-shipping-dropdown-host';
			control.after(host);
		}

		dropdown.$dropdownParent = jQuery(host);
	}
);

document.addEventListener('click', function (event) {
	if (!(event.target instanceof Element)) return;
	if (event.target.closest('.select2-selection__clear')) return;

	const selection = event.target.closest(
		'form.checkout .select2-selection[aria-expanded="true"]'
	);

	const host = selection?.closest('.select2-container')?.nextElementSibling;
	if (!host?.matches('.anyweb-shipping-dropdown-host')) return;

	const search = host.querySelector(
		'.select2-search--dropdown:not(.select2-search--hide) ' +
		'input.select2-search__field'
	);

	search?.focus({ preventScroll: true });
}, true);

//////////////////// LOGIN //////////////////////////////////

document.addEventListener('DOMContentLoaded', function () {
	const modal = document.getElementById('loginModal');
	if (!modal) return;

	const title = modal.querySelector('#accountModalTitle');
	const recoveryForm = modal.querySelector('[data-account-panel="recovery"] form');
	const sentPanel = modal.querySelector('[data-account-panel="recovery-sent"]');
	const sentEmail = sentPanel?.querySelector('[data-recovery-sent-email]');
	const recoveryError = recoveryForm?.querySelector('[data-recovery-error]');
	const submitButton = recoveryForm?.querySelector('button[type="submit"]');
	const modalBody = modal.querySelector('.modal-body');
	const registerPanel = modal.querySelector('[data-account-panel="register"]');
	const registerForm = registerPanel?.querySelector('form.form-register-wrap');
	const registerSentPanel = modal.querySelector('[data-account-panel="register-sent"]');
	const loginForm = modal.querySelector('[data-account-panel="login"] form');

	if (!title || !window.bootstrap?.Modal) return;

	const panels = Array.from(modal.querySelectorAll('[data-account-panel]'));
	const notices = modal.querySelector('.account-modal__notices');

	const titles = {
		login: 'В<span class="color-orange">х</span>ід в осо<span class="color-blue">б</span>истий каб<span class="color-orange">і</span>нет',
		register: 'Ре<span class="color-blue">є</span>стра<span class="color-orange">ц</span>ія',
		recovery: 'Від<span class="color-blue">н</span>овлення па<span class="color-orange">р</span>олю',
		'recovery-sent': 'Ли<span class="color-orange">с</span>т над<span class="color-blue">і</span>слано!',
		'register-sent': 'Ре<span class="color-blue">є</span>стра<span class="color-orange">ц</span>ія усп<span class="color-blue">і</span>шна<span class="color-orange">!</span>'
	};

	const modeClasses = Object.keys(titles).map(mode => `account-mode-${mode}`);

	function updateModalBodyMode(panel) {
		if (!modalBody || !panel) return;

		modalBody.classList.remove(...modeClasses);
		modalBody.classList.add(`account-mode-${panel.dataset.accountPanel}`);
	}

	function showPanel(activePanel) {
		panels.forEach(function (panel) {
			panel.hidden = panel !== activePanel;
		});

		updateModalBodyMode(activePanel);
		title.innerHTML = titles[activePanel.dataset.accountPanel];
		if (notices) notices.hidden = true;
	}

	modal.addEventListener('click', function (event) {
		const switchButton = event.target.closest('[data-account-show]');
		if (!switchButton) return;

		const mode = switchButton.dataset.accountShow;
		const panel = panels.find(function (item) {
			return item.dataset.accountPanel === mode;
		});

		if (!panel || !Object.prototype.hasOwnProperty.call(titles, mode)) return;

		event.preventDefault();
		showPanel(panel);
		title.setAttribute('tabindex', '-1');
		title.focus({ preventScroll: true });
	});

	document.addEventListener('click', function (event) {
		const link = event.target.closest('[data-checkout-recovery-open]');
		if (!link) return;

		const recoveryPanel = modal.querySelector('[data-account-panel="recovery"]');
		if (!recoveryPanel) return;

		event.preventDefault();
		showPanel(recoveryPanel);

		const Modal = window.bootstrap.Modal;
		const instance = Modal.getInstance?.(modal) ?? new Modal(modal);

		instance.show(link);
	});

	if (loginForm) {
		const emailInput = loginForm.querySelector('[name="username"]');
		const emailError = loginForm.querySelector('#account-login-email-error');
		const emailField = emailInput.closest('[data-login-email-field]');
		const loginError = loginForm.querySelector('[data-login-error]');
		const loginButton = loginForm.querySelector('[type="submit"]');

		const domainCorrections = new Map([
			['gmial.com', 'gmail.com'],
			['gamil.com', 'gmail.com'],
			['gmail.con', 'gmail.com'],
			['gmael.com', 'gmail.com'],
			['outlok.com', 'outlook.com'],
			['yaho.com', 'yahoo.com'],
			['ucr.net', 'ukr.net']
		]);

		let rejectedEmail = null;
		loginForm.noValidate = true;

		const passwordInput = loginForm.querySelector('[name="password"]');
		const passwordError = loginForm.querySelector('#account-login-password-error');
		const passwordField = passwordInput.closest('[data-login-password-field]');

		let passwordRejected = false;

		function showPasswordError(message) {
			passwordError.textContent = message;
			passwordField?.classList.toggle('woocommerce-invalid', Boolean(message));

			if (message) {
				passwordInput.setAttribute('aria-invalid', 'true');
			} else {
				passwordInput.removeAttribute('aria-invalid');
			}
		}

		function clearPasswordError() {
			showPasswordError('');

			if (passwordRejected) {
				passwordRejected = false;
				loginButton.disabled = rejectedEmail !== null;
			}
		}

		passwordInput.addEventListener('input', clearPasswordError);

		function showEmailError(message) {
			emailError.textContent = message;
			emailField?.classList.toggle('woocommerce-invalid', Boolean(message));

			if (message) {
				emailInput.setAttribute('aria-invalid', 'true');
			} else {
				emailInput.removeAttribute('aria-invalid');
			}
		}

		emailInput.addEventListener('input', function () {
			showEmailError('');
			loginError.textContent = '';

			if (rejectedEmail !== null) {
				rejectedEmail = null;
				loginButton.disabled = false;
			}
		});

		loginForm.addEventListener('submit', async function (event) {
			event.preventDefault();
			if (loginButton.disabled) return;

			showEmailError('');
			loginError.textContent = '';

			const submittedEmail = emailInput.value.trim();
			emailInput.value = submittedEmail;

			if (/\s/u.test(submittedEmail)) {
				rejectedEmail = submittedEmail;
				showEmailError('приберіть пробіли в e-mail');
				loginButton.disabled = true;
				return;
			}

			const domain = submittedEmail.split('@').pop().toLowerCase();

			if (!submittedEmail || !emailInput.validity.valid || !domain.includes('.')) {
				rejectedEmail = submittedEmail;
				showEmailError(submittedEmail
					? 'введіть коректний e-mail'
					: 'обов’язкове поле');

				loginButton.disabled = true;
				return;
			}

			const submittedPassword = passwordInput.value;

			if (!submittedPassword) {
				passwordRejected = true;
				showPasswordError('обов’язкове поле');
				loginButton.disabled = true;
				return;
			}

			if (!loginForm.reportValidity()) return;

			const body = new FormData(loginForm);
			body.set('action', 'anyweb_modal_login');
			loginButton.disabled = true;

			try {
				const response = await fetch(loginForm.dataset.loginAjaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body
				});
				const result = await response.json();

				if (response.ok && result.success) {
					window.location.reload();
					return;
				}

				if (emailInput.value.trim() !== submittedEmail) return;

				if (result.data?.code === 'incorrect_password') {
					if (passwordInput.value !== submittedPassword) return;

					passwordRejected = true;
					showPasswordError('введено хибно');
					return;
				}

				if (result.data?.code === 'email_not_registered') {
					rejectedEmail = submittedEmail;
					const correctedDomain = domainCorrections.get(domain);

					showEmailError(correctedDomain
						? `можливо, ви мали на увазі ${correctedDomain}?`
						: 'не знайдено, спробуйте ще раз');

					emailInput.focus();
					loginButton.disabled = true;
				}

				loginError.textContent = result.data?.message || 'Не вдалося увійти.';
			} catch {
				loginError.textContent = 'Не вдалося з’єднатися із сайтом. Спробуйте ще раз.';
			} finally {
				loginButton.disabled = rejectedEmail !== null || passwordRejected;
			}
		});
	}

	if (registerForm && registerSentPanel) {
		const submitButton = registerForm.querySelector('[name="register"]');
		const error = registerForm.querySelector('[data-register-error]');
		let submitting = false;

		registerForm.addEventListener('submit', async function (event) {
			event.preventDefault();
			if (submitting) return;

			const body = new FormData(registerForm);
			const submittedRegisterEmail = String(body.get('email') ?? '').trim();
			const fullName = String(body.get('anyweb_full_name') ?? '').trim();
			const [lastName = '', ...firstNameParts] = fullName.split(/\s+/);
			const email = String(body.get('email') ?? '').trim();

			body.set('billing_last_name', lastName);
			body.set('billing_first_name', firstNameParts.join(' '));
			body.set('register', '1');
			body.set('anyweb_register_modal', '1');

			submitting = true;
			if (submitButton) submitButton.disabled = true;
			if (error) error.hidden = true;

			const registerEmail = registerForm.querySelector('[name="email"]');
			const registerEmailField = registerEmail.closest('[data-register-email-field]');
			const registerEmailError = registerForm.querySelector('#account-register-email-error');
			let duplicateEmail = null;

			registerEmail.addEventListener('input', function () {
				if (duplicateEmail === null || registerEmail.value.trim() === duplicateEmail) {
					return;
				}

				duplicateEmail = null;
				registerEmailError.textContent = '';
				registerEmailField.classList.remove('woocommerce-invalid');
				registerEmail.removeAttribute('aria-invalid');

				error.textContent = '';
				error.hidden = true;
				submitButton.disabled = false;
			});

			try {
				const response = await fetch(registerForm.action, {
					method: 'POST',
					body,
					credentials: 'same-origin',
					headers: { Accept: 'application/json' }
				});

				const result = await response.json();

				if (result.data?.code === 'registration-error-email-exists') {
					if (registerEmail.value.trim() !== submittedRegisterEmail) return;

					duplicateEmail = submittedRegisterEmail;
					registerEmailError.textContent = 'вже зареєстрований на сайті';
					registerEmailField.classList.add('woocommerce-invalid');
					registerEmail.setAttribute('aria-invalid', 'true');

					error.textContent = result.data.message;
					error.hidden = false;
					return;
				}

				if (!response.ok || result.success !== true) {
					throw new Error(result.data?.message || 'Не вдалося зареєструватися.');
				}

				if (modal.classList.contains('show') && !registerPanel.hidden) {
					const sentEmail = registerSentPanel.querySelector('[data-register-sent-email]');

					if (sentEmail) {
						sentEmail.textContent = email;
					}

					showPanel(registerSentPanel);
					title.setAttribute('tabindex', '-1');
					title.focus({ preventScroll: true });
				}
			} catch (failure) {
				if (error) {
					error.textContent = failure instanceof SyntaxError || failure instanceof TypeError
						? 'Не вдалося отримати відповідь сервера. Спробуйте увійти перед повторною реєстрацією.'
						: failure.message;
					error.hidden = false;
				}
			} finally {
				submitting = false;
				if (submitButton) submitButton.disabled = duplicateEmail !== null;
			}
		});
	}

	if (recoveryForm && sentPanel && sentEmail && recoveryError && submitButton) {
		recoveryForm.addEventListener('submit', async function (event) {
			event.preventDefault();
			if (submitButton.disabled) return;

			const body = new FormData(recoveryForm);
			const email = String(body.get('user_login') ?? '').trim();

			recoveryError.hidden = true;
			submitButton.disabled = true;

			try {
				const response = await fetch(recoveryForm.action, {
					method: 'POST',
					body,
					credentials: 'same-origin'
				});

				const resultUrl = new URL(response.url);

				if (!response.ok || !response.redirected ||
					resultUrl.searchParams.get('reset-link-sent') !== 'true') {
					recoveryError.textContent =
						'Не вдалося надіслати лист. Перевірте адресу e-mail і спробуйте ще раз.';
					recoveryError.hidden = false;
					return;
				}

				if (!modal.classList.contains('show') ||
					recoveryForm.closest('[data-account-panel]').hidden) {
					return;
				}

				sentEmail.textContent = email;
				showPanel(sentPanel);
				title.setAttribute('tabindex', '-1');
				title.focus({ preventScroll: true });
			} catch {
				recoveryError.textContent =
					'Не вдалося отримати відповідь. Перевірте пошту або спробуйте ще раз.';
				recoveryError.hidden = false;
			} finally {
				submitButton.disabled = false;
			}
		});
	}

	modal.addEventListener('hidden.bs.modal', function () {
		const recovery = modal.querySelector(
			'[data-account-panel="recovery"]:not([hidden]), ' +
			'[data-account-panel="recovery-sent"]:not([hidden])'
		);
		const login = modal.querySelector('[data-account-panel="login"]');

		if (recovery && login) showPanel(login);

		const focusedElement = document.activeElement;

		if (focusedElement instanceof HTMLElement && modal.contains(focusedElement)) {
			focusedElement.blur();
		}
	});

	if (modal.dataset.openOnLoad === '1') {
		const Modal = window.bootstrap.Modal;
		const instance = Modal.getInstance?.(modal) ?? new Modal(modal);

		instance.show();
	}

	updateModalBodyMode(panels.find(panel => !panel.hidden));
});

document.addEventListener('show.bs.modal', function () {
	document
		.querySelectorAll('.header-menu-block .modal-menu.opened')
		.forEach(function (menu) {
			menu.classList.remove('opened');
		});

	document
		.querySelectorAll('.header-menu-block .burger-menu.opened')
		.forEach(function (button) {
			button.classList.remove('opened');
		});
});

document.addEventListener('show.bs.modal', function () {
	document
		.querySelectorAll('.header-menu-block .modal-menu.opened')
		.forEach(function (menu) {
			menu.classList.remove('opened');
		});

	document
		.querySelectorAll('.header-menu-block .burger-menu.opened')
		.forEach(function (button) {
			button.classList.remove('opened');
		});
});

// *************************************************************


function getCookie(name) {
	var matches = document.cookie.match(new RegExp(
		"(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
	));
	return matches ? decodeURIComponent(matches[1]) : undefined;
}

function setCookie(name, value, options) {
	options = options || {};
	var expires = options.expires;
	if (typeof expires == "number" && expires) {
		var d = new Date();
		d.setTime(d.getTime() + expires * 1000);
		expires = options.expires = d;
	}
	if (expires && expires.toUTCString) {
		options.expires = expires.toUTCString();
	}
	value = encodeURIComponent(value);
	var updatedCookie = name + "=" + value;
	for (var propName in options) {
		updatedCookie += "; " + propName;
		var propValue = options[propName];
		if (propValue !== true) {
			updatedCookie += "=" + propValue;
		}
	}
	document.cookie = updatedCookie;
}


var timer;
var first_visit_time    = getCookie("first_visit_time");
var first_lid_grab_time      = getCookie("first_lid_grab_time");
var second_lid_grab_time      = getCookie("second_lid_grab_time");

var time_now = Math.round(new Date().getTime()/1000);

var date_cookie = new Date;
date_cookie.setFullYear(new Date().getFullYear() + 1);

if(typeof first_visit_time == 'undefined'){
	first_visit_time = time_now;
	setCookie('first_visit_time', first_visit_time, {expires: date_cookie, path: "/"});
}

if (typeof first_lid_grab_time == 'undefined') {

	var timer = 30 - Math.round(time_now - first_visit_time);
	console.info('Первый покажется через ' + timer +' екунды');
	setTimeout(function () {

		// show popup
		$('#callLidGrab').click();
		setCookie('first_lid_grab_time', time_now + timer, {expires: date_cookie, path: "/"});

	}, timer * 1000);

}else if (typeof second_lid_grab_time == 'undefined') {

	var timer = 45 - Math.round(time_now - first_lid_grab_time);
	console.info('Втоой покажется черз ' + timer +' секунды');
	setTimeout(function () {

		// show popup
		$('#callLidGrab').click();
		setCookie('second_lid_grab_time', timer, {expires: date_cookie, path: "/"});

	}, timer * 1000);

} else {

	// console.info('попап показывали уже дажды');

}


$(document).ready(function () {
	// let newDiv;

	///////////////////////////////////////////////
	$(document).mouseup(function (e) {

		const container = $(
			'.login-block.opened, ' +
			'.callback.opened, ' +
			'.books-menu.opened, ' +
			'.header.opened, ' +
			'.modal-menu.opened, ' +
			'.catalog-menu-section.opened'
		);

		const button = $(
			'.login-link, ' +
			'.callback-link, ' +
			'.books-button, ' +
			'.burger-menu, ' +
			'.catalog-menu-button, ' +
			'.mobile-catalog-menu-button'
		);

		if (
			$(e.target).closest(button).length ||
			$(e.target).closest(container).length
		) {
			return;
		}

		container.removeClass('opened');
		button.removeClass('opened');
		$('.body-mask').removeClass('opened');

		// Закрываем все дочерние пункты каталога
		$('.bx_hma_one_lvl.dropdown').removeClass('opened');
		$('.bx_hma_one_lvl-ul')
			.removeClass('opened');


		if ($(e.target).closest('.sub-menu__about').length || $(e.target).closest('.lk-menu ').length) {
			return;
		} else {
			$('.sub-menu__about').removeClass('is-open');
			$('.lk-menu').removeClass('is-open');
		}
	});

	////////////////////////////////////////////////////////////////////////////
	if ($(window).width() > 991) {
		$('.bx_hma_one_lvl.dropdown').on('mouseenter', function () {
			$('.bx_hma_one_lvl.dropdown, .bx_hma_one_lvl-ul').removeClass('opened');

			$(this)
				.addClass('opened')
				.children('.bx_hma_one_lvl-ul')
				.addClass('opened');
		});
	}

	////////////////////////////////////////////////////////////////////////////

	if ($(window).width() <= 991) {

		$(document).on('click', '#menu li.dropdown > a', function (e) {

			if (window.innerWidth > 991) return;

			let item = $(this).closest('li');
			let submenu = item.children('ul');
			let dropDown = item.find('.bx_hma_one_lvl-ul');

			if (!submenu.length) return;

			e.preventDefault();
			e.stopPropagation();

			// item.toggleClass('opened');
			// submenu.stop(true, true).slideToggle(200);

			if (item.hasClass('opened')) {
				item.removeClass('opened');
				dropDown.removeClass('visible');
				dropDown.addClass('visible-none');
			} else {
				$('#menu li.opened').removeClass('opened');

				item.addClass('opened');
				dropDown.removeClass('visible-none');
				dropDown.addClass('visible');
			}

			return false;
		});
	}

	////////////////////////////////////////////////

	const form = document.querySelector('.aws-search-form');

	$(document).on('click', '.header-search-button', function(e) {
		e.preventDefault();

		if($(this).closest('.header-search').hasClass('opened')) {
			$(this).closest('.header-search').removeClass('opened');

			if ($(window).width() <= 541) {
				$('.catalog-menu-button').css('visibility', 'visible');
			}
		} else {
			$(this).parents('.header-search').addClass('opened');

			if ($(window).width() <= 541) {
                $('.catalog-menu-button').css('visibility', 'hidden');
			}
		}
	});

	const aws_form = document.querySelector('.aws-container form');

	if (aws_form) {
		const updateMask = () => {
			$('.body-mask').toggleClass(
				'opened',
				form.classList.contains('aws-form-active')
			);
		};

		const observer = new MutationObserver(updateMask);

		observer.observe(form, {
			attributes: true,
			attributeFilter: ['class']
		});

		updateMask();
	}

	$(document).on('click', function(e){
		const $target = $(e.target);

		if (
			!$(e.target).closest('.header-search').length &&
			!$(e.target).closest('.aws-search-result').length
		) {
			$('.header-search').removeClass('opened');
			$('.catalog-menu-button').css('visibility', 'visible');
		}

		if (
			!$(e.target).closest('.catalog-menu-button').length &&
			!$(e.target).closest('.mobile-catalog-menu-button').length &&
			!$(e.target).closest('.filter-sorting-holder').length
		) {
			$('body').css('position', 'relative');
		}

	});


    ///////////////////////////////////////////////////

	$('.catalog-menu-button, .mobile-catalog-menu-button').on('click', function() {
		if ($(this).closest('.catalog-menu-section').hasClass('opened')) {
			$(this).closest('.catalog-menu-section').removeClass('opened');

			if (
				$(this).closest('.header-main-menu-section').length &&
				!$(this).closest('.mobile-catalog-menu').length
			) {
				$('.body-mask').removeClass('opened');
				$('body').css('position', 'relative');
			}

		} else {
			$(this).closest('.catalog-menu-section').addClass('opened');

			if (
				$(this).closest('.header-main-menu-section').length &&
				!$(this).closest('.mobile-catalog-menu').length
			) {
				$('.body-mask').addClass('opened');
				$('body').css('position', 'fixed');
			}
		}
	});

	$('.books-button').on('click', function() {
		if($(this).parents('.books-menu').hasClass('opened')) {
			$(this).parents('.books-menu').removeClass('opened');
		} else {
			$(this).parents('.books-menu').addClass('opened');
		}
	});

	$('.footer-column').on('click', function() {
		if($(this).hasClass('opened')) {
			$(this).removeClass('opened');
		} else {
			$(this).addClass('opened');
		}
	});

	$('.filter-sorting-holder').on('click', function() {
		let body = $('body');
		if($(this).hasClass('opened')) {
			$('.filters-modal').removeClass('opened');
			body.css('position', 'relative');
		} else {
			$('.filters-modal').addClass('opened');
			body.css('position', 'fixed');
		}
	});

	$('.filters-modal-close').on('click', function() {
		if($(this).parents('.filters-modal').hasClass('opened')) {
			$(this).parents('.filters-modal').removeClass('opened');
			$('body').css('position', 'relative');
		}
	});

	//////////////////////////////////////////////////////////
	
   $(function() {
        $('.show_sitemap').click(function(event) {
			if ( $(this).hasClass('fa-plus-circle') ) {
				$(this).addClass('fa-minus-circle');
				$(this).removeClass('fa-plus-circle');
			}else{
				$(this).addClass('fa-plus-circle');
				$(this).removeClass('fa-minus-circle');
			}
            $(this).next().toggle(300);
            return false;
        });
    });


	$(document).on('click', '.login-block .login-link',function(e) {
		e.preventDefault();

		if($(this).parents('.login-block').hasClass('opened')) {
			$(this).parents('.login-block').removeClass('opened');
		} else {
			$(this).parents('.login-block').addClass('opened');

			if($(this).parents('.bx-header').find(".books-menu").hasClass('opened')){
				$(this).parents('.bx-header').find(".books-menu").removeClass('opened')
			}
		}
	});

	$(document).on('click', '.callback .callback-link',function(e) {
		e.preventDefault();

		if($(this).parents('.callback').hasClass('opened')) {
			$(this).parents('.callback').removeClass('opened');
		} else {
			$(this).parents('.callback').addClass('opened');

			if($(this).parents('.menu-section').find(".login-block").hasClass('opened')){
				$(this).parents('.menu-section').find(".login-block").removeClass('opened')
			} else if($(this).parents('.bx-header').find(".books-menu").hasClass('opened')){
				$(this).parents('.bx-header').find(".books-menu").removeClass('opened')
			}
		}
	});

	/* click on body */

	// моб версия закрытие при кике на область вне окна login/callback
	$(document).mouseup(function (e){
	    var container = $(".login-block.opened");

	    if (!container.is(e.target) && container.has(e.target).length === 0) {
	      $(".login-block.opened").removeClass("opened");

	    } else {
	     $(".login-block").addClass("opened");
	    }
	});

	$(document).mouseup(function (e){
	    var container = $(".callback.opened");

	    if (!container.is(e.target) && container.has(e.target).length === 0) {
	      $(".callback.opened").removeClass("opened");

	    } else {
	     $(".lcallback").addClass("opened");
	    }
	});


    $('.form_validate').formValidation();
    //$('.validate_phone').mask('+380999999999');

/////////////////////////////////////////////////////////////////

let	popupOpen = document.querySelector('.product-item-detail-slider-block');
// let	toogleCurcor = document.querySelector('.product-item-detail-slider-images-container');
let	popupClose = document.querySelector('.product-item-detail-slider-close');
	
$(document).ready(function () {
	slick_next = document.querySelector('.product-view .slick-next')
	

if(popupOpen){
	popupOpen.addEventListener("click", function(e){
	if(e.target.classList[1] != 'slick-arrow'){
		toogleCurcor.style.cursor = 'auto';
		if(slick_next){
		slick_next.click()}
		popupContainer.classList.toggle("popup");
}
});}
if(popupClose){

	popupClose.addEventListener("click", function(e){
		toogleCurcor.style.cursor = 'zoom-in';
		if(slick_next){
		slick_next.click()}
		popupContainer.classList.remove("popup");
	
	});
}
});

	var textMore = '';
	$('.desc-text-holder .more-text').on('click', function(e) {
		e.preventDefault();

		if ($(this).closest('.desc-text-holder').hasClass('active')) {
			$('.expanded', $(this).closest('.desc-text-holder')).slideUp(500, function() {
				$(this).closest('.desc-text-holder').removeClass('active');
			});
			$(this).find('span').text(textMore);
		} else {
			textMore = $(this).find('span').text();
			$('.expanded', $(this).closest('.desc-text-holder')).slideDown(500, function() {
				$(this).closest('.desc-text-holder').addClass('active');
			});
			$(this).find('span').text('Згорнути');
		}
	});

/////////////////////////////////////////////////////////////////

	$('.burger-menu').on('click', function() {
		if($(this).hasClass('opened')) {
			$(this).removeClass('opened');
			$(this).parents('.bx-header').removeClass('opened');

			$(this).closest('.header-menu-block').find('.modal-menu').removeClass('opened');

		} else {
			$(this).addClass('opened');
			$(this).parents('.bx-header').addClass('opened');

			$(this).closest('.header-menu-block').find('.modal-menu').addClass('opened');

		}
	});

	initModal();


	// function eyeMove(){
	// 	var el1 = $('#fox-eye-left'), eyeBall1 = el1.find('div');
	// 	var el2 = $('#fox-eye-right'), eyeBall2 = el2.find('div');
	// 	el1.show();
	// 	el2.show();
	// 	var x1 = el1.offset().left + 37, y1 = el1.offset().top + 25;
	// 	var r = 3, x , y, x2, y2, isEyeProcessed = false;
	// 	$('html').mousemove(function(e) {
	// 	if (!isEyeProcessed){
	// 	isEyeProcessed = true;
	// 	var x2 = e.pageX, y2 = e.pageY;
	// 	y = ((r * (y2 - y1)) / Math.sqrt((x2 - x1) * (x2 - x1) + (y2 - y1) * (y2 - y1))) + y1;
	// 	x = (((y - y1) * (x2 - x1)) / (y2 - y1)) + x1;
	// 	eyeBall1.css({
	// 	marginTop: (y - y1 + 1) + 'px',
	// 	marginLeft: (x - x1) + 'px'});
	// 	eyeBall2.css({
	// 	marginTop: (y - y1 + 1) + 'px',
	// 	marginLeft: (x - x1) + 'px'});
	// 	isEyeProcessed = false;}});
	// };
	// eyeMove();

	$(document).on('click', '.btn-up', function() {
		$('html, body').animate({scrollTop: 0}, 500);
	});
});

$(document).on('click', '.header-search-mobile button', function (e) {
	e.preventDefault();

	if($(this).closest('.header-search-mobile').hasClass('opened')) {
		$(this).closest('.header-search-mobile').removeClass('opened');
	} else {
		$(this).closest('.header-search-mobile').addClass('opened');
	}
})

$("#search #title-search-input").keyup(function(event){
	if(event.keyCode == 13){
		event.preventDefault();
		window.location.href='/catalog/?q='+$("#search #title-search-input").val();
	}
});


/* modals */
function initModal() {
	var main_modal = $('#modal-main');

	// при закрианні модалі
	main_modal.on('hidden.bs.modal', function () {
	});

	// при показуванні модалі
	main_modal.on('show.bs.modal', function () {
	    centerModal(main_modal);
	});

	// клк по підкладці модалі
	$(document).on('click', '.modal-backdrop', function () {

	});

	$(document).on('click', '[data-openmodal]', function() {

		var link = $(this).data('openmodal');
		console.log('вввв');
		main_modal.find('.modal-dialog').load(link, function() {
			main_modal.modal('show');
			$('.form_validate').formValidation();
			//$('.validate_phone').mask('+380999999999');

			/* one click thx */
			function one_click_form(form_serialized) {
				var main_modal = $('#modal-main');
			    $.ajax({
			        url: "/local/ajax/modal/one-click-buying.php",
			        type: "POST",
			        beforeSend: function () {
			        },
			        data: form_serialized,
			        success: function (data) {
                        if(site_dir == '/ru/'){
                            main_modal.find(".modal-dialog").load("/local/ajax" + site_dir +"modal/one-click-buying-thx.php", function() {
                                main_modal.modal('show');
                            });
                        }else{
                            main_modal.find(".modal-dialog").load("/local/ajax/modal/one-click-buying-thx.php", function() {
                                main_modal.modal('show');
                            });
                        }


			            setTimeout(function () {
			                main_modal.modal('hide');
			            }, 3000);
				    },
					error: function (xhr) {
						$('#one-click-buying-form').trigger('oneClickRequestFailed');

						console.error('Ошибка отправки:', xhr.status, xhr.responseText);
					}
			    });
			}

			function lead_grabber_form(form_serialized) {
				var main_modal = $('#modal-main');
				$.ajax({
					url: "/local/ajax/modal/one-click-buying.php",
					type: "POST",
					beforeSend: function () {
					},
					data: form_serialized,
					success: function (data) {

						if(site_dir == '/ru/'){
							main_modal.find(".modal-dialog").load("/local/ajax" + site_dir +"modal/lead-grabber-thx.php", function() {
								main_modal.modal('show');
							});
						}else{
							main_modal.find(".modal-dialog").load("/local/ajax/modal/lead-grabber-thx.php", function() {
								main_modal.modal('show');
							});
						}



						var time_now = Math.round(new Date().getTime()/1000);

						var date_cookie = new Date;
						date_cookie.setFullYear(new Date().getFullYear() + 1);

						setCookie('second_lid_grab_time', time_now, {expires: date_cookie, path: "/"});


						setTimeout(function () {
							main_modal.modal('hide');
						}, 10000);
					}
				});
			}

			// $('#one-click-buying-form').formValidation().on('submit', function (e) {
			//     e.preventDefault();
			//     if (!$(this).find('.input-holder').hasClass('error')) {
			//         var form_serialized = $(this).serialize();
			//         console.log('fffff');
			// 		$('#one-click-buying-form').find(".submit-btn").attr('disabled', 'disabled');
			//         one_click_form(form_serialized);
			//     }
			// });

			$('#lead-grabber-form').formValidation().on('submit', function (e) {
				e.preventDefault();
				if (!$(this).find('.input-holder').hasClass('error')) {
					var form_serialized = $(this).serialize();
					lead_grabber_form(form_serialized);
				}
			});

			// review_click_form review page thx
			function review_click_form(form_serialized) {
				var main_modal = $('#modal-main');
			    $.ajax({
			        url: "/local/ajax/modal/review.php",
			        type: "POST",
			        beforeSend: function () {
			        },
			        data: form_serialized,
			        success: function (data) {
                        if(site_dir == '/ru/'){
                            main_modal.find(".modal-dialog").load("/local/ajax" + site_dir +"modal/review-thx.php", function() {
                                main_modal.modal('show');
                            });
                        }else{
                            main_modal.find(".modal-dialog").load("/local/ajax/modal/review-thx.php", function() {
                                main_modal.modal('show');
                            });
                        }


			            setTimeout(function () {
			                main_modal.modal('hide');
			            }, 3000);
				    }
			    });
			}

			$('#review-form').formValidation().on('submit', function (e) {
			    e.preventDefault();

			    if (!$(this).find('.input-holder').hasClass('error')) {
			        var form_serialized = $(this).serialize();
			        review_click_form(form_serialized);
			    }
			});
		})
	})
}

function centerModal(modalBox) {
	if (modalBox === undefined) {
        modalBox = $('#modal-main');
    }

    var wrapper = $('body'),
    	modalDialog = modalBox.find('.modal-dialog'),
    	widthMain = wrapper.outerWidth(),
    	widthModal = modalDialog.find('.modal-body').outerWidth(),
    	centerDistance = (widthMain - widthModal) / 2,
    	centerVertical = ($(window).outerHeight() - modalDialog.outerHeight())/2;

	modalDialog.css('margin-left', centerDistance + 'px');

	if (centerVertical>0) {
		modalDialog.css('margin-top', centerVertical + 'px');
	} else {
		modalDialog.css('margin-top', '0');
	}

	$(window).resize(function() {
		var modalDialog = modalBox.find('.modal-dialog'),
			widthMain = wrapper.outerWidth(),
			widthModal = modalDialog.find('.modal-body').outerWidth(),
			centerDistance = (widthMain - widthModal) / 2;

		modalDialog.css('margin-left', centerDistance + 'px');

	});
}

////////////////////// Анимация Footer //////////////////////////////

$(window).scroll(function() {
	if ($(window).width() > 991){
		if($('footer:not(.visible)').length)
			if (  ( $(window).scrollTop() + $(window).height() ) >=  $('footer:not(.visible)').offset().top)   {
				  $('footer:not(.visible)').addClass('visible');

				    // var x,
				    // 	walk = myScriptData.directory_uri + "/assets/image/walk/";
					//
					// for (var i = 1; i <= 12; i++) {
					//     setTimeout(function(x) {
					//      return function() {
					//       $(".footer-walk img").attr("src" , walk + x + ".png");
					//      };
					//     }(i), 1000*i);
					// }
			}
		}
	if (bugMove()) {
		$(".new-books-slider").addClass("anim-bug");
	}
	if (girlMove()) {
		$(".blog-items").addClass("anim-img");
	}
});

///////////////////////////////////////////////////////////////

// popup add to favorites
jQuery(function($){
	$(document).mouseup(function (e){ // click on document
		var div = $(".popup-window-with-titlebar"); // element
		if (!div.is(e.target) // if click not element
		    && div.has(e.target).length === 0) { // if click not element child
			div.hide();
			$(".popup-window-overlay").hide();
			$('body').css('overflow' , "");
		}
	});
});

// animation after scroll main page
function bugMove() {
	if($('*').is(".new-books-slider")){
	var $block2 = $('.new-books-slider');
	var windowBottom = $(window).scrollTop() + $(window).height();
	var block2Bottom = $block2.offset().top + $('.slick-slider').height();
	return windowBottom >= block2Bottom;
	}
}

function girlMove() {
	if($('*').is(".blog-section")){
	var $blockNew = $('.blog-section');
	var windowBottom = $(window).scrollTop() + $(window).height();
	var blockNewBottom = $blockNew.offset().top + $('.blog-section .blog-items').height();
	return windowBottom >= blockNewBottom;
	}
}

function addFavorite(id)
{
	var paramID = id;
	$.ajax({
		url:     '/local/ajax/modal/favorit.php', // URL отправки запроса
		type:     "POST",
		dataType: "json",
		data: {id:paramID, type:'favorit'},
		success: function(response) { // Если Данные отправлены успешно
			var result =response;
			console.log(result);
			if(result == 1){ // Ели всё чётко, то выполняем действи, которые показывают, что данные отправлены :)
				$('#favorite_'+paramID).addClass('disabled');
				console.log($('#favorite_'+paramID));
				console.log(paramID);
				var wishCount = parseInt($('.bx-basket-block .favorites-holder .bubble').text()) + 1;
				$('.bx-basket-block .favorites-holder .bubble').text(wishCount); // Визуальо меняем количесво у иконки
			}
			if(result == 2){
				$('#favorite_'+paramID).removeClass('disabled');
				var wishCount = parseInt($('.bx-basket-block .favorites-holder .bubble').text()) + 1;
				$('.bx-basket-block .favorites-holder .bubble').text(wishCount); // Визуально меняем количество у иконки
			}
		},
		error: function(jqXHR, textStatus, errorThrown){ // Если ошибка, то выкладывем печаль в консоль
			console.log('Error: '+ errorThrown);
		}
	});
}




	let inlaked = document.querySelector('.inlaked')

	if(inlaked) {
		inlaked.addEventListener("click", function(e) {
			e.preventDefault()
		});
	}


	// filters\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\\

	$(document).on('click', '.filter-alphabet li', function (e) {
		e.preventDefault();
	
		var item = $(this).data('l'),
			str;
	
		$(this).addClass("active").siblings().removeClass("active");
	
	
		$('.filter-authors li').each(function () {
			str = $(this).data('m');
	
			if(str.indexOf(item) + 1 == 0) {
				if (item == 'all') {
					$(this).addClass("active");
				} else {
					$(this).removeClass("active");
				}
			} else {
			   $(this).addClass("active");
			}
		 });
	});



//////////////////////////////////////////////////////
function checkDelivery() {
    const deliveryMethods = document.getElementsByName('delivery');
    const checkoutBtn = document.getElementById('checkout-btn');
    const warningMsg = document.getElementById('warning-msg');
    const addressInput = document.getElementById('user-address');
    const addressDetails = document.getElementById('address-details');

    let isMethodSelected = false;
    let selectedValue = "";

    // 1. Проверяем, выбран ли хоть один Radio Button
    for (const method of deliveryMethods) {
        if (method.checked) {
            isMethodSelected = true;
            selectedValue = method.value;
            break;
        }
    }

    // Показываем поле ввода адреса, если метод выбран
    if (isMethodSelected) {
        addressDetails.style.display = "block";
    }

    // 2. Условие разблокировки: выбран метод И введен адрес (текст)
    if (isMethodSelected && addressInput.value.length > 3) {
        checkoutBtn.disabled = false;
        checkoutBtn.style.backgroundColor = "#ff5722"; // Оранжевый как на скрине
        checkoutBtn.style.cursor = "pointer";
        warningMsg.style.display = "none";
    } else {
        // Если что-то не заполнено — блокируем обратно
        checkoutBtn.disabled = true;
        checkoutBtn.style.backgroundColor = "grey";
        checkoutBtn.style.cursor = "not-allowed";
        warningMsg.style.display = "block";
    }
}
//////////////////// CARD PAGE /////////////////////////////////
function initFreeShippingProgress($) {
	let request = null;
	let timer = null;

	function updateFreeShippingProgress() {
		clearTimeout(timer);

		timer = setTimeout(function () {
			const $block = $('#cart-free-shipping-message');
			const url = $block.attr('data-url');

			if (!$block.length || !url) {
				return;
			}

			if (request) {
				request.abort();
			}

			request = $.ajax({
				url: url,
				type: 'POST',
				dataType: 'json'
			})
				.done(function (response) {
					if (response.success && response.data) {
						$('#cart-free-shipping-message')
							.html(response.data.html);
					}
				})
				.fail(function (xhr, status) {
					if (status !== 'abort') {
						console.error(
							'Ошибка обновления бесплатной доставки:',
							xhr.status,
							xhr.responseText
						);
					}
				});
		}, 100);
	}

	$(document.body)
		.off('.freeShippingProgress')
		.on(
			[
				'updated_wc_div.freeShippingProgress',
				'updated_cart_totals.freeShippingProgress',
				'removed_from_cart.freeShippingProgress',
				'applied_coupon.freeShippingProgress',
				'removed_coupon.freeShippingProgress'
			].join(' '),
			updateFreeShippingProgress
		);

	updateFreeShippingProgress();
}

jQuery(function ($) {
	initFreeShippingProgress($);
});

function initCartQuantity($) {
	let timer;

	$(document.body).on(
		'click.cartQuantity',
		'.woocommerce-cart-form .cart-qty-minus, .woocommerce-cart-form .cart-qty-plus',
		function () {
			const $input = $(this).closest('.quantity').find('input.qty');

			if (!$input.length || $input.prop('disabled') || $input.prop('readonly')) {
				return;
			}

			const input = $input[0];
			const previous = input.value;

			if ($(this).hasClass('cart-qty-plus')) {
				input.stepUp();
			} else {
				input.stepDown();
			}

			if (input.value !== previous) {
				$input.trigger('change');
			}
		}
	);

	$(document.body).on(
		'change.cartQuantity',
		'.woocommerce-cart-form input.qty',
		function () {
			clearTimeout(timer);

			timer = setTimeout(function () {
				$('.woocommerce-cart-form [name="update_cart"]')
					.prop('disabled', false)
					.trigger('click');
			}, 400);
		}
	);
}

jQuery(function ($) {
	initCartQuantity($);
});

jQuery(function ($) {
	$(document.body).on(
		'focus',
		'.cart-promo-form__input:not([readonly])',
		function () {
			$(this).attr('placeholder', 'Введіть промо-код');
		}
	);

	$(document.body).on(
		'blur',
		'.cart-promo-form__input:not([readonly])',
		function () {
			if (!$(this).val().trim()) {
				$(this).attr('placeholder', 'Маєте промо-код?');
			}
		}
	);
});

jQuery(function ($) {
	const media = window.matchMedia('(max-width: 1200px)');

	function moveCartRecommendations() {
		const $layout = $('.anyweb-cart-layout').first();
		const $main = $layout.children('.anyweb-cart-main');
		const $slider = $layout.find('.anyweb-cart-recommendations').first();

		if (!$slider.length) {
			return;
		}

		const $destination = media.matches ? $layout : $main;

		if ($slider.parent()[0] !== $destination[0]) {
			$slider.appendTo($destination);

			// Пересчитываем ширину после перемещения.
			$slider.find('.slick-initialized').each(function () {
				$(this).slick('setPosition');
			});
		}
	}

	media.addEventListener('change', moveCartRecommendations);

	$(document.body).on('updated_wc_div', moveCartRecommendations);

	moveCartRecommendations();
});

jQuery(function ($) {
	// console.log('Проверка рекомендаций подключена');

	function updateCartRecommendations() {
		const $state = $('.js-cart-recommendations-state').first();
		const $slider = $('.anyweb-cart-recommendations');

		if (!$state.length) {
			// console.warn('Не найден .js-cart-recommendations-state');
			return;
		}

		if (!$slider.length) {
			// console.warn('Не найден .anyweb-cart-recommendations');
			return;
		}

		const total = Number($state.attr('data-total'));

		if (!Number.isFinite(total)) {
			// console.warn('Некорректная сумма:', $state.attr('data-total'));
			return;
		}

		const shouldHide = total > 1000;

		$slider.toggleClass('is-hidden-by-total', shouldHide);

		// console.log('Сумма:', total, 'Слайдер скрыт:', shouldHide);

		if (!shouldHide && typeof $.fn.slick === 'function') {
			$slider.find('.slick-initialized').slick('setPosition');
		}
	}

	$(document.body)
		.off('.cartRecommendationsVisibility')
		.on(
			'updated_wc_div.cartRecommendationsVisibility ' +
			'updated_cart_totals.cartRecommendationsVisibility',
			updateCartRecommendations
		);

	updateCartRecommendations();
});

jQuery(function ($) {
	const formSelector = '#one-click-buying-form';

	const phoneSelector = [
		formSelector + ' input.phone-field__input',
		formSelector + ' input[type="tel"]',
		formSelector + ' input[name="phone"]:not([type="hidden"])'
	].join(', ');

	$(document).on('input.oneClickPhoneLimit', phoneSelector, function () {
		let digits = this.value.replace(/\D/g, '');

		// Поддерживаем вставку полного украинского номера.
		if (digits.startsWith('380')) {
			digits = digits.slice(3);
		} else if (digits.startsWith('0')) {
			digits = digits.slice(1);
		}

		this.value = digits.slice(0, 9);
	});

	function validatePhone(form, showError = false) {
		const $form = $(form);

		// Находим видимое поле телефона.
		const $phone = $form.find(
			'input.phone-field__input, input[type="tel"], input[name="phone"]:not([type="hidden"])'
		).first();

		if (!$phone.length) {
			console.warn('Поле телефона не найдено');
			return false;
		}

		const $holder = $phone.closest('.input-holder');
		let $error = $holder.find('.phone-error');

		// Создаём сообщение, если его ещё нет.
		if (!$error.length) {
			$error = $('<span>', {
				class: 'phone-error',
				text: ' в невірному форматі',
				hidden: true
			});

			$holder.find('label').first().append($error);
		}

		let digits = String($phone.val() || '').replace(/\D/g, '');

		// Поддерживаем ввод полного номера и номера без префикса.
		if (digits.length === 12 && digits.startsWith('380')) {
			digits = digits.slice(3);
		} else if (digits.length === 10 && digits.startsWith('0')) {
			digits = digits.slice(1);
		}

		const valid = /^[0-9]{9}$/.test(digits);
		const show = showError && !valid;

		$holder.toggleClass('has-phone-error', show);
		$error.prop('hidden', !show);
		$phone.attr('aria-invalid', String(show));

		$form.find('.phone-field__value')
			.val(valid ? '+380' + digits : '');

		const hasErrors =
			(showError && !valid) ||
			$form.find('.input-holder.error').length > 0;

		$form.find('.submit-btn, button[type="submit"], input[type="submit"]')
			.prop(
				'disabled',
				hasErrors || Boolean($form.data('sending'))
			);

		return valid;
	}

	function prepareForm() {
		$(formSelector).each(function () {
			// Ошибки показываем своими стилями вместо браузерной подсказки.
			this.noValidate = true;

			$(this).find(
				'input.phone-field__input, input[type="tel"], input[name="phone"]:not([type="hidden"])'
			).attr({
				inputmode: 'numeric',
				maxlength: 13
			});

			validatePhone(this, false);
		});
	}

	// Работает и для формы, загруженной в модальное окно через AJAX.
	$(document).on(
		'input.oneClickPhone change.oneClickPhone focusout.oneClickPhone',
		formSelector + ' input:not([type="hidden"]):not([type="submit"])',
		function (event) {
			const form = this.form;
			const $field = $(this);

			const isPhone = $field.is(
				'.phone-field__input, [type="tel"], [name="phone"]'
			);

			// Телефон считаем посещённым после выхода из него.
			if (isPhone && event.type === 'focusout') {
				$(form).data('phoneTouched', true);
			}

			setTimeout(function () {
				const showError =
					Boolean($(form).data('phoneTouched')) ||
					Boolean($(form).data('submitAttempted'));

				validatePhone(form, showError);
			}, 0);
		}
	);
	$(document).on('shown.bs.modal.oneClickPhone', prepareForm);

	// Сохраняем проверку остальных полей твоим плагином.
	$(formSelector).formValidation();

	$(document).on('submit.oneClickPhone', formSelector, function (e) {
		e.preventDefault();

		const $form = $(this);

		if ($form.data('sending')) {
			return;
		}

		$form.data('submitAttempted', true);

		if (!validatePhone(this, true)) {
			return;
		}

		if ($form.find('.input-holder.error').length) {
			return;
		}

		const fields = $form.serializeArray();
		const phone = $form.find('.phone-field__value').val();

		$form.data('sending', true);
		$form.find('.submit-btn').prop('disabled', true);

		$.ajax({
			url: soJsLet.ajaxurl,
			type: 'POST',
			data: {
				action: 'one_click_buying',
				nonce_code: soJsLet.nonce,
				filds: fields,

				// Для серверной проверки через $_POST['phone'].
				phone: phone
			}
		})
			.done(function (response) {
				let html;

				try {
					html = typeof response === 'string'
						? JSON.parse(response)
						: response;
				} catch (error) {
					console.error('Некорректный ответ сервера:', response);
					return;
				}

				// Твой текущий PHP возвращает HTML как JSON-строку.
				if (typeof html !== 'string') {
					console.error('Неожиданный ответ сервера:', html);
					return;
				}

				const $body = $form.closest('.modal-body');

				$body
					.html(html)
					.removeClass('modal-body--one-click')
					.addClass('modal-body--one-click-thx');

				setTimeout(function() {
					window.location.replace("/");
				}, 5000);
			})
			.fail(function (xhr) {
				if (xhr.status === 422) {
					const $holder = $form.find('.phone-holder');

					$holder.addClass('has-phone-error');
					$holder.find('.phone-error').prop('hidden', false);
				}

				console.error(
					'Ошибка отправки заказа:',
					xhr.status,
					xhr.responseJSON || xhr.responseText
				);
			})
			.always(function () {
				$form.data('sending', false);
				validatePhone($form[0], false);
			});
	});

	prepareForm();
});

