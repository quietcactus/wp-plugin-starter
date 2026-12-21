<?php

/**
 * Plugin Name: My Plugin
 * Plugin URI:  https://github.com/your-github-user/my-plugin
 * Description: One sentence on what the plugin does.
 * Version:     0.1.0
 * Author:      Your Name
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Requires PHP: 7.4
 * Requires at least: 6.0
 * Update URI:  https://github.com/your-github-user/my-plugin
 */

if (! defined('ABSPATH')) {
  exit;
}

define('MY_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MY_PLUGIN_VERSION', '0.1.0');

// Must equal the Update URI header, or update checks never reach the updater.
define('MY_PLUGIN_UPDATE_URI', 'https://github.com/your-github-user/my-plugin');

require_once MY_PLUGIN_DIR . 'includes/class-my-plugin.php';
require_once MY_PLUGIN_DIR . 'includes/class-my-plugin-updater.php';

add_action('init', ['My_Plugin', 'init']);
My_Plugin_Updater::register();
