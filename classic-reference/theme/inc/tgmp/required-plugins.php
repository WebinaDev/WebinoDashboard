<?php

/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @see http://tgmpluginactivation.com/configuration/ for detailed documentation.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1 for parent theme Ishop
 * @author     Thomas Griffin, Gary Jones, Juliette Reinders Folmer
 * @copyright  Copyright (c) 2011, Thomas Griffin
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/TGMPA/TGM-Plugin-Activation
 */

require_once get_template_directory() . '/inc/tgmp/class-tgm-plugin-activation.php';

add_action('tgmpa_register', 'ishop_register_required_plugins');

function ishop_register_required_plugins() {
	$plugins = array(
		array(
			'name' => 'ووکامرس',
			'slug' => 'woocommerce',
			'required' => true,
			'force_activation' => true,
		),
		array(
			'name' => 'ووکامرس فارسی',
			'slug' => 'persian-woocommerce',
			'source'    => 'http://icody.ir/ishop/ishopdl-assets/persian-woocommerce.zip',
			'required' => true,
			'force_activation' => false,
		),
		array(
			'name' => 'المنتور',
			'slug' => 'elementor',
			'required' => true,
			'force_activation' => false,
		),
		array(
			'name'      => 'المنتور پرو',
			'slug'      => 'elementor-pro',
			'source'    => 'http://icody.ir/ishop/ishopdl-assets/elementor-pro.zip',
			'required' => true,
			'force_activation' => false,
		),
	);

	$config = array(
		'id'           => 'ishop',
		'default_path' => '',
		'menu'         => 'tgmpa-install-plugins',
		'parent_slug'  => 'themes.php',
		'capability'   => 'edit_theme_options',
		'has_notices'  => true,
		'dismissable'  => true,
		'dismiss_msg'  => '',
		'is_automatic' => false,
		'message'      => '',
		'strings'      => array(
			'page_title'                      => __('نصب افزونه‌های مورد نیاز', 'ishop'),
			'menu_title'                      => __('نصب‌کننده افزونه‌ها', 'ishop'),
			'installing'                      => __('در حال نصب افزونه: %s', 'ishop'),
			'updating'                        => __('در حال بروزرسانی افزونه: %s', 'ishop'),
			'oops'                            => __('خطایی در برقراری ارتباط رخ داده است.', 'ishop'),
			'notice_can_install_required'     => _n_noop(
				'این قالب به افزونه زیر نیاز دارد: %1$s.',
				'این قالب به افزونه‌های زیر نیاز دارد: %1$s.',
				'ishop'
			),
			'notice_can_install_recommended'  => _n_noop(
				'این قالب نصب افزونه زیر را توصیه می‌کند: %1$s.',
				'این قالب نصب افزونه‌های زیر را توصیه می‌کند: %1$s.',
				'ishop'
			),
			'notice_ask_to_update'            => _n_noop(
				'افزونه زیر باید به آخرین نسخه خود بروزرسانی شود تا با قالب سازگار باشد: %1$s.',
				'افزونه‌های زیر باید به آخرین نسخه خود بروزرسانی شوند تا با قالب سازگار باشند: %1$s.',
				'ishop'
			),
			'notice_ask_to_update_maybe'      => _n_noop(
				'بروزرسانی جدیدی برای افزونه %1$s در دسترس است.',
				'بروزرسانی‌های جدیدی برای افزونه‌های زیر در دسترس است: %1$s.',
				'ishop'
			),
			'notice_can_activate_required'    => _n_noop(
				'افزونه مورد نیاز زیر غیرفعال است: %1$s.',
				'افزونه‌های مورد نیاز زیر غیرفعال هستند: %1$s.',
				'ishop'
			),
			'notice_can_activate_recommended' => _n_noop(
				'افزونه پیشنهادی زیر غیرفعال است: %1$s.',
				'افزونه‌های پیشنهادی زیر غیرفعال هستند: %1$s.',
				'ishop'
			),
			'install_link'                    => _n_noop(
				'شروع نصب افزونه',
				'شروع نصب افزونه‌ها',
				'ishop'
			),
			'update_link'                     => _n_noop(
				'شروع بروزرسانی افزونه',
				'شروع بروزرسانی افزونه‌ها',
				'ishop'
			),
			'activate_link'                   => _n_noop(
				'فعال‌سازی افزونه',
				'فعال‌سازی افزونه‌ها',
				'ishop'
			),
			'return'                          => __('بازگشت به صفحه نصب افزونه‌های مورد نیاز', 'ishop'),
			'plugin_activated'                => __('افزونه با موفقیت فعال شد.', 'ishop'),
			'activated_successfully'          => __('افزونه زیر با موفقیت فعال شد:', 'ishop'),
			'plugin_already_active'           => __('افزونه %1$s از قبل فعال است و نیازی به اقدام نیست.', 'ishop'),
			'plugin_needs_higher_version'     => __('افزونه فعال نشد. نسخه جدیدتری از %s برای این قالب مورد نیاز است. لطفاً افزونه را بروزرسانی کنید.', 'ishop'),
			'complete'                        => __('تمام افزونه‌ها با موفقیت نصب و فعال شدند. %1$s', 'ishop'),
			'dismiss'                         => __('نادیده گرفتن این اعلان', 'ishop'),
			'notice_cannot_install_activate'  => __('یک یا چند افزونه مورد نیاز یا پیشنهادی باید نصب، بروزرسانی یا فعال شوند.', 'ishop'),
			'contact_admin'                   => __('برای دریافت راهنمایی با مدیر سایت تماس بگیرید.', 'ishop'),
			'nag_type'                        => '',
		),
	);


	tgmpa($plugins, $config);
}
