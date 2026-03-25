<?php
/**
 * Plugin Name: Kaddora AI Smart Spam Firewall – Anti-Spam, Bot Protection & Login Security
 * Description: All-in-One AI-powered spam protection, bot detection, and login security firewall for WordPress.
 * Version:     1.0.0
 * Author:      Kaddora Tech
 * License:     GPL2+
 * License URI: https://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: kaddora-spam-firewall
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/
define('KADDORA_SF_VERSION', '1.0.0');
define('KADDORA_SF_PLUGIN_FILE', __FILE__);
define('KADDORA_SF_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('KADDORA_SF_PLUGIN_URL', plugin_dir_url(__FILE__));
define('KADDORA_SF_PLUGIN_BASENAME', plugin_basename(__FILE__));

/*
|--------------------------------------------------------------------------
| Minimum Requirements Check
|--------------------------------------------------------------------------
*/
function kaddora_sf_check_requirements() {
    global $wp_version;

    if (version_compare(PHP_VERSION, '7.4', '<')) {
        deactivate_plugins(KADDORA_SF_PLUGIN_BASENAME);
        wp_die('Kaddora AI Spam Firewall requires PHP 7.4 or higher.');
    }

    if (version_compare($wp_version, '5.8', '<')) {
        deactivate_plugins(KADDORA_SF_PLUGIN_BASENAME);
        wp_die('Kaddora AI Spam Firewall requires WordPress 5.8 or higher.');
    }
}

/*
|--------------------------------------------------------------------------
| Autoloader (Simple PSR-4 Style)
|--------------------------------------------------------------------------
*/
spl_autoload_register(function ($class) {

    if (strpos($class, 'KaddoraSF') !== 0) {
        return;
    }

    $class = str_replace('KaddoraSF\\', '', $class);
    $class = strtolower(str_replace('\\', '/', $class));

    $file = KADDORA_SF_PLUGIN_DIR . 'modules/' . $class . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

/*
|--------------------------------------------------------------------------
| Activation Hook
|--------------------------------------------------------------------------
*/
function kaddora_sf_activate() {
    kaddora_sf_check_requirements();

    require_once KADDORA_SF_PLUGIN_DIR . 'core/activator.php';

    if (class_exists('KaddoraSF_Activator')) {
        KaddoraSF_Activator::activate();
    }
}
register_activation_hook(__FILE__, 'kaddora_sf_activate');

/*
|--------------------------------------------------------------------------
| Deactivation Hook
|--------------------------------------------------------------------------
*/
function kaddora_sf_deactivate() {
    require_once KADDORA_SF_PLUGIN_DIR . 'core/deactivator.php';

    if (class_exists('KaddoraSF_Deactivator')) {
        KaddoraSF_Deactivator::deactivate();
    }
}
register_deactivation_hook(__FILE__, 'kaddora_sf_deactivate');

/*
|--------------------------------------------------------------------------
| Load Core Files
|--------------------------------------------------------------------------
*/
function kaddora_sf_load_core() {

    require_once KADDORA_SF_PLUGIN_DIR . 'core/bootstrap.php';
    require_once KADDORA_SF_PLUGIN_DIR . 'core/loader.php';
    require_once KADDORA_SF_PLUGIN_DIR . 'core/hooks.php';
}
add_action('plugins_loaded', 'kaddora_sf_load_core');

/*
|--------------------------------------------------------------------------
| Initialize Plugin
|--------------------------------------------------------------------------
*/
function kaddora_sf_run() {

    if (!class_exists('KaddoraSF_Bootstrap')) {
        return;
    }

    $plugin = new KaddoraSF_Bootstrap();
    $plugin->run();
}
add_action('plugins_loaded', 'kaddora_sf_run');

/*
|--------------------------------------------------------------------------
| Load Text Domain (Translations)
|--------------------------------------------------------------------------
*/
function kaddora_sf_load_textdomain() {
    load_plugin_textdomain(
        'kaddora-spam-firewall',
        false,
        dirname(KADDORA_SF_PLUGIN_BASENAME) . '/languages/'
    );
}
add_action('plugins_loaded', 'kaddora_sf_load_textdomain');