<?php
/**
 * Plugin bootstrap.
 *
 * @package RemoveFieldsQuickEdit
 */

declare(strict_types=1);

namespace RemoveFieldsQuickEdit\Bootstrap;

use RemoveFieldsQuickEdit\Admin\QuickEditFieldRemover;

if (!defined('ABSPATH')) {
    exit;
}

final class Plugin
{
    public static function boot(): void
    {
        $plugin = new self();
        $plugin->registerHooks();
    }

    public function registerHooks(): void
    {
        if (is_admin()) {
            (new QuickEditFieldRemover())->registerHooks();
        }
    }
}
