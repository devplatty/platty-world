<?php
/**
 * Plugin Name: Platty World
 * Description: An interactive 3D globe with clickable and customizable points.
 * Version: 1.0.0
 * Author: Platty
 * Author URI: https://platty.tech/
 * Text Domain: platty-world
 * Domain Path: /languages
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Define constants
define('PLATTY_WORLD_VERSION', '1.0.0');
define('PLATTY_WORLD_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('PLATTY_WORLD_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Initialize the plugin
 */
function platty_world_init() {
    // Load classes
    require_once PLATTY_WORLD_PLUGIN_DIR . 'includes/class-platty-world.php';
    require_once PLATTY_WORLD_PLUGIN_DIR . 'includes/class-platty-world-admin.php';
    require_once PLATTY_WORLD_PLUGIN_DIR . 'includes/class-output-buffer.php';
    
    // Start the plugin
    $platty_world = new Platty_World();
    $platty_world->run();
    
    // Start the admin part
    if (is_admin()) {
        $platty_world_admin = new Platty_World_Admin();
        $platty_world_admin->run();
    }
}

// Initialize the plugin
platty_world_init();

/**
 * Activation function
 */
function platty_world_activate() {
    // Create table to store points (optional)
    global $wpdb;
    
    $table_name = $wpdb->prefix . 'platty_world_points';
    
    $charset_collate = $wpdb->get_charset_collate();
    
    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        name varchar(255) NOT NULL,
        lat float NOT NULL,
        lng float NOT NULL,
        population int(11) NOT NULL DEFAULT 1000000,
        url varchar(255),
        PRIMARY KEY  (id)
    ) $charset_collate;";
    
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
    
    // Add some default points
    $default_points = array(
        array(
            'name' => 'New York',
            'lat' => 40.7128,
            'lng' => -74.0060,
            'population' => 8419000,
            'url' => 'https://www.nyc.gov'
        ),
        array(
            'name' => 'London',
            'lat' => 51.5074,
            'lng' => -0.1278,
            'population' => 9000000,
            'url' => 'https://www.london.gov.uk'
        ),
        array(
            'name' => 'Sydney',
            'lat' => -33.8688,
            'lng' => 151.2093,
            'population' => 5312000,
            'url' => 'https://www.sydney.com'
        )
    );
    
    foreach ($default_points as $point) {
        $wpdb->insert(
            $table_name,
            $point
        );
    }
    
    // Save plugin version
    add_option('platty_world_version', PLATTY_WORLD_VERSION);
}
register_activation_hook(__FILE__, 'platty_world_activate');

/**
 * Deactivation function
 */
function platty_world_deactivate() {
    // Cleanup if necessary
}
register_deactivation_hook(__FILE__, 'platty_world_deactivate');

/**
 * Uninstall function
 */
function platty_world_uninstall() {
    // Remove table
    global $wpdb;
    $table_name = $wpdb->prefix . 'platty_world_points';
    $wpdb->query("DROP TABLE IF EXISTS `{$wpdb->prefix}platty_world_points`");
    
    // Remove options
    delete_option('platty_world_version');
    delete_option('platty_world_settings');
}
register_uninstall_hook(__FILE__, 'platty_world_uninstall'); 