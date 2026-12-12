<?php

/**
 * The template for the main content of the panel.
 * Override this template by specifying the path where it is stored (templates_path) in your Redux config.
 *
 * @author      Redux Framework
 * @package     ReduxFramework/Templates
 * @version:    4.0.0
 */

?>


<?php
$admin_url = admin_url();
?>

<div class="ishop-hub-wrapper">
	<div id="redux_ajax_overlay">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid" style="shape-rendering: auto; display: block; background: transparent;" width="101" height="101" xmlns:xlink="http://www.w3.org/1999/xlink">
			<g>
				<circle fill="#f04055" r="10" cy="50" cx="84">
					<animate begin="0s" keySplines="0 0.5 0.5 1" values="10;0" keyTimes="0;1" calcMode="spline" dur="0.3205128205128205s" repeatCount="indefinite" attributeName="r"></animate>
					<animate begin="0s" values="#f04055;#f04055;#f04055;#f04055;#f04055" keyTimes="0;0.25;0.5;0.75;1" calcMode="discrete" dur="1.282051282051282s" repeatCount="indefinite" attributeName="fill"></animate>
				</circle>
				<circle fill="#f04055" r="10" cy="50" cx="16">
					<animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
					<animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
				</circle>
				<circle fill="#f04055" r="10" cy="50" cx="50">
					<animate begin="-0.3205128205128205s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
					<animate begin="-0.3205128205128205s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
				</circle>
				<circle fill="#f04055" r="10" cy="50" cx="84">
					<animate begin="-0.641025641025641s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
					<animate begin="-0.641025641025641s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
				</circle>
				<circle fill="#f04055" r="10" cy="50" cx="16">
					<animate begin="-0.9615384615384615s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
					<animate begin="-0.9615384615384615s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
				</circle>
			</g>
		</svg>
	</div>

	<div class="header-content">
		<div class="header-content-main">
			<div class="header-content-main-title">
				<div class="header-content-main-title-logo">
					<img src="<?= (ishop_theme_util::get_theme_option('ishop_white_label_activity') == 1 && ishop_theme_util::get_theme_option('ishop_white_label_logo')['url']) ? ishop_theme_util::get_theme_option('ishop_white_label_logo')['url'] : get_template_directory_uri() . '/assets/img/hub-logo.png' ?>" alt="ishop-log" />
					<div class="container-ring-effect">
						<div class="ring-effect"></div>
						<div class="ring-effect"></div>
						<div class="ring-effect"></div>
						<div class="ring-effect"></div>
						<div class="ring-effect"></div>
					</div>
				</div>
				<div class="header-information">
					<div class="header-information-title"><?= (ishop_theme_util::get_theme_option('ishop_white_label_activity') == 1 ? ishop_theme_util::get_theme_option('ishop_white_label_title') : "آی شاپ") ?></div>
					<div class="header-information-text">
						پنـل مدیریــت قـــــــالـب
					</div>
				</div>
			</div>
			<div class="header-content-main-version">
				<span class="header-content-main-version-title">نسخه نصب
					شده</span>
				<?php
				$theme_version = ishop_version;
				?>
				<span class="header-content-main-version-text"><?= esc_html($theme_version) ?></span>
			</div>
			<div class="header-update-news">
				<div class="header-update-news-first-part"><span class="header-update-news-first-part-svg"><svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 19 19" fill="none">
							<circle cx="9.5" cy="9.5" r="9.5" fill="#1AE17E" fill-opacity="0.1" />
							<circle cx="9.5" cy="9.5" r="6.5" fill="#1AE17E" fill-opacity="0.2" />
							<circle cx="9.5" cy="9.5" r="3.5" fill="#1AE17E" />
						</svg></span><span class="header-update-news-first-part-title">در حال بررسی نسخه جدید قالب ...</span></div>
			</div>
		</div>
		<div class="header-content-link-display">
			<div><a class="special-faq" target="_blank" href="https://platform.ivahid.com/">سوالات متداول و آموزش</a></div>
		</div>
	</div>

	<div class="main-content">
		<div id="redux-spinner" class="redux-spinner-overlay" style="display:none;">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid" style="shape-rendering: auto; display: block; background: transparent;" width="101" height="101" xmlns:xlink="http://www.w3.org/1999/xlink">
				<g>
					<circle fill="#f04055" r="10" cy="50" cx="84">
						<animate begin="0s" keySplines="0 0.5 0.5 1" values="10;0" keyTimes="0;1" calcMode="spline" dur="0.3205128205128205s" repeatCount="indefinite" attributeName="r"></animate>
						<animate begin="0s" values="#f04055;#f04055;#f04055;#f04055;#f04055" keyTimes="0;0.25;0.5;0.75;1" calcMode="discrete" dur="1.282051282051282s" repeatCount="indefinite" attributeName="fill"></animate>
					</circle>
					<circle fill="#f04055" r="10" cy="50" cx="16">
						<animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
						<animate begin="0s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
					</circle>
					<circle fill="#f04055" r="10" cy="50" cx="50">
						<animate begin="-0.3205128205128205s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
						<animate begin="-0.3205128205128205s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
					</circle>
					<circle fill="#f04055" r="10" cy="50" cx="84">
						<animate begin="-0.641025641025641s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
						<animate begin="-0.641025641025641s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
					</circle>
					<circle fill="#f04055" r="10" cy="50" cx="16">
						<animate begin="-0.9615384615384615s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="0;0;10;10;10" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="r"></animate>
						<animate begin="-0.9615384615384615s" keySplines="0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1;0 0.5 0.5 1" values="16;16;16;50;84" keyTimes="0;0.25;0.5;0.75;1" calcMode="spline" dur="1.282051282051282s" repeatCount="indefinite" attributeName="cx"></animate>
					</circle>
				</g>
			</svg>
		</div>

		<div class="main-content-button">
			<?php $this->get_template('menu-container.tpl.php'); ?>
		</div>

		<div class="redux-main">

			<?php foreach ($this->parent->sections as $k => $section) { ?>
				<?php if (isset($section['customizer_only']) && true === $section['customizer_only']) { ?>
					<?php continue; ?>
				<?php } // phpcs:ignore Squiz.PHP.NonExecutableCode.Unreachable 
				?>

				<?php $section['class'] = isset($section['class']) ? ' ' . $section['class'] : ''; ?>

				<?php $disabled = ''; ?>
				<?php if (isset($section['disabled']) && $section['disabled']) { ?>
					<?php $disabled = 'disabled '; ?>
				<?php } ?>

				<div
					id="<?php echo esc_attr($k); ?>_section_group"
					class="redux-group-tab <?php echo esc_attr($disabled); ?><?php echo esc_attr($section['class']); ?>"
					data-rel="<?php echo esc_attr($k); ?>">

					<?php $display = true; ?>

					<?php if (isset($_GET['page']) && $this->parent->args['page_slug'] === $_GET['page']) { // phpcs:ignore WordPress.Security.NonceVerification 
					?>
						<?php if (isset($section['panel']) && false === $section['panel']) { ?>
							<?php $display = false; ?>
						<?php } ?>
					<?php } ?>

					<?php
					if ($display) {
						/**
						 * Action 'redux/page/{opt_name}/section/before'
						 *
						 * @param object $this ReduxFramework
						 */

						// phpcs:ignore WordPress.NamingConventions.ValidHookName
						do_action("redux/page/{$this->parent->args['opt_name']}/section/before", $section);

						$this->output_section($k);

						/**
						 * Action 'redux/page/{opt_name}/section/after'
						 *
						 * @param object $this ReduxFramework
						 */

						// phpcs:ignore WordPress.NamingConventions.ValidHookName
						do_action("redux/page/{$this->parent->args['opt_name']}/section/after", $section);
					}
					?>
				</div><!-- section group -->
			<?php } ?>

			<?php
			/**
			 * Action 'redux/page/{opt_name}/sections/after'
			 *
			 * @param object $this ReduxFramework
			 */

			// phpcs:ignore WordPress.NamingConventions.ValidHookName
			do_action("redux/page/{$this->parent->args['opt_name']}/sections/after", $this);
			?>
			<div class="clear"></div>

			<div id="redux-sticky-padder" style="display: none;">&nbsp;</div>
		</div><!-- redux main -->

		<div class="redux-sidebr" id="tabs-sidebr"></div>
	</div>
	<!-- Stickybar -->
	<?php
	$this->get_template('header-stickybar.tpl.php');
	?>
</div>

<!-- Footer Block -->
<?php
// $this->get_template('footer.tpl.php');
?>

<div class="clear"></div>