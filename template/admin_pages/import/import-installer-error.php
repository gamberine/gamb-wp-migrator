<?php

/**
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 */

?>
<div class="wrap">
    <h1>
        <?php esc_html_e("Install Backup error", 'gamb-wp-migrator'); ?>
    </h1>
    <p>
        <?php esc_html_e("Error on Backup prepare, please go back and try again.", 'gamb-wp-migrator'); ?>
    </p>
</div>
