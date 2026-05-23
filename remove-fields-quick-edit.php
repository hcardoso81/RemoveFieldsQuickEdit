<?php
/**
 * Plugin Name: Remove Fields Quick Edit
 * Description: Removes unnecessary fields from the WordPress quick edit and bulk edit interfaces.
 * Version: 1.0.0
 * Author: Chip Tecnologia - Hernan Cardoso
 * Author URI: https://www.linkedin.com/in/cardosohernan/
 * CV online: https://hcardoso81.github.io/professionalIdentity/
 * Text Domain: remove-fields-quick-edit
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('RFQE_VERSION', '1.0.0');
define('RFQE_PATH', plugin_dir_path(__FILE__));
define('RFQE_URL', plugin_dir_url(__FILE__));
define('RFQE_BASENAME', plugin_basename(__FILE__));
define('RFQE_TEXT_DOMAIN', 'remove-fields-quick-edit');

require_once RFQE_PATH . 'autoload.php';

RemoveFieldsQuickEdit\Bootstrap\Plugin::boot();
