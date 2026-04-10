<?php
/**
 * Auregon Child Theme Functions
 */

if (!defined('AUREGON_CHILD_VERSION')) {
    define('AUREGON_CHILD_VERSION', '1.1.0');
}

// Gọi file cấu hình chính
$config_path = get_theme_file_path('/function-config.php');
if (file_exists($config_path)) {
    require_once $config_path;
}