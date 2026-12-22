<?php
/**
 * auth/header.php — Dashboard layout wrapper
 * Includes shared_dashboard_layout.php and calls layout_top()
 * Each page MUST end with <?php layout_bottom(); ?>
 */

/* Capture current page name for sidebar active state */
$GLOBALS['CURRENT_AUTH_PAGE'] = basename($_SERVER['SCRIPT_NAME'], '.php');

require_once __DIR__ . '/../myassets/components/shared_dashboard_layout.php';
layout_top($page_title ?? 'Dashboard', $extra_head ?? '');
