<?php

/*
Plugin Name:  WPBeginner Plugin Tutorial
Plugin URI:   https://www.wpbeginner.com
Description:  A short little description of the plugin. It will be displayed on the Plugins page in WordPress admin area.
Version:      1.0
Author:       Jasmine Jackson
Author URI:   https://www.jasminejackson.me
License:      GPL2
License URI:  https://www.gnu.org/licenses/gpl-2.0.html
Text Domain:  wpb-tutorial
Domain Path:  /languages
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Prevent direct access
}

function cfm_display_footer_message() {
    echo '<p style="text-align:center; padding:1em 0; font-size:14px; color:#666;">';
    echo 'Powered by My First Plugin 🚀';
    echo '</p>';
}
add_action( 'wp_footer', 'cfm_display_footer_message' );