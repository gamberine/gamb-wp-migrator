<?php

/**
 * @package gamb-wp-migrator
 */

defined("ABSPATH") or die("");

use GambWPMigrator\Controllers\SettingsPageController;
use GambWPMigrator\Core\Controllers\ControllersManager;

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var gamb-wp-migrator\Core\Controllers\PageAction[] $tplData['actions']
 */

$global = GAMB_WP_MIGRATOR_Global_Entity::getInstance();
?>
<form 
    id="dup-settings-form" 
    action="<?php echo esc_attr(ControllersManager::getCurrentLink()); ?>" 
    method="post" data-parsley-validate
>
    <?php $tplData['actions'][SettingsPageController::ACTION_SAVE_SCHEDULE]->getActionNonceFileds(); ?>
    <h3 class="title"><?php esc_html_e("Schedule Notifications", 'gamb-wp-migrator'); ?></h3>
    <hr size="1" />
    <div class="dup-settings-wrapper margin-bottom-1" >
        <label class="lbl-larger" for="send_email_on_build_mode" >
            <?php esc_html_e("Send Build Email", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input 
                type="radio" 
                name="send_email_on_build_mode" 
                id="send_email_on_build_mode_never" 
                class="margin-0"
                value="<?php echo (int) GAMB_WP_MIGRATOR_Email_Build_Mode::No_Emails; ?>"
                <?php checked($global->send_email_on_build_mode, GAMB_WP_MIGRATOR_Email_Build_Mode::No_Emails); ?>
            >
            <label for="send_email_on_build_mode_never"><?php esc_attr_e("Never", 'gamb-wp-migrator'); ?></label> &nbsp;
            <input 
                type="radio" 
                name="send_email_on_build_mode" 
                id="send_email_on_build_mode_failure" 
                class="margin-0"
                value="<?php echo (int) GAMB_WP_MIGRATOR_Email_Build_Mode::Email_On_Failure; ?>"
                <?php checked($global->send_email_on_build_mode, GAMB_WP_MIGRATOR_Email_Build_Mode::Email_On_Failure); ?>
            >
            <label for="send_email_on_build_mode_failure"><?php esc_attr_e("On Failure", 'gamb-wp-migrator'); ?></label> &nbsp;
            <input
                type="radio" 
                name="send_email_on_build_mode" 
                id="send_email_on_build_mode_always"
                class="margin-0" 
                value="<?php echo (int) GAMB_WP_MIGRATOR_Email_Build_Mode::Email_On_All_Builds; ?>"
                <?php checked($global->send_email_on_build_mode, GAMB_WP_MIGRATOR_Email_Build_Mode::Email_On_All_Builds); ?>
            >
            <label for="send_email_on_build_mode_always"><?php esc_attr_e("Always", 'gamb-wp-migrator'); ?></label> &nbsp;
            <p class="description">
                <?php
                esc_html_e("When to send emails after a scheduled build.", 'gamb-wp-migrator');
                ?>
            </p>
        </div>

        <label class="lbl-larger" for="notification_email_address" >
            <?php esc_html_e("Email Address", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input 
                data-parsley-errors-container="#notification_email_address_error_container" 
                data-parsley-type="email" 
                type="email" 
                name="notification_email_address" 
                id="notification_email_address" 
                class="width-large margin-bottom-0" 
                value="<?php echo esc_attr($global->notification_email_address); ?>" 
            >
            <p class="description">
                <?php esc_html_e('Admininstrator default email will be used if empty.', 'gamb-wp-migrator'); ?>
            </p>
            <div id="notification_email_address_error_container" class="gamb-wp-migrator-error-container"></div>
        </div>
    </div>
    <hr>
    <p class="submit dpro-save-submit">
        <input 
            type="submit" 
            name="submit" 
            id="submit" 
            class="button primary small" 
            value="<?php esc_attr_e('Save Settings', 'gamb-wp-migrator') ?>"
        >
    </p>
</form>

