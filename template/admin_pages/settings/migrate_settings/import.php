<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Controllers\SettingsPageController;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var gamb-wp-migrator\Core\Controllers\PageAction[] $tplData
 */
?>
<form 
    enctype="multipart/form-data" 
    id="dup-tools-form-import" 
    action="<?php echo esc_url($ctrlMng->getCurrentLink()); ?>" 
    method="post" data-parsley-validate data-parsley-ui-enabled="true" 
>
    <?php $tplData['actions'][SettingsPageController::ACTION_IMPORT_SETTINGS]->getActionNonceFileds(); ?>
    <div class="dup-settings-wrapper margin-bottom-1" >
        <h3 class="title">
            <?php esc_html_e("Import gamb-wp-migrator Settings", 'gamb-wp-migrator') ?>
        </h3>
        <hr size="1" />
        <p class="width-xxlarge" >
            <?php
            esc_html_e(
                'Import settings from another gamb-wp-migrator Pro plugin into this instance of gamb-wp-migrator Pro.
                Schedule, storage and template data will be appended to current data, while existing settings will be replaced. 
                For security reasons, capabilities, license data and license visibility will not be imported. 
                Schedules depend on storage and templates so importing schedules will require that storage and templates be checked.',
                'gamb-wp-migrator'
            );
            ?>
        </p>
        <label class="lbl-larger">
            <?php esc_html_e("Import Settings File", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input type="file" accept=".dup" name="import-file" id="import-file" required="true" class="margin-0" >
        </div>
        <label class="lbl-larger">
            <?php esc_html_e("Include in Import", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <table class="dpro-check-tbl margin-bottom-1">
                <tr>
                    <td>
                        <input 
                            onclick="DupPro.Tools.ChangeImportButtonState();DupPro.Tools.SchedulesClicked();" 
                            type="checkbox" 
                            name="import-opts[]" 
                            id="import-schedules" value="schedules" 
                            class="margin-0"
                        >
                        <label for="import-schedules">
                            <?php esc_html_e("Schedules", 'gamb-wp-migrator'); ?>
                        </label>
                    </td>
                    <td>
                        <input 
                            onclick="DupPro.Tools.ChangeImportButtonState();" 
                            type="checkbox" 
                            name="import-opts[]" 
                            id="import-storages" value="storages" 
                            class="margin-0"
                        >
                        <label for="import-storages">
                            <?php esc_html_e("Storage", 'gamb-wp-migrator'); ?>
                        </label>
                    </td>
                    <td>
                        <input 
                            onclick="DupPro.Tools.ChangeImportButtonState();"
                            type="checkbox"
                            name="import-opts[]"
                            id="import-templates" value="templates" 
                            class="margin-0"
                        >
                        <label for="import-templates">
                            <?php esc_html_e("Templates", 'gamb-wp-migrator'); ?>
                        </label>
                    </td>
                </tr>
                <tr>
                    <td colspan="3">
                        <input 
                            onclick="DupPro.Tools.ChangeImportButtonState();" 
                            type="checkbox" 
                            name="import-opts[]" 
                            id="import-settings"
                            value="settings" 
                            class="margin-0"
                        >
                        <label for="import-settings">
                            <?php esc_html_e("Settings", 'gamb-wp-migrator'); ?>
                        </label>
                    </td>
                </tr>
            </table>
            <input
                id="import-button" 
                type="button" 
                class="button primary small" 
                value="<?php esc_attr_e("Import Data", 'gamb-wp-migrator'); ?>"
                onclick="return DupPro.Tools.ImportDialog();" disabled
            >
        </div>
    </div>
</form>

<div id="modal-window-import" style="display:none;">
    <p>
        <?php esc_html_e("This process will:", 'gamb-wp-migrator') ?><br/>
        <i class="far fa-check-circle"></i>
        <?php esc_html_e("Append schedules, storage and templates if those options are checked.", 'gamb-wp-migrator'); ?> <br/>
        <i class="far fa-check-circle"></i> 
        <?php esc_html_e("Overwrite current settings data if the settings option is checked.", 'gamb-wp-migrator'); ?> <br/>
        <span style="color:#BB1506">
            <i class="fas fa-exclamation-triangle fa-sm"></i> 
            <?php esc_html_e("Review templates and local storages after import to ensure correct path values.", 'gamb-wp-migrator'); ?>
        </span>
    </p>
    <div class="float-right" >
        <input 
            type="button" 
            class="button secondary hollow small" 
            value="<?php esc_attr_e("Cancel", 'gamb-wp-migrator') ?>"
            onclick="tb_remove();" 
        >&nbsp;
        <input 
            type="button" 
            class="button primary small" 
            value="<?php esc_attr_e("Run Import", 'gamb-wp-migrator') ?>"
            onclick="DupPro.Tools.ImportProcess();" 
            title="<?php esc_attr_e("Process the Import File.", 'gamb-wp-migrator') ?>"
        >
    </div>
</div>

<script>
DupPro.Tools.ImportProcess = function () 
{
    jQuery('#dup-tools-form-import').submit();
}

DupPro.Tools.ImportDialog = function () 
{
    var url = "#TB_inline?width=610&height=300&inlineId=modal-window-import";
    tb_show("<?php esc_html_e("Import GambWPMigrator Pro Data?", 'gamb-wp-migrator') ?>", url);
    jQuery('#TB_window').addClass(<?php echo json_encode(GAMB_WP_MIGRATOR_UI_Dialog::TB_WINDOW_CLASS); ?>);
    return false;
}   

//PAGE INIT
jQuery(document).ready(function ($) 
{
    DupPro.Tools.ChangeImportButtonState = function()
    {
        var filename = $('#import-file').val();
        var disabled = (filename == '');

        disabled = disabled || 
            (
                !document.getElementById('import-templates').checked && 
                !document.getElementById('import-storages').checked && 
                !document.getElementById('import-schedules').checked && 
                !document.getElementById('import-settings').checked
            );

        $('#import-button').prop('disabled', disabled);
    }

    DupPro.Tools.SchedulesClicked = function()
    {
        if(document.getElementById('import-schedules').checked)
        {
            document.getElementById('import-templates').checked = true;
            document.getElementById('import-storages').checked = true;
            document.getElementById('import-templates').disabled = true;
            document.getElementById('import-storages').disabled = true;
        }
        else {
            document.getElementById('import-templates').disabled = false;
            document.getElementById('import-storages').disabled = false;
        }
    }

    $("#dpro-tools-import-panel").on("change", "#import-file", function() { DupPro.Tools.ChangeImportButtonState(); });
});
</script>
