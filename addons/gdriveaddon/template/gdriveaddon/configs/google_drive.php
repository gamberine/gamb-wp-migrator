<?php

/**
 * gamb-wp-migrator messages sections
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Addons\GDriveAddon\Models\GDriveStorage;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 * @var GDriveStorage $storage
 */
$storage = $tplData["storage"];
/** @var string */
$storageFolder = $tplData["storageFolder"];
/** @var int */
$maxPackages =  $tplData["maxPackages"];
/** @var string */
$clientId = $tplData["clientId"] ?? '';
/** @var bool */
$hasClientSecret = !empty($tplData["hasClientSecret"]);
/** @var string */
$redirectUri = $tplData["redirectUri"] ?? '';
/** @var \Vendorgamb-wp-migrator\Google\Service\Drive\User $userInfo */
$userInfo = $tplData["userInfo"];
/** @var string */
$quotaString = $tplData["quotaString"];

$tplMng->render('admin_pages/storages/parts/provider_head');
?>
<tr>
    <td class="dpro-sub-title" colspan="2"><b><?php esc_html_e("Google Cloud OAuth Credentials", 'gamb-wp-migrator'); ?></b></td>
</tr>
<tr>
    <th scope="row"><label for="gdrive_client_id"><?php esc_html_e("Client ID", 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="gdrive_client_id"
            name="gdrive_client_id"
            type="text"
            class="dup-empty-field-on-submit"
            style="width:100%; max-width:460px"
            autocomplete="off"
            value="<?php echo esc_attr($clientId); ?>"
            placeholder="000000000000-xxxxxxxx.apps.googleusercontent.com"
        />
    </td>
</tr>
<tr>
    <th scope="row"><label for="gdrive_client_secret"><?php esc_html_e("Client Secret", 'gamb-wp-migrator'); ?></label></th>
    <td>
        <input
            id="gdrive_client_secret"
            name="gdrive_client_secret"
            type="password"
            class="dup-empty-field-on-submit"
            style="width:100%; max-width:460px"
            autocomplete="off"
            value=""
            placeholder="<?php echo esc_attr($hasClientSecret ? str_repeat('*', 24) : ''); ?>"
        />
        <p class="description">
            <?php esc_html_e('Configured directly via your Google Cloud OAuth 2.0 Web Application credentials (no external proxy required).', 'gamb-wp-migrator'); ?>
        </p>
    </td>
</tr>
<tr>
    <th scope="row"><label for="gdrive_redirect_uri"><?php esc_html_e("Authorized Redirect URI", 'gamb-wp-migrator'); ?></label></th>
    <td>
        <div class="horizontal-input-row">
            <input
                id="gdrive_redirect_uri"
                type="text"
                readonly
                style="width:100%; max-width:460px"
                value="<?php echo esc_attr($redirectUri); ?>"
                onclick="this.select();"
            />
            <button
                type="button"
                class="button secondary hollow small"
                data-dup-copy-value="<?php echo esc_attr($redirectUri); ?>"
            >
                <i class="far fa-copy"></i> <?php esc_html_e('Copy', 'gamb-wp-migrator'); ?>
            </button>
        </div>
        <p class="description">
            <?php esc_html_e('Add this exact Redirect URI to your OAuth 2.0 Client in Google Cloud Console.', 'gamb-wp-migrator'); ?>
        </p>
    </td>
</tr>
<tr>
    <th scope="row"><label for=""><?php esc_html_e("Authorization", 'gamb-wp-migrator'); ?></label></th>
    <td>
    <?php if (!$storage->isAuthorized()) : ?>
            <div class='gdrive-authorization-state' id="gdrive-state-unauthorized">
                <!-- CONNECT -->
                <div id="dpro-gdrive-connect-btn-area">
                    <button
                        id="dpro-gdrive-connect-btn"
                        type="button"
                        class="button secondary hollow"
                        onclick="DupPro.Storage.GDrive.GoogleGetAuthUrl();"
                    >
                        <i class="fa fa-plug"></i> <?php esc_html_e('Connect to Google Drive', 'gamb-wp-migrator'); ?>
                        <img
                            src="<?php echo esc_url(GambWPMigrator_PRO_IMG_URL . '/google-drive.svg'); ?>"
                            style='vertical-align: middle; margin:-2px 0 0 3px; height:18px; width:18px'
                        />
                    </button>
                </div>
                <div class="authorization-state" id="dpro-gdrive-connect-progress">
                    <div style="padding:10px">
                        <i class="fas fa-circle-notch fa-spin"></i> <?php esc_html_e('Getting Google Drive Request Token...', 'gamb-wp-migrator'); ?>
                    </div>
                </div>

                <!-- STEPS -->
                <div id="dpro-gdrive-steps">
                    <div class="storage-auth-step">
                        <p>
                            <b><?php esc_html_e('Step 1:', 'gamb-wp-migrator'); ?></b>&nbsp;
                            <?php
                            esc_html_e(
                                "gamb-wp-migrator needs to authorize Google Drive. Make sure to allow all required permissions.",
                                'gamb-wp-migrator'
                            ); ?>
                        </p>
                        <div class="auth-code-popup-note">
                            <?php esc_html_e(
                                'Note: Clicking the button below will open a new tab/window. Please be sure your browser does not block popups.',
                                'gamb-wp-migrator'
                            ); ?>
                            <?php esc_html_e(
                                'If a new tab/window does not open check your browsers address bar to allow popups from this URL.',
                                'gamb-wp-migrator'
                            ); ?>
                        </div>
                        <button 
                             id="gdrive-auth-window-button" 
                             class="button secondary hollow margin-bottom-0" 
                             onclick="DupPro.Storage.GDrive.OpenAuthPage(); return false;"
                         >
                            <i class="fa fa-user"></i> <?php esc_html_e("Authorize Google Drive", 'gamb-wp-migrator'); ?>
                        </button>
                    </div>

                    <div class="storage-auth-step">
                        <p>
                            <b><?php esc_html_e('Step 2:', 'gamb-wp-migrator'); ?></b>
                            <?php esc_html_e("Paste code from Google authorization page.", 'gamb-wp-migrator'); ?>
                        </p>
                        <input style="width:400px" id="gdrive-auth-code" name="gdrive-auth-code" type="text"/>
                    </div>

                    <div class="storage-auth-step">
                        <p>
                            <b><?php esc_html_e('Step 3:', 'gamb-wp-migrator'); ?></b>
                            <?php esc_html_e('Finalize Google Drive setup by clicking the "Finalize Setup" button.', 'gamb-wp-migrator') ?>
                        </p>
                        <button
                            id="gdrive-finalize-setup"
                            type="button"
                            class="button secondary margin-bottom-0"
                        >
                            <i class="fa fa-check-square"></i> <?php esc_html_e('Finalize Setup', 'gamb-wp-migrator'); ?>
                        </button>
                    </div>
                </div>
            </div>
    <?php else : ?>
            <div class='gdrive-authorization-state' id="gdrive-state-authorized" style="margin-top:-10px">
            <?php if ($userInfo != null) : ?>
                <h3>
                    <?php esc_html_e('Google Drive Account', 'gamb-wp-migrator'); ?><br/>
                    <i class="dpro-edit-info">
                        <?php esc_html_e('gamb-wp-migrator has been authorized to access this user\'s Google Drive account', 'gamb-wp-migrator'); ?>
                    </i>
                </h3>
                <div id="gdrive-account-info">
                    <label><?php esc_html_e('Name', 'gamb-wp-migrator'); ?>:</label>
                    <?php echo esc_html($userInfo->getDisplayName()); ?><br/>

                    <label><?php esc_html_e('Email', 'gamb-wp-migrator'); ?>:</label> <?php echo esc_html($userInfo->getEmailAddress()); ?>
                    <?php if (strlen($quotaString) > 0) { ?>
                        <br>
                        <label><?php esc_html_e('Quota', 'gamb-wp-migrator'); ?>:</label> <?php echo esc_html($quotaString); ?>
                    <?php } ?>
                </div><br/>
            <?php else : ?>
                <div><?php esc_html_e('Error retrieving user information.', 'gamb-wp-migrator'); ?></div>
            <?php endif ?>

                <button
                    id="dup-gdrive-cancel-authorization"
                    type="button"
                    class="button secondary hollow"
                >
                    <?php esc_html_e('Cancel Authorization', 'gamb-wp-migrator'); ?>
                </button><br/>
                <i class="dpro-edit-info">
                    <?php
                    esc_html_e(
                        'Disassociates storage provider with the Google Drive account. Will require re-authorization.',
                        'gamb-wp-migrator'
                    ); ?>
                </i>
            </div>
    <?php endif ?>
    </td>
</tr>
<tr>
    <th scope="row">
        <label for="_gdrive_storage_folder">
            <?php esc_html_e("Storage Folder", 'gamb-wp-migrator'); ?>
        </label>
    </th>
    <td>
        <div class="horizontal-input-row">
            <label for="_gdrive_storage_folder">
                <b>//Google Drive/</b>
            </label>
            <input
                id="_gdrive_storage_folder"
                name="_gdrive_storage_folder"
                type="text"
                value="<?php echo esc_attr($storageFolder); ?>"
                class="dpro-storeage-folder-path"
            >
        </div>
        <p>
            <i>
                <?php
                esc_html_e(
                    "Folder where backups will be stored. This should be unique for each web-site using gamb-wp-migrator.",
                    'gamb-wp-migrator'
                ); ?>
            </i>
            <?php
            $tipContent = __(
                'If the directory path above is already in Google Drive before connecting then a duplicate folder name will be made in the same path.',
                'gamb-wp-migrator'
            ) . ' google_drive.php' . __('This is because the plugin only has rights to folders it creates.', 'gamb-wp-migrator');
            ?>
            <i
                class="fa-solid fa-question-circle fa-sm dark-gray-color"
                data-tooltip-title="<?php esc_attr_e("Storage Folder Notice", 'gamb-wp-migrator'); ?>"
                data-tooltip="<?php esc_attr($tipContent); ?>"
                >
            </i>

        </p>
    </td>
</tr>
<tr>
    <th scope="row"><label for=""><?php esc_html_e("Max Backups", 'gamb-wp-migrator'); ?></label></th>
    <td>
        <div class="horizontal-input-row">
            <input
                id="gdrive_max_files"
                name="gdrive_max_files"
                type="number"
                value="<?php echo (int) $maxPackages; ?>"
                min="0"
                maxlength="4"
                data-parsley-errors-container="#gdrive_max_files_error_container"
                data-parsley-required="true"
                data-parsley-type="number"
                data-parsley-min="0"
            >&nbsp;
            <label for="gdrive_max_files">
                <?php esc_html_e("Number of Backups to keep in folder.", 'gamb-wp-migrator'); ?> <br/>
            </label>
        </div>
        <?php $tplMng->render('admin_pages/storages/parts/max_backups_description'); ?>
        <div id="gdrive_max_files_error_container" class="gamb-wp-migrator-error-container"></div>
    </td>
</tr>
<?php
$tplMng->render('admin_pages/storages/parts/provider_foot');

// Alerts for Google Drive
$alertConnStatus          = new GAMB_WP_MIGRATOR_UI_Dialog();
$alertConnStatus->title   = __('Google Drive Authorization Error', 'gamb-wp-migrator');
$alertConnStatus->message = ''; // javascript inserted message
$alertConnStatus->initAlert();

?>
<script>
    jQuery(document).ready(function ($) {
        DupPro.Storage.GDrive = DupPro.Storage.GDrive || {};

        $('#dup-gdrive-cancel-authorization').click(function (event) {
            event.stopPropagation();
            DupPro.Storage.RevokeAuth(<?php echo (int) $storage->getId(); ?>);
        });

        DupPro.Storage.GDrive.AuthUrl = '';

        window.addEventListener('message', function (event) {
            if (event.origin !== window.location.origin) {
                return;
            }
            if (event.data && event.data.type === 'gamb-gdrive-oauth-code' && event.data.code) {
                $('#gdrive-auth-code').val(event.data.code);
            }
        });

        DupPro.Storage.GDrive.GoogleGetAuthUrl = function ()
        {
            var clientId = $.trim($('#gdrive_client_id').val());
            var clientSecret = $.trim($('#gdrive_client_secret').val());

            $('#dpro-gdrive-connect-btn-area').hide();
            $('#dpro-gdrive-connect-progress').show();

            $.post(
                ajaxurl,
                {
                    action: 'gamb-wp-migrator_pro_gdrive_auth_url',
                    nonce: '<?php echo esc_js(wp_create_nonce('gamb-wp-migrator_pro_gdrive_auth_url')); ?>',
                    storage_id: <?php echo (int) $storage->getId(); ?>,
                    client_id: clientId,
                    client_secret: clientSecret
                }
            ).done(function (response) {
                $('#dpro-gdrive-connect-progress').hide();
                if (response && response.success && response.data && response.data.auth_url) {
                    DupPro.Storage.GDrive.AuthUrl = response.data.auth_url;
                    $('#dpro-gdrive-steps').show();
                } else {
                    $('#dpro-gdrive-connect-btn-area').show();
                    var errMsg = (response && response.data && response.data.message)
                        ? response.data.message
                        : '<?php echo esc_js(__('Unable to build Google Drive authorization URL.', 'gamb-wp-migrator')); ?>';
                    DupPro.addAdminMessage(errMsg, 'error');
                }
            }).fail(function () {
                $('#dpro-gdrive-connect-progress').hide();
                $('#dpro-gdrive-connect-btn-area').show();
                DupPro.addAdminMessage('<?php echo esc_js(__('AJAX error requesting Google Drive OAuth URL.', 'gamb-wp-migrator')); ?>', 'error');
            });
        }

        DupPro.Storage.GDrive.OpenAuthPage = function ()
        {
            if (!DupPro.Storage.GDrive.AuthUrl) {
                DupPro.Storage.GDrive.GoogleGetAuthUrl();
                return;
            }
            window.open(DupPro.Storage.GDrive.AuthUrl, 'gambGDriveOAuth', 'width=640,height=720');
        }

        $('#gdrive-finalize-setup').click(function (event) {
            event.stopPropagation();

            if ($('#gdrive-auth-code').val().length > 5) {
                DupPro.Storage.PrepareForSubmit();

                DupPro.Storage.Authorize(
                    <?php echo (int) $storage->getId(); ?>,
                    <?php echo (int) $storage->getSType(); ?>,
                    {
                        'name': $('#name').val(),
                        'notes': $('#notes').val(),
                        'storage_folder': $('#_gdrive_storage_folder').val(),
                        'max_packages': $('#gdrive_max_files').val(),
                        'client_id': $('#gdrive_client_id').val(),
                        'client_secret': $('#gdrive_client_secret').val(),
                        'auth_code' : $('#gdrive-auth-code').val()
                    }
                );
            } else {
                <?php $alertConnStatus->showAlert(); ?>
                let alertMsg = "<i class='fas fa-exclamation-triangle'></i> " +
                    "<?php esc_html_e('Please enter your Google Drive authorization code!', 'gamb-wp-migrator'); ?>";
                <?php $alertConnStatus->updateMessage("alertMsg"); ?>
            }

            return false;
        });
    });
</script>
