<?php

/**
 * @package gamb-wp-migrator
 */

defined("ABSPATH") or die("");

use GambWPMigrator\Controllers\ImportPageController;
use GambWPMigrator\Controllers\SettingsPageController;
use GambWPMigrator\Core\Controllers\ControllersManager;

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

$global = GAMB_WP_MIGRATOR_Global_Entity::getInstance();

?>
<form id="dup-settings-form" action="<?php echo esc_url(ControllersManager::getCurrentLink()); ?>" method="post" data-parsley-validate>
    <?php $tplData['actions'][SettingsPageController::ACTION_IMPORT_SAVE_SETTINGS]->getActionNonceFileds(); ?>

    <h3 id="gamb-wp-migrator-import-settings" class="title">
        <?php esc_html_e("Import Settings", 'gamb-wp-migrator'); ?>
    </h3>
    <hr size="1" />
    <div class="dup-settings-wrapper margin-bottom-1" >
        <label class="lbl-larger" for="input_import_chunk_size" >
            <?php esc_html_e("Upload Chunk Size", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <select name="import_chunk_size" id="input_import_chunk_size" class="postform width-medium margin-bottom-0">
                <?php foreach (ImportPageController::getChunkSizes() as $size => $label) { ?>
                    <option value="<?php echo esc_attr($size); ?>" <?php selected($global->import_chunk_size, $size); ?>>
                        <?php echo esc_html($label); ?>
                    </option>
                <?php } ?>
            </select>
            <p class="description">
                <?php
                    esc_html_e(
                        "If you have issue uploading a Backup start with a lower size. The upload chunk size is ordered from slowest to fastest.",
                        'gamb-wp-migrator'
                    );
                    ?><br/>
                <small>
                    <?php
                        esc_html_e("Note: This setting only applies to the 'Import File' option.", 'gamb-wp-migrator');
                    ?>
                </small>
            </p>
        </div>

        <label class="lbl-larger" for="import_custom_path" >
            <?php esc_html_e("Import custom path", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input 
                class="width-xxlarge margin-bottom-0" 
                type="text" 
                name="import_custom_path" 
                id="input_import_custom_path" 
                value="<?php echo esc_attr($global->import_custom_path); ?>" 
                placeholder=""
            >
            <p class="description">
                <?php
                esc_html_e(
                    "Setting a custom path does not change the folder where Backups are uploaded but adds a folder to check for Backups list.",
                    'gamb-wp-migrator'
                );
                ?>
                <br>
                <?php
                esc_html_e(
                    "This can be useful when you want to manually upload Backups to another location which can also be a local storage of current or other site.", // phpcs:ignore Generic.Files.LineLength
                    'gamb-wp-migrator'
                );
                ?>
            </p>
        </div>

        <h3 class="title"><?php esc_html_e('Recovery', 'gamb-wp-migrator') ?> </h3>
        <hr size="1" />

        <label class="lbl-larger" for="input_recovery_custom_path" >
            <?php esc_html_e("Recovery custom path", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input 
                class="width-xxlarge margin-bottom-0" 
                type="text" 
                name="recovery_custom_path" 
                id="input_recovery_custom_path" 
                value="<?php echo esc_attr($global->getRecoveryCustomPath()); ?>" 
                placeholder=""
            >
            <p class="description">
                <?php
                esc_html_e(
                    "Setting a custom path changes the location the recovery points are generated.",
                    'gamb-wp-migrator'
                );
                ?>
            </p>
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