<?php
/*
Plugin Name: SK Snippets (DB + Files, 2-Way Sync, JSON/ZIP Import/Export)
Description: Snippet manager with custom DB table + file mirroring for Git, two-way sync, code editor, activate/deactivate, import/export (JSON & ZIP), and delete.
Version: 1.0.1
Author: Satheesh Kumar M
*/

if (!defined('ABSPATH')) exit;

define('SK_SNIPPETS_PLUGIN_FILE', __FILE__);
define('SK_SNIPPETS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SK_SNIPPETS_PLUGIN_INCLUDES', SK_SNIPPETS_PLUGIN_DIR . 'includes/');

require_once SK_SNIPPETS_PLUGIN_INCLUDES . 'class-sk-snippets.php';
require_once SK_SNIPPETS_PLUGIN_INCLUDES . 'class-sk-snippets-admin.php';
require_once SK_SNIPPETS_PLUGIN_INCLUDES . 'class-sk-snippets-actions.php';

// Register activation hook pointing to static activate method
register_activation_hook(SK_SNIPPETS_PLUGIN_FILE, ['SK_Snippets', 'activate']);

// Initialize classes after plugins_loaded
add_action('plugins_loaded', function () {
    // core
    $sk_core = new SK_Snippets();

    // admin UI
    new SK_Snippets_Admin($sk_core);

    // actions (handles saves, activate/deactivate, import/export)
    new SK_Snippets_Actions($sk_core);
});
