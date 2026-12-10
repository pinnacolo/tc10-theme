/**
 * Cookie consent for c10to (CookieConsent v3). Configuration and texts come from
 * inc/consent.php as window.tc10Consent.
 */
(function () {
	'use strict';

	var cfg = window.tc10Consent;
	var CC = window.CookieConsent;

	if (!cfg || !CC) {
		return;
	}

	var loaded = false;

	/** Starts the YouTube/Vimeo players that were waiting for consent. */
	function loadEmbeds() {
		document.querySelectorAll('iframe[data-consent-src]').forEach(function (frame) {
			frame.src = frame.getAttribute('data-consent-src');
			frame.removeAttribute('data-consent-src');
			var box = frame.closest('.media--embed');
			if (box) {
				box.classList.add('is-loaded');
			}
			loaded = true;
		});
	}

	function sync() {
		if (CC.acceptedCategory('media')) {
			loadEmbeds();
		}
	}

	CC.run({
		revision: cfg.revision,
		cookie: { name: 'cc_cookie', expiresAfterDays: 182, sameSite: 'Lax' },
		guiOptions: {
			consentModal: { layout: 'box wide', position: 'bottom center', equalWeightButtons: true, flipButtons: false },
			preferencesModal: { layout: 'box', equalWeightButtons: true, flipButtons: false }
		},
		disablePageInteraction: true,
		categories: cfg.categories,
		language: { default: 'site', translations: { site: cfg.texts } },
		onConsent: sync,
		// Strictly necessary: "Always active" in place of the locked switch.
		onModalReady: function (event) {
			if (event.modalName !== 'preferencesModal') {
				return;
			}
			event.modal.querySelectorAll('.section__toggle:disabled').forEach(function (input) {
				var wrapper = input.closest('.section__toggle-wrapper');
				if (wrapper && !wrapper.querySelector('.cc-always')) {
					var label = document.createElement('span');
					label.className = 'cc-always';
					label.textContent = cfg.alwaysActive;
					wrapper.appendChild(label);
				}
			});
		},
		onChange: function () {
			// Players already running cannot be stopped from setting cookies: reload without them.
			if (loaded && !CC.acceptedCategory('media')) {
				window.location.reload();
				return;
			}
			sync();
		}
	});

	// "Play video" on a blocked player: allow embedded videos, keeping the other choices.
	document.addEventListener('click', function (event) {
		var button = event.target.closest('[data-consent-accept]');
		if (!button) {
			return;
		}
		var accepted = CC.getUserPreferences().acceptedCategories || [];
		var category = button.getAttribute('data-consent-accept');
		if (accepted.indexOf(category) === -1) {
			accepted.push(category);
		}
		CC.acceptCategory(accepted);
		CC.hide();
		sync();
	});
})();
