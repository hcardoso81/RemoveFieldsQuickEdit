<?php
/**
 * Simple PSR-4 autoloader for the plugin.
 *
 * @package RemoveFieldsQuickEdit
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

spl_autoload_register(
    static function (string $className): void {
        $prefix = 'RemoveFieldsQuickEdit\\';

        if (strpos($className, $prefix) !== 0) {
            return;
        }

        $relativeClass = substr($className, strlen($prefix));
        $relativePath = str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass);
        $file = RFQE_PATH . 'src' . DIRECTORY_SEPARATOR . $relativePath . '.php';

        if (is_readable($file)) {
            require_once $file;
        }
    }
);
