<?php
/**
 * Removes selected admin quick edit fields.
 *
 * @package RemoveFieldsQuickEdit
 */

declare(strict_types=1);

namespace RemoveFieldsQuickEdit\Admin;

if (!defined('ABSPATH')) {
    exit;
}

final class QuickEditFieldRemover
{
    private const SCRIPT_HANDLE = 'rfqe-admin-quick-edit';
    private const STYLE_HANDLE = 'rfqe-admin-quick-edit';

    /**
     * Field names removed from quick edit and bulk edit.
     *
     * @var array<int, string>
     */
    private const FIELD_NAMES = [
        'page_template',
        'cs_replacement_main-footer',
        'cs_replacement_smartmag-primary',
    ];

    public function registerHooks(): void
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    public function enqueueAssets(string $hookSuffix): void
    {
        if ($hookSuffix !== 'edit.php') {
            return;
        }

        wp_enqueue_style(
            self::STYLE_HANDLE,
            RFQE_URL . 'assets/css/admin-quick-edit.css',
            [],
            RFQE_VERSION
        );

        wp_enqueue_script(
            self::SCRIPT_HANDLE,
            RFQE_URL . 'assets/js/admin-quick-edit.js',
            ['jquery', 'inline-edit-post'],
            RFQE_VERSION,
            true
        );

        wp_add_inline_script(
            self::SCRIPT_HANDLE,
            'window.RFQEQuickEditFields = ' . wp_json_encode(self::FIELD_NAMES) . ';',
            'before'
        );
    }
}
