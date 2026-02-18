=== Upload Mimes ===
Contributors: PiotrPress
Tags: wordpress, wp, plugin, upload, mime, types, file, uploads
Requires at least: 6.9
Tested up to: 6.9
Stable tag: trunk
Requires PHP: 7.4
License: GPL v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

This plugin allows you to define MIME types for file uploads in WordPress via the UPLOAD_MIMES constant.

== Description ==

= Usage via PHP constant in wp-config.php file =

`
define( 'UPLOAD_MIMES', [
    'jpg|jpeg|jpe' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'ico' => 'image/x-icon',
    'pdf' => 'application/pdf',
    'zip' => 'application/zip'
] );
`