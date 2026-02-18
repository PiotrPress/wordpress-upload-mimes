# WordPress Upload Mimes

This plugin allows you to define MIME types for file uploads in WordPress via the `UPLOAD_MIMES` constant.

## Usage via PHP constant in `wp-config.php` file

```php
define( 'UPLOAD_MIMES', [
    'jpg|jpeg|jpe' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'ico' => 'image/x-icon',
    'pdf' => 'application/pdf',
    'zip' => 'application/zip',
] );
```

## Requirements

PHP >= `7.4` version.

## License

[GPL v3 or later](license.txt)