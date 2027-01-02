<?php

/**
 * WordPress Settings
 * Plugin Name:  WordPress Settings Wrapper
 * Plugin URI:   https://eracer.de
 * Description:  WordPress Settings Library as Plugin
 * Version:      develop
 * Requires PHP: 8.3
 * Requires at least: 6.4
 * Author: Stefan Helmer
 * Author URI: https://eracer.de
 * Copyright: 2024 Stefan Helmer
 * License: GPL-3.0-only
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 **/

define('RWPS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RWPS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('RWPS_PLUGIN_RELATIVE_DIR', dirname(plugin_basename(__FILE__)));
define('RWPS_PLUGIN_RELATIVE_FILE', dirname(plugin_basename(__FILE__)) . '/' . basename(__FILE__));

const RWPS_PLUGIN_FILE = __FILE__;

if (file_exists(RWPS_PLUGIN_DIR . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php')) {
    require_once 'vendor/autoload.php';
} else {
    spl_autoload_register(static function ($class) {
        $baseDir = __DIR__ . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;
        $prefix = 'Rockschtar\\WordPress\\Settings\\';
        $len = strlen($prefix);

        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }

        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

        if (file_exists($file)) {
            include $file;
        }
    });
}

require __DIR__ . DIRECTORY_SEPARATOR . 'bootstrap.php';

