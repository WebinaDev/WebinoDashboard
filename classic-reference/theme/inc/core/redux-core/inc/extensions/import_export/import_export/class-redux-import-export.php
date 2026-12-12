<?php // phpcs:disable WordPress.WhiteSpace.PrecisionAlignment.Found
/**
 * Import & Export for Option Panel
 *
 * @package     ReduxFramework
 * @author      Dovy Paukstys
 * @version     4.0.0
 */

defined('ABSPATH') || exit;

// Don't duplicate me!
if (!class_exists('Redux_Import_Export', false)) {

	/**
	 * Main Redux_import_export class
	 *
	 * @since       1.0.0
	 */
	class Redux_Import_Export extends Redux_Field {

		/**
		 * Is field.
		 *
		 * @var bool
		 */
		public $is_field;

		/**
		 * Redux_Import_Export constructor.
		 *
		 * @param array  $field  Field array.
		 * @param string $value  Value array.
		 * @param object $redux ReduxFramework object.
		 *
		 * @throws ReflectionException .
		 */
		public function __construct($field, $value, $redux) {
			parent::__construct($field, $value, $redux);

			$this->is_field = $this->parent->extensions['import_export']->is_field;
		}

		/**
		 * Set field defaults.
		 */
		public function set_defaults() {
			// Set default args for this field to avoid bad indexes. Change this to anything you use.
			$defaults = array(
				'options'          => array(),
				'stylesheet'       => '',
				'output'           => true,
				'enqueue'          => true,
				'enqueue_frontend' => true,
			);

			$this->field = wp_parse_args($this->field, $defaults);
		}

		/**
		 * Field Render Function.
		 * Takes the vars and outputs the HTML for the field in the settings
		 *
		 * @return      void
		 * @since       1.0.0
		 * @access      public
		 */
		public function render() {
			$secret = wp_create_nonce('redux_io_' . $this->parent->args['opt_name']);

			// No errors, please.
			$defaults = array(
				'full_width' => true,
				'overflow'   => 'inherit',
			);

			$this->field = wp_parse_args($this->field, $defaults);

?>
			<h4><?php esc_html_e('درون ریزی تنظیمات ' . (ishop_theme_util::get_theme_option('ishop_white_label_activity') == 1 ? ishop_theme_util::get_theme_option('ishop_white_label_title') : "آی شاپ"), 'redux-framework'); ?></h4>
			<p>
				<a href="#" id="redux-import-upload" class="button-secondary">
					<?php esc_html_e('آپلود فایل', 'redux-framework'); ?><span></span>
				</a>
				<input type="file" id="redux-import-upload-file" size="50">
			</p>
			<p id="redux-import-action">
				<input type="submit" id="redux-import" name="import" class="button-primary" value="<?php esc_html_e('درون ریزی', 'redux-framework'); ?>">&nbsp;&nbsp;
				<span>
					<?php // phpcs:ignore WordPress.NamingConventions.ValidHookName 
					?>
					<?php echo esc_html(apply_filters('redux-import-warning', esc_html__('توجه! | این اقدام باعث بازنویسی تمامی تنظیمات موجود میشود. با احتیاط و دانش کافی اقدام کنید', 'redux-framework'))); ?>
				</span>
			</p>
			<div class="hr">
				<div class="inner">
					<span>&nbsp;</span>
				</div>
			</div>
			<h4><?php esc_html_e('برون ریزی تنظیمات ' . (ishop_theme_util::get_theme_option('ishop_white_label_activity') == 1 ? ishop_theme_util::get_theme_option('ishop_white_label_title') : "آی شاپ"), 'redux-framework'); ?></h4>
			<div class="redux-section-desc">
				<p class="description">
					<?php // phpcs:ignore WordPress.NamingConventions.ValidHookName 
					?>
					<?php echo esc_html(apply_filters('redux-backup-description', esc_html__('برون ریزی تنظیمات ' . (ishop_theme_util::get_theme_option('ishop_white_label_activity') == 1 ? ishop_theme_util::get_theme_option('ishop_white_label_title') : "آی شاپ") . ' یک فایل پشتیبانی از تنظیمات فعلی سایت شما تولید میکند', 'redux-framework'))); ?>
				</p>
			</div>
			<?php $link = admin_url('admin-ajax.php?action=redux_download_options-' . $this->parent->args['opt_name'] . '&secret=' . $secret); ?>
			<p>
				<a href="<?php echo esc_url($link); ?>" id="redux-export-code-dl" class="button-primary">
					<?php esc_html_e('برون ریزی', 'redux-framework'); ?>
				</a>
			</p>
			<p></p>
			<label for="redux-export-code"></label><textarea class="large-text no-update" id="redux-export-code" rows="1"></textarea>
<?php
		}

		/**
		 * Enqueue Function.
		 * If this field requires any scripts, or css define this function and register/enqueue the scripts/css
		 *
		 * @return      void
		 * @since       1.0.0
		 * @access      public
		 */
		public function enqueue() {
			wp_enqueue_script(
				'redux-extension-import-export',
				$this->url . 'redux-import-export' . Redux_Functions::is_min() . '.js',
				array(
					'jquery',
					'redux-js',
				),
				Redux_Extension_Import_Export::$version,
				true
			);

			wp_localize_script(
				'redux-extension-import-export',
				'ImportExport',
				array(
					'unchanged_values' => esc_html__('برخی از تنظیمات تغییر کرده اند و باید ذخیره شوند', 'redux-framework'),
				)
			);

			if ($this->parent->args['dev_mode']) {
				wp_enqueue_style(
					'redux-import-export',
					$this->url . 'redux-import-export.css',
					array(),
					Redux_Extension_Import_Export::$version
				);
			}
		}
	}
}
