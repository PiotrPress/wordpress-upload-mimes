<?php declare( strict_types = 1 );

/**
 * Plugin Name: Upload Mimes
 * Plugin URI: https://github.com/PiotrPress/wordpress-upload-mimes
 * Description: This plugin allows you to define MIME types for file uploads in WordPress via the UPLOAD_MIMES constant.
 * Version: 0.1.0
 * Requires at least: 6.9
 * Requires PHP: 7.4
 * Author: Piotr Niewiadomski
 * Author URI: https://piotr.press
 * License: GPL v3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain: piotrpress-upload-mimes
 * Domain Path: /languages
 * Update URI: false
 */

defined( 'ABSPATH' ) or exit;

add_filter( 'upload_mimes', function( array $mimes ) : array {
    if( ! defined( 'UPLOAD_MIMES' ) ) return $mimes;
    return is_array( UPLOAD_MIMES ) ? UPLOAD_MIMES : $mimes;
} );