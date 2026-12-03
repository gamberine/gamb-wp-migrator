<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Core\Controllers\ControllersManager;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */
?>

<form 
    id="form-gamb-wp-migrator scan-result"
    method="post"
    action="<?php echo esc_attr(ControllersManager::getMenuLink(ControllersManager::PACKAGES_SUBMENU_SLUG)); ?>"
>
    <!--  ERROR MESSAGE -->
    <div id="dup-msg-error">
        <div class="dup-hdr-error"><i class="fa fa-exclamation-circle"></i> <?php esc_html_e('Input fields not valid', 'gamb-wp-migrator'); ?></div>
        <i><?php esc_html_e('Please try again!', 'gamb-wp-migrator'); ?></i><br/>
        <div style="text-align:left">
            <b><?php esc_html_e("Server Status:", 'gamb-wp-migrator'); ?></b> &nbsp;
            <div id="dup-msg-error-response-status" style="display:inline-block"></div><br/>
            <b><?php esc_html_e("Error Message:", 'gamb-wp-migrator'); ?></b>
            <div id="dup-msg-error-response-text">
                <ul>
                    <?php $tplData['validator']->getErrorsFormat("<li>%s</li>"); ?>
                </ul>
            </div>
        </div>
    </div>
    <input
        type="button"
        value="&#9664; <?php esc_html_e("Back", 'gamb-wp-migrator') ?>"
        class="button hollow secondary dup-go-back-to-new1"
    >
</form>
