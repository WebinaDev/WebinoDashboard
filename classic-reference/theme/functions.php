<?php

if (!defined('ABSPATH')) {
    exit();
}

// ----------------------------------------------------------- Start Ishop core

$rtlLicenseFilePath = __DIR__ . DIRECTORY_SEPARATOR . 'RTL_License_a1e1f7359b79c154.php';

if (is_file($rtlLicenseFilePath)) {
    require_once $rtlLicenseFilePath;
}

require_once __DIR__ . '/inc/ishop-core.php';

// ----------------------------------------------------------- End Ishop core


// Any custom code here