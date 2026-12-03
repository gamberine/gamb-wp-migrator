<?php

/**
 * gamb-wp-migrator page header
 *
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
<div id="dup-ajax-loader" class="dup-styles" >
    <div id="dup-ajax-loader-img-wrapper" >
        <img 
            src="<?php echo esc_url(GambWPMigrator_PRO_PLUGIN_URL . 'assets/img/gamb-wp-migrator-logo-icon.svg'); ?>"
            alt="<?php esc_html_e('wait ...', 'gamb-wp-migrator'); ?>"
        >
    </div>
</div>