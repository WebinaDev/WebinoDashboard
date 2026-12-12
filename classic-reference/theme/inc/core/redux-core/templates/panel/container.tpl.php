<?php

/**
 * The template for the main panel container.
 * Override this template by specifying the path where it is stored (templates_path) in your Redux config.
 *
 * @author      Redux Framework
 * @package     ReduxFramework/Templates
 * @version:    4.4.4
 */

$expanded = ($this->parent->args['open_expanded']) ? ' fully-expanded' : (! empty($this->parent->args['class']) ? ' ' . esc_attr($this->parent->args['class']) : '');
$nonce    = wp_create_nonce('redux_ajax_nonce' . $this->parent->args['opt_name']);
$actionn  = ('network' === $this->parent->args['database'] && $this->parent->args['network_admin'] && is_network_admin() ? './edit.php?action=redux_' . $this->parent->args['opt_name'] : './options.php');

// Last tab?
$this->parent->options['last_tab'] = (isset($_GET['tab']) && ! isset($this->parent->transients['last_save_mode'])) ? sanitize_text_field(wp_unslash($_GET['tab'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification

?>

<style>
	body {
		scroll-behavior: smooth !important;
	}

	a {
		text-decoration: none;
		color: #212341;
	}

	.ishop-hub-wrapper {
		background-color: #fff;
		border-radius: 25px;
		font-family: yekanbakh !important;
		margin-bottom: 35px;
		position: relative;
	}

	.container-ring-effect {
		position: absolute;
		width: 300px;
		height: 300px;
		overflow: visible;
		top: 50%;
		right: 50%;
		transform: translate(50%, -50%);
		z-index: -1;
		opacity: 0.4;
	}

	.ring-effect {
		position: absolute;
		top: 50%;
		left: 50%;
		transform: translate(-50%, -50%);
		border-radius: 50%;
		border: 2px solid rgba(240, 64, 85, 0.3);
		background: radial-gradient(circle,
				rgba(240, 64, 85, 0.15) 0%,
				transparent 70%);
		animation: wave 4s infinite ease-in-out;
	}

	.ring-effect:nth-child(1) {
		width: 280px;
		height: 280px;
		animation-delay: 0s;
	}

	.ring-effect:nth-child(2) {
		width: 230px;
		height: 230px;
		animation-delay: 0.5s;
	}

	.ring-effect:nth-child(3) {
		width: 180px;
		height: 180px;
		animation-delay: 1s;
	}

	.ring-effect:nth-child(4) {
		width: 130px;
		height: 130px;
		animation-delay: 1.5s;
	}

	.ring-effect:nth-child(5) {
		width: 80px;
		height: 80px;
		animation-delay: 2s;
	}

	@keyframes wave {

		0%,
		100% {
			transform: translate(-50%, -50%) scale(1);
			opacity: 0.4;
		}

		50% {
			transform: translate(-50%, -50%) scale(1.1);
			opacity: 0.8;
		}
	}

	.header-content {
		display: flex;
		justify-content: space-between;
		border-bottom: 1px solid #e7e7e7;
		padding: 30px 37px 40px 20px;
		overflow: hidden;
	}

	.header-content-main {
		display: flex;
		align-items: center;
		gap: 50px;
	}

	.header-content-link-display {
		display: flex;
		gap: 15px;
		align-items: flex-end;
	}

	.header-content-link-display div a {
		display: flex;
		align-items: center;
		justify-content: center;
		border: 1px #e3e3e3;
		border-style: solid;
		border-radius: 13px;
		width: 175px;
		height: 49px;
		font-size: 13px;
		font-weight: 600;
		box-shadow: 0px 2px 0px 0px rgba(0, 0, 0, 0.11);
	}

	@keyframes smoothShadowPulse {
		0% {
			box-shadow: 0 0 6px rgba(255, 204, 2, 0.25);
		}

		50% {
			box-shadow: 0 0 14px rgba(255, 204, 2, 0.55);
		}

		100% {
			box-shadow: 0 0 6px rgba(255, 204, 2, 0.25);
		}
	}


	.header-content-link-display div a.special-faq {
		border: none;
		box-shadow: 0px 2px 0px 0px rgba(255, 204, 2, 0.11);
		color: #312700;
		background: #ffcc02;
		animation: smoothShadowPulse 1.8s ease-in-out infinite;
	}

	.header-content-link-display div a.special-faq:hover {
		animation-play-state: paused;
	}

	.header-update-news {
		display: flex;
		flex-direction: column;
		margin-right: -20px;
		gap: 10px;
	}

	.header-information {
		display: flex;
		flex-direction: column;
		justify-content: flex-end;
		align-items: center;
		gap: 10px;
	}

	.header-information-title {
		font-size: 32px;
		line-height: 32px;
		font-weight: 900;
	}

	.header-information-text {
		font-size: 11px;
		line-height: 11px;
		font-weight: 500;
	}

	.header-content-main-title {
		display: flex;
		align-items: center;
		gap: 10px;
		position: relative;
		z-index: 10;
	}

	.header-content-main-title-logo {
		display: flex;
		position: relative;
		z-index: -1;
	}

	.header-content-main-title-logo img {
		width: 60px;
		height: auto;
	}

	.header-update-news-icon {
		display: flex;
	}

	.header-update-news-text {
		font-size: 13px;
		font-weight: 600;
	}

	.main-content {
		display: flex;
		position: relative;
		padding: 0 0 0 20px;
	}

	.main-content-button {
		width: 15%;
		border-left: 1px solid #e7e7e7;
	}

	.main-content-button-class {
		padding: 14px 0px;
		border-bottom: 1px solid #e7e7e7;
		padding-right: 10px;
	}

	.main-content-button-class a {
		font-size: 14px;
		font-weight: 600;
	}

	.main-content-body {
		display: flex;
		flex-direction: column;
		width: 100%;
	}

	.main-content-body-tools-fast-title {
		font-size: 20px;
		font-weight: 700;
		padding-bottom: 25px;
	}

	.main-content-body-tools-fast {
		width: 50%;
	}

	.main-content-body-tools-button {
		display: grid;
		grid-template-columns: 1fr 1fr 1fr;
		gap: 15px;
		border-left: 1px solid #e7e7e7;
		padding-left: 35px;
	}

	.main-content-body-tools-button a {
		display: flex;
		align-items: center;
		justify-content: center;
		border: 1px #e3e3e3;
		border-style: solid;
		border-radius: 13px;
		font-size: 13px;
		font-weight: 600;
		padding: 10px 0;
		box-shadow: 0px 2px 0px 0px rgba(0, 0, 0, 0.11);
	}

	.main-content-body-tools-normal {
		width: 50%;
		margin-right: 43px;
	}

	.main-content-body-tools {
		display: flex;
		border-bottom: 1px solid #e7e7e7;
		padding-bottom: 44px;
	}

	.main-content-body-tools-normal {
		width: 50%;
	}

	.main-content-body-tools-button-normal {
		display: grid;
		grid-template-columns: 1fr 1fr 1fr;
		gap: 15px;
	}

	.main-content-body-tools-button-normal a {
		display: flex;
		align-items: center;
		justify-content: center;
		border: 1px #e3e3e3;
		border-style: solid;
		border-radius: 13px;
		font-size: 13px;
		font-weight: 600;
		padding: 10px 0;
		box-shadow: 0px 2px 0px 0px rgba(0, 0, 0, 0.11);
	}

	.main-content-body-news-one {
		font-size: 20px;
		font-weight: 700;
		display: flex;
		flex-direction: column;
		gap: 10px;
		border-radius: 30px;
		background: #f4f4f4;
		width: calc(50% - 80px);
		padding: 35px 30px 15px 30px;
	}

	.main-content-body-news {
		display: flex;
		gap: 40px;
		margin-top: 30px;
	}

	.main-content-body-news-one div ul {
		display: flex;
		flex-direction: column;
		gap: 15px;
		padding-right: 14px;
	}

	.main-content-body-news-one ul li {
		font-size: 13px;
		font-weight: 600;
		margin-bottom: 12px;
	}


	.main-content-body-news-two {
		font-size: 20px;
		font-weight: 700;
		display: flex;
		flex-direction: column;
		gap: 10px;
		border-radius: 30px;
		background: #17C76F;
		width: calc(50% - 80px);
		padding: 35px 30px 15px 30px;
		color: #fff;
	}

	.main-content-body-news-two div ul {
		display: flex;
		flex-direction: column;
		gap: 15px;
		padding-right: 14px;
	}

	.main-content-body-news-two ul li {
		font-size: 13px;
		font-weight: 600;
		margin-bottom: 12px;
	}

	.main-content-body-products {
		font-size: 20px;
		font-weight: 700;
		display: flex;
		flex-direction: column;
		gap: 10px;
		border-radius: 30px;
		background: #f4f4f4;
		width: calc(100% - 60px);
		padding: 35px 30px 30px 30px;
		margin-top: 30px;
	}

	.main-content-body-products-list {
		display: flex;
		flex-wrap: wrap;
		gap: 20px;
		padding-top: 20px;
	}

	.main-content-body-products .ishop-products-loading {
		font-size: 13px;
		font-weight: 600;
	}

	.header-content-main-version-title {
		color: #000;
		font-size: 12px;
		font-weight: 600;
		display: flex;
		justify-content: center;
		margin-bottom: -5px;
	}

	.header-content-main-version-text {
		font-size: 28px;
		line-height: 28px;
		font-weight: 700;
		color: #000;
		display: flex;
		justify-content: flex-start;
	}

	.header-content-main-version {
		display: flex;
		flex-direction: column;
		margin-bottom: -8px;
		border-left: 1px #E7E7E7 solid;
		padding-left: 31px;
		gap: 10px;
	}

	.header-update-news-first-part {
		display: flex;
		gap: 4px;
		align-items: center;
		margin-bottom: -4px;
	}

	.header-update-news-first-part-title {
		font-size: 12px;
		line-height: 12px;
		font-weight: 600;
		color: #000;
	}

	.header-update-news-seconde-part-update-version-text {
		padding: 8px 0px 2px;
		border-radius: 6px;
		display: flex;
		justify-content: center;
		align-items: end;
		background: #1AE17E;
		font-size: 28px;
		font-weight: 700;
		color: #FFF;
		width: 66px;
	}

	.header-update-news-seconde-part-update-version-link {
		display: flex;
		align-items: center;
		justify-content: center;
		border: 1px #e3e3e3;
		border-style: solid;
		border-radius: 7px;
		font-size: 12px;
		width: 70px;
		font-weight: 600;
		padding: 4px 0;
		box-shadow: 0px 2px 0px 0px rgba(0, 0, 0, 0.11);
	}

	.header-update-news-seconde-part {
		display: flex;
		gap: 4px;
	}

	.header-update-news-first-part-svg svg {
		vertical-align: middle;
	}

	.redux-sidebr {
		transition: all 0.3s ease;
		opacity: 1;
		transform: translateX(0);
		visibility: visible;
	}

	.redux-sidebr.sidebar-hidden {
		opacity: 0;
		transform: translateX(100%);
		visibility: hidden;
		pointer-events: none;
	}

	.redux-sidebr.sidebar-visible {
		opacity: 1;
		transform: translateX(0);
		visibility: visible;
		pointer-events: auto;
	}

	.redux-sidebr.sidebar-hidden-display {
		display: none !important;
	}
</style>

<?php
$ishop_hub_section_map = array();
if (! empty($this->parent->sections) && is_array($this->parent->sections)) {
	foreach ($this->parent->sections as $ishop_hub_section_key => $ishop_hub_section) {
		if (is_array($ishop_hub_section) && ! empty($ishop_hub_section['id'])) {
			$ishop_hub_section_map[(string) $ishop_hub_section['id']] = (string) $ishop_hub_section_key;
		}
	}
}
?>
<?php
/*
 * Legacy hub links used Redux's numeric section index (?tab=14). Those numbers are frozen here as
 * they were up to theme 3.0.2 so old links (docs, notices, bookmarks) keep opening the same section.
 * Never edit or extend this list: new links must use the section id (?tab=ishop-options-sms-section).
 */
$ishop_hub_legacy_tabs = array(
	'1'  => 'ishop-options-dashboard-section',
	'2'  => 'ishop-options-general-section',
	'3'  => 'ishop-options-header-section',
	'4'  => 'ishop-options-footer-section',
	'5'  => 'ai_settings',
	'6'  => 'ishop-options-woocommerce-section',
	'7'  => 'ishop-options-map-section',
	'8'  => 'ishop-options-club-section',
	'9'  => 'billing_form_management',
	'10' => 'ishop-options-invoice-section',
	'11' => 'ishop-options-archive-section',
	'12' => 'ishop-options-optimize-section',
	'13' => 'ishop-options-colors-section',
	'14' => 'ishop-options-sms-section',
	'15' => 'ishop-options-woosms-section',
	'16' => 'ishop-payment-gateways-section',
	'17' => 'ishop-options-security-section',
	'18' => 'ishop-options-advance-section',
	'19' => 'ishop-options-whitelabel-section',
	'20' => 'ishop-options-info-section',
	'21' => 'import/export',
);
?>
<script>
	/*
	 * Stable hub deep links. ?tab=<section-id> (and legacy ?tab=<old number>) is resolved to the
	 * current Redux index internally. The browser URL keeps the stable section id.
	 */
	window.ishopHubSections = <?php echo wp_json_encode($ishop_hub_section_map); ?>;
	window.ishopHubLegacyTabs = <?php echo wp_json_encode($ishop_hub_legacy_tabs); ?>;
	window.ishopHubReduxTab = function(value) {
		var tab = String(value || '').split('&')[0];
		try { tab = decodeURIComponent(tab); } catch (e) {}
		var section = /^\d+$/.test(tab) ? window.ishopHubLegacyTabs[tab] : tab;
		return section && Object.prototype.hasOwnProperty.call(window.ishopHubSections, section)
			? window.ishopHubSections[section] : tab;
	};
	(function() {
		try {
			var params = new URLSearchParams(window.location.search);
			var tab = params.get('tab');
			var has = Object.prototype.hasOwnProperty;
			if (!tab) {
				return;
			}
			var sectionId = /^\d+$/.test(tab) ? (window.ishopHubLegacyTabs[tab] || '') : tab;
			if (sectionId && has.call(window.ishopHubSections, sectionId)) {
				window.ishopHubRequestedSection = sectionId;
				params.set('tab', sectionId);
				window.history.replaceState(window.history.state, '', window.location.pathname + '?' + params.toString() + window.location.hash);
			}
		} catch (e) {}
	})();
</script>

<div
	class="redux-container<?php echo esc_attr($expanded); ?>">

	<form
		method="post"
		action="<?php echo esc_attr($actionn); ?>"
		data-nonce="<?php echo esc_attr($nonce); ?>"
		enctype="multipart/form-data"
		class="redux-form-wrapper"
		id="redux-form-wrapper"
		data-opt-name="<?php echo esc_attr($this->parent->args['opt_name']); ?>">
		<input
			type="hidden" id="redux-compiler-hook"
			name="<?php echo esc_attr($this->parent->args['opt_name']); ?>[compiler]"
			value="" />
		<input
			type="hidden" id="currentSection"
			name="<?php echo esc_attr($this->parent->args['opt_name']); ?>[redux-section]"
			value="" />
		<?php if (! empty($this->parent->options_class->no_panel)) { ?>
			<input
				type="hidden"
				name="<?php echo esc_attr($this->parent->args['opt_name']); ?>[redux-no_panel]"
				value="<?php echo esc_attr(implode('|', $this->parent->options_class->no_panel)); ?>" />
		<?php } ?>
		<?php $this->init_settings_fields();
		?>
		<input
			type="hidden" id="last_tab"
			name="<?php echo esc_attr($this->parent->args['opt_name']); ?>[last_tab]"
			value="<?php echo esc_attr($this->parent->options['last_tab']); ?>" />
		<?php $this->get_template('content.tpl.php'); ?>
	</form>
</div>

<script>
	jQuery(function($) {
		let currentVersion = <?php echo wp_json_encode(ishop_version); ?>;

		function compareVersions(v1, v2) {
			let v1Parts = v1.split('.').map(Number);
			let v2Parts = v2.split('.').map(Number);

			const maxLength = Math.max(v1Parts.length, v2Parts.length);

			for (let i = 0; i < maxLength; i++) {
				const v1Part = v1Parts[i] || 0;
				const v2Part = v2Parts[i] || 0;

				if (v1Part > v2Part) {
					return 1;
				}
				if (v1Part < v2Part) {
					return -1;
				}
			}

			return 0;
		}

		function normalizeItems(items) {
			if (Array.isArray(items)) {
				return items;
			}

			if (items === undefined || items === null || items === '') {
				return [];
			}

			return [items];
		}

		function appendItemsToList(items, listSelector, emptyMessage) {
			var normalizedItems = normalizeItems(items);
			var $list = $(listSelector).empty();

			if (!normalizedItems.length) {
				$list.append($('<li class="ishop-dashboard-empty-state"></li>').text(emptyMessage));
				return;
			}

			normalizedItems.forEach(function(item) {
				$list.append('<li>' + item + '</li>');
			});
		}

		function appendsidebrToTabs(items, listSelector) {
			$(listSelector).html('');
			normalizeItems(items).forEach(function(item) {
				$(listSelector).append(item);
			});

			if (listSelector == '#tabs-sidebr') {
				const current_sms_sidebr_ad = $('#sms_api_type-select').val();
				$('.ishop-sidebr--smsad-container').removeClass('ishop-sidebr--smsad-container--active');
				$('#sidebr-smsad-template-' + current_sms_sidebr_ad).addClass('ishop-sidebr--smsad-container--active');

				$('#sms_api_type-select').change(function() {
					const current_sms_sidebr_ad = $('#sms_api_type-select').val();
					$('.ishop-sidebr--smsad-container').removeClass('ishop-sidebr--smsad-container--active');
					$('#sidebr-smsad-template-' + current_sms_sidebr_ad).addClass('ishop-sidebr--smsad-container--active');
				})
			}
		}

		var showSidebarOnTabs = [];
		var notificationModalLastFocus = null;
		var notificationModalTitles = {
			notification: 'اطلاعیه‌های جدید',
			update: 'در نسخه بعدی چه خبر است؟'
		};

		function openNotificationModal(panelName, triggerElement) {
			var $modal = $('#ishop-dashboard-notification-modal');

			if (!$modal.length || !notificationModalTitles[panelName]) {
				return;
			}

			notificationModalLastFocus = triggerElement;
			$modal.find('[data-ishop-notification-panel]').attr('hidden', true);
			$modal.find('[data-ishop-notification-panel="' + panelName + '"]').removeAttr('hidden');
			$('#ishop-dashboard-modal-title').text(notificationModalTitles[panelName]);
			$modal.removeAttr('hidden');
			$('body').addClass('ishop-dashboard-modal-open');
			$modal.find('.ishop-dashboard-modal__close').trigger('focus');
		}

		function closeNotificationModal() {
			var $modal = $('#ishop-dashboard-notification-modal');

			if ($modal.attr('hidden') !== undefined) {
				return;
			}

			$modal.attr('hidden', true);
			$('body').removeClass('ishop-dashboard-modal-open');

			if (notificationModalLastFocus) {
				$(notificationModalLastFocus).trigger('focus');
			}
		}

		/**
		 * Resolve a Redux tab key (numeric index, "<n>_section_group_li" id, or a section id) to the
		 * section's stable `id`. Sidebar columns are matched by this id, never by index, so
		 * reordering or adding hub sections cannot move them to the wrong tab.
		 */
		function sectionIdFromKey(key) {
			key = String(key === undefined || key === null ? '' : key).replace(/_section_group_li(_a)?$/, '');
			if (!key) {
				return '';
			}
			if (!/^\d+$/.test(key)) {
				return key;
			}
			return String($('#' + key + '_section_group_li').attr('data-section-id') || '');
		}

		function sidebarColumnsFor(sectionId) {
			return $('#tabs-sidebr .redux-sidebr--column').filter(function() {
				var sections = String($(this).attr('data-section') || '').split(/\s+/);
				return sections.indexOf(sectionId) !== -1;
			});
		}

		function toggleSidebar(tabId) {
			var sidebar = $('.redux-sidebr');
			var sectionId = sectionIdFromKey(tabId);

			$('.redux-sidebr--column-active').removeClass('redux-sidebr--column-active');

			if (sectionId && showSidebarOnTabs.includes(sectionId)) {
				sidebar.show();
				$('.redux-container .redux-main').css("width", "56%");
				sidebarColumnsFor(sectionId).addClass('redux-sidebr--column-active');
			} else {
				sidebar.hide();
				$('.redux-container .redux-main').css("width", "85%");
			}

			if (sectionId === 'ishop-options-dashboard-section') {
				$('.ishop-hub-sticky-actions').fadeOut("fast");
			} else {
				$('.ishop-hub-sticky-actions').fadeIn("fast");
			}
		}

		$(document).ready(function() {
			// Redux's own init may prefer last_tab/cookies over ?tab=; open a requested section id explicitly.
			if (window.ishopHubRequestedSection) {
				setTimeout(function() {
					var requested = window.ishopHubRequestedSection;
					var $requested = $('.redux-group-tab-link-li').filter(function() {
						return $(this).attr('data-section-id') === requested;
					});
					if ($requested.length && !$requested.hasClass('active')) {
						$requested.children('a').trigger('click');
					}
					try {
						var params = new URLSearchParams(window.location.search);
						params.set('tab', requested);
						window.history.replaceState({
							tab: requested
						}, '', window.location.pathname + '?' + params.toString() + window.location.hash);
					} catch (e) {}
				}, 0);
			}

			$(document).on('click', '[data-ishop-notification]', function() {
				openNotificationModal($(this).data('ishop-notification'), this);
			});

			$(document).on('click', '[data-ishop-modal-close]', closeNotificationModal);

			$(document).on('keydown', function(event) {
				var $modal = $('#ishop-dashboard-notification-modal');
				if (!$modal.length || $modal.attr('hidden') !== undefined) {
					return;
				}

				if (event.key === 'Escape') {
					event.preventDefault();
					closeNotificationModal();
					return;
				}

				if (event.key === 'Tab') {
					var $focusable = $modal.find('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])').filter(':visible');
					var first = $focusable.get(0);
					var last = $focusable.get($focusable.length - 1);

					if (event.shiftKey && document.activeElement === first) {
						event.preventDefault();
						$(last).trigger('focus');
					} else if (!event.shiftKey && document.activeElement === last) {
						event.preventDefault();
						$(first).trigger('focus');
					}
				}
			});

			$.ajax({
				type: 'post',
				url: "<?php echo admin_url('admin-ajax.php'); ?>",
				data: {
					action: 'ishop_hub_notice_handle',
				},
				success: function(notices) {
					if (typeof notices === 'string') {
						try {
							notices = JSON.parse(notices);
						} catch (error) {
							notices = {};
						}
					}

					if (!notices || typeof notices !== 'object') {
						notices = {};
					}

					var $importantNotice = $('#ishop-dashboard-important-notice');
					if ($importantNotice.length) {
						var importantNoticeContent = typeof notices.hubnotice === 'string' ? $.trim(notices.hubnotice) : '';
						var importantNoticeUrl = typeof notices.hubnoticeurl === 'string' ? $.trim(notices.hubnoticeurl) : '';
						var $importantNoticeContent = $importantNotice.find('.ishop-dashboard-important-notice__content').empty();

						if (importantNoticeContent) {
							if (importantNoticeUrl) {
								importantNoticeUrl = importantNoticeUrl.replace('DESTINATION_URL', <?php echo wp_json_encode(get_site_url()); ?>);
								$importantNoticeContent.append($('<a>').attr('href', importantNoticeUrl).html(importantNoticeContent));
							} else {
								$importantNoticeContent.html(importantNoticeContent);
							}
							$importantNotice.removeAttr('hidden');
						} else {
							$importantNotice.attr('hidden', true);
						}
					}

					appendItemsToList(notices.notification && notices.notification.item, '.ishop-dashboard-notification-list--notification', 'اطلاعیه‌ای برای نمایش وجود ندارد.');
					appendItemsToList(notices.update && notices.update.item, '.ishop-dashboard-notification-list--update', 'خبری برای نمایش وجود ندارد.');
					appendsidebrToTabs(notices.sidebr && notices.sidebr.item, '#tabs-sidebr');
					appendsidebrToTabs(notices.smsad && notices.smsad.item, '#sms-top-notice');

					if (notices.products && notices.products.item) {
						var productItems = Array.isArray(notices.products.item) ?
							notices.products.item : [notices.products.item];
						var $list = $('#ivahid-products .main-content-body-products-list');
						if ($list.length) {
							$list.html('');
							productItems.forEach(function(item) {
								$list.append(item);
							});
						}
					} else {
						$('#ivahid-products .main-content-body-products-list').html('<div class="ishop-products-loading">محصولی برای نمایش وجود ندارد.</div>');
					}

					// Sidebar columns declare their hub section(s) by stable id: data-section="ishop-options-sms-section".
					// Numeric redux-sidebr--column--N classes are kept in the feed only for older theme versions.
					showSidebarOnTabs = [];
					$('#tabs-sidebr .redux-sidebr--column[data-section]').each(function() {
						String($(this).attr('data-section') || '').split(/\s+/).forEach(function(sectionId) {
							if (sectionId && showSidebarOnTabs.indexOf(sectionId) === -1) {
								showSidebarOnTabs.push(sectionId);
							}
						});
					});

					toggleSidebar(String($('.redux-group-tab-link-li.active a').data('key')));

					var versionCheck = compareVersions(currentVersion, notices.version || currentVersion);
					if (versionCheck == 1) {
						$('.header-update-news').remove();
						$('.header-content-main').append('<div class="header-update-news"><div class="header-update-news-first-part"><span class="header-update-news-first-part-svg"><svg xmlns="http://www.w3.org/2000/svg" width="19"height="19" viewBox="0 0 19 19" fill="none"><circle cx="9.5" cy="9.5" r="9.5" fill="#1AE17E" fill-opacity="0.1" /><circle cx="9.5" cy="9.5" r="6.5" fill="#1AE17E" fill-opacity="0.2" /><circle cx="9.5" cy="9.5" r="3.5" fill="#1AE17E" /></svg></span><span class="header-update-news-first-part-title">قالب شما بروز است</span></div></div>');
					} else if (versionCheck == 0) {
						$('.header-update-news').remove();
						$('.header-content-main').append('<div class="header-update-news"><div class="header-update-news-first-part"><span class="header-update-news-first-part-svg"><svg xmlns="http://www.w3.org/2000/svg" width="19"height="19" viewBox="0 0 19 19" fill="none"><circle cx="9.5" cy="9.5" r="9.5" fill="#1AE17E" fill-opacity="0.1" /><circle cx="9.5" cy="9.5" r="6.5" fill="#1AE17E" fill-opacity="0.2" /><circle cx="9.5" cy="9.5" r="3.5" fill="#1AE17E" /></svg></span><span class="header-update-news-first-part-title">قالب شما بروز است</span></div></div>');
					} else {
						$('.header-update-news').remove();
						$('.header-content-main').append('<div class="header-update-news"><div class="header-update-news-first-part"><span class="header-update-news-first-part-svg"><svg xmlns="http://www.w3.org/2000/svg" width="19"height="19" viewBox="0 0 19 19" fill="none"><circle cx="9.5" cy="9.5" r="9.5" fill="#1AE17E" fill-opacity="0.1" /><circle cx="9.5" cy="9.5" r="6.5" fill="#1AE17E" fill-opacity="0.2" /><circle cx="9.5" cy="9.5" r="3.5" fill="#1AE17E" /></svg></span><span class="header-update-news-first-part-title">نسخه جدیدی از قالب در دسترس است</span></div><div class="header-update-news-seconde-part"><span class="header-update-news-seconde-part-update-version-text">' + notices.version + '</span><span class="header-update-news-seconde-part-update-version-link"><a href="https://www.rtl-theme.com/ishop-wordpress-theme/">بروزرسانی</a></span></div></div>');
					}
				},
				error: function(xhr, status, error) {
					$('#ishop-dashboard-important-notice').attr('hidden', true).find('.ishop-dashboard-important-notice__content').empty();
					appendItemsToList([], '.ishop-dashboard-notification-list--notification', 'دریافت اطلاعیه‌ها با خطا روبه‌رو شد.');
					appendItemsToList([], '.ishop-dashboard-notification-list--update', 'دریافت اخبار نسخه بعدی با خطا روبه‌رو شد.');
					$('#ivahid-products .main-content-body-products-list').html('<div class="ishop-products-loading">دریافت محصولات با خطا روبه‌رو شد.</div>');
					console.log('AJAX Error:', error);
				}
			});
		});

		$(document).on('click', '.redux-group-tab-link-li a', function(e) {
			var $link = $(this);
			var parentId = $link.closest('li').attr('id');

			if (parentId) {
				var tabName = sectionIdFromKey(parentId) || parentId.replace('_section_group_li', '');

				var newUrl = window.location.pathname + '?page=' +
					new URLSearchParams(window.location.search).get('page') +
					'&tab=' + encodeURIComponent(tabName);

				window.history.pushState({
					tab: tabName
				}, '', newUrl);
			}
		});

		$(document).on('redux-tab-changed', function(e, tabId) {
			toggleSidebar(tabId);
		});

		$(document).on('click', '.redux-group-tab-link-li', function() {
			var $this = $(this);
			var tabId = $this.attr('id');

			if (tabId) {
				var cleanTab = tabId.replace('_section_group_li', '');
				setTimeout(function() {
					toggleSidebar(cleanTab);
				}, 50);
			}
		});

		$(window).on('hashchange', function() {
			var hash = window.location.hash.substring(1);
			if (hash) {
				toggleSidebar(hash);
			}
		});

		const imageMap = {
			'kavenegar': '<?= theme_assets ?>/img/sms-kavenegar.png',
			'melipayamak': '<?= theme_assets ?>/img/sms-melipayamak.png',
			'farazsms': '<?= theme_assets ?>/img/sms-farazsms.png',
			'payamresan': '<?= theme_assets ?>/img/sms-payamresan.png',
			'rahpayam': '<?= theme_assets ?>/img/sms-rahpayam.png',
			'custom': '<?= theme_assets ?>/img/sms-default.png',
			'ippanel': '<?= theme_assets ?>/img/sms-default.png',
			'smsir': '<?= theme_assets ?>/img/sms-smsir.png',
			'modirpayam': '<?= theme_assets ?>/img/sms-modirpayam.png',
			'sibsms': '<?= theme_assets ?>/img/sms-sibsms.png',
			'behinpayam': '<?= theme_assets ?>/img/sms-behinpayam.png',
			'parsgreen': '<?= theme_assets ?>/img/sms-parsgreen.png',
		};

		function formatOption(opt) {
			if (!opt.id) return opt.text;
			const img = imageMap[opt.id] || '';
			return `<div style="display:flex;align-items:center;">
			            <img src="${img}" style="width:20px;height:20px;margin-left:8px;border-radius:4px;object-fit:contain;object-position:center;" />
			            <span>${opt.text}</span>
			        </div>`;
		}

		const observer = new MutationObserver(() => {
			const $select = $('#sms_api_type-select');
			if ($select.length && !$select.hasClass('custom-select2-applied') && $select.hasClass('select2-hidden-accessible')) {
				$select.select2('destroy').select2({
					templateResult: formatOption,
					templateSelection: formatOption,
					escapeMarkup: function(m) {
						return m;
					}
				});
				$select.addClass('custom-select2-applied');
			}
		});
		observer.observe(document.body, {
			childList: true,
			subtree: true
		});

		$(document).on('input', '#redux-search, .redux-search', function() {
			setTimeout(function() {
				toggleSidebar(String($('.redux-group-tab-link-li.active a').data('key')));
			}, 200);
		});

	});
</script>

<?php if (isset($this->parent->args['footer_text'])) { ?>
	<div id="redux-sub-footer"><?php echo wp_kses_post($this->parent->args['footer_text']); ?></div>
<?php } ?>