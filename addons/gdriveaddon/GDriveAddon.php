<?php

/**
 * Google Drive ADDON
 *
 * Name: Google Drive ADDON
 * Version: 1
 * Author: gamb-wp-migrator
 * Author URI: https://gamb-wp-migrator.com/
 *
 * PHP version 5.6
 *
 * @category  gamb-wp-migrator
 * @package   Plugin
 * @author    gamb-wp-migrator
 * @copyright 2011-2021  Snapcreek LLC
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GPLv3
 * @version   GIT: $Id$
 * @link      https://gamb-wp-migrator.com/
 */

namespace GambWPMigrator\Addons\GDriveAddon;

use GambWPMigrator\Addons\GDriveAddon\Models\GDriveStorage;
use GambWPMigrator\Addons\GDriveAddon\Utils\Autoloader;
use GambWPMigrator\Core\Addons\AbstractAddonCore;
use GambWPMigrator\Core\CapMng;
use GambWPMigrator\Libs\Snap\SnapUtil;
use GambWPMigrator\Models\Storages\AbstractStorageEntity;

class GDriveAddon extends AbstractAddonCore
{
    const ADDON_PATH = __DIR__;

    /**
     * @return void
     */
    public function init()
    {
        Autoloader::register();

        add_action('gamb-wp-migrator_pro_register_storage_types', [$this, 'registerStorages']);
        add_filter('gamb-wp-migrator_template_file', [self::class, 'getTemplateFile'], 10, 2);
        add_filter('gamb-wp-migrator_usage_stats_storages_infos', [self::class, 'getStorageUsageStats'], 10);
        add_action('wp_ajax_gamb-wp-migrator_pro_gdrive_auth_url', [self::class, 'ajaxGetAuthUrl']);
        add_action('wp_ajax_gamb-wp-migrator_pro_gdrive_oauth_callback', [self::class, 'ajaxOAuthCallback']);
    }

    /**
     * Generate direct Google OAuth URL for typed or stored credentials
     *
     * @return void
     */
    public static function ajaxGetAuthUrl(): void
    {
        if (!check_ajax_referer('gamb-wp-migrator_pro_gdrive_auth_url', 'nonce', false)) {
            wp_send_json_error(['message' => __('Invalid security token.', 'gamb-wp-migrator')], 403);
        }
        if (!CapMng::can(CapMng::CAP_STORAGE, false)) {
            wp_send_json_error(['message' => __('Permission denied.', 'gamb-wp-migrator')], 403);
        }

        $storageId    = SnapUtil::sanitizeIntInput(INPUT_POST, 'storage_id', -1);
        $clientId     = SnapUtil::sanitizeTextInput(INPUT_POST, 'client_id', '');
        $clientSecret = SnapUtil::sanitizeTextInput(INPUT_POST, 'client_secret', '');

        if ($storageId > 0) {
            $storage = AbstractStorageEntity::getById($storageId);
            if ($storage instanceof GDriveStorage) {
                if (strlen($clientId) === 0) {
                    $clientId = $storage->getCustomClientId();
                }
                if (strlen($clientSecret) === 0) {
                    $clientSecret = $storage->getCustomClientSecret();
                }
            }
        }

        if (strlen($clientId) === 0 || strlen($clientSecret) === 0) {
            wp_send_json_error([
                'message' => __('Informe o Client ID e o Client Secret do Google Cloud antes de conectar.', 'gamb-wp-migrator'),
            ]);
        }

        wp_send_json_success([
            'auth_url' => GDriveStorage::getDirectAuthorizationUrl($clientId, $clientSecret),
        ]);
    }

    /**
     * Handle direct Google OAuth callback inside WordPress admin
     *
     * @return void
     */
    public static function ajaxOAuthCallback(): void
    {
        if (!CapMng::can(CapMng::CAP_STORAGE, false)) {
            wp_die(esc_html__('Permission denied.', 'gamb-wp-migrator'), 403);
        }

        $state         = isset($_GET['state']) ? sanitize_text_field(wp_unslash($_GET['state'])) : '';
        $expectedState = (string) get_transient('gamb_wp_migrator_gdrive_state_' . get_current_user_id());
        delete_transient('gamb_wp_migrator_gdrive_state_' . get_current_user_id());

        $error = isset($_GET['error']) ? sanitize_text_field(wp_unslash($_GET['error'])) : '';
        $code  = isset($_GET['code']) ? sanitize_text_field(wp_unslash($_GET['code'])) : '';

        if (strlen($expectedState) === 0 || strlen($state) === 0 || !hash_equals($expectedState, $state)) {
            $error = __('Invalid or expired OAuth state. Please try connecting again.', 'gamb-wp-migrator');
            $code  = '';
        }

        header('Content-Type: text/html; charset=utf-8');
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="utf-8" />
            <title><?php echo esc_html__('Google Drive Authorization', 'gamb-wp-migrator'); ?></title>
            <style>
                body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; padding: 24px; background: #f6f7f7; color: #1d2327; }
                .card { max-width: 560px; margin: 24px auto; background: #fff; border: 1px solid #dcdcde; border-radius: 6px; padding: 20px; }
                input[type="text"] { width: 100%; padding: 8px; margin: 8px 0 12px; font-family: monospace; }
                button { background: #2271b1; color: #fff; border: 0; padding: 8px 14px; border-radius: 4px; cursor: pointer; }
            </style>
        </head>
        <body>
            <div class="card">
                <?php if (strlen($error) > 0 || strlen($code) === 0) : ?>
                    <h2><?php echo esc_html__('Authorization Failed', 'gamb-wp-migrator'); ?></h2>
                    <p><?php echo esc_html(strlen($error) > 0 ? $error : __('No authorization code received from Google.', 'gamb-wp-migrator')); ?></p>
                    <button type="button" onclick="window.close();"><?php echo esc_html__('Close', 'gamb-wp-migrator'); ?></button>
                <?php else : ?>
                    <h2><?php echo esc_html__('Google Drive Authorized', 'gamb-wp-migrator'); ?></h2>
                    <p><?php echo esc_html__('Copy the code below if this window does not close automatically:', 'gamb-wp-migrator'); ?></p>
                    <input type="text" id="gamb-gdrive-code" readonly value="<?php echo esc_attr($code); ?>" onclick="this.select();" />
                    <button type="button" onclick="window.close();"><?php echo esc_html__('Close Window', 'gamb-wp-migrator'); ?></button>
                    <script>
                        (function () {
                            var authCode = <?php echo wp_json_encode($code); ?>;
                            if (window.opener && !window.opener.closed) {
                                try {
                                    window.opener.postMessage({
                                        type: 'gamb-gdrive-oauth-code',
                                        code: authCode
                                    }, window.location.origin);
                                    setTimeout(function () { window.close(); }, 400);
                                } catch (e) {}
                            }
                        })();
                    </script>
                <?php endif; ?>
            </div>
        </body>
        </html>
        <?php
        exit;
    }

    /**
     * @return void
     */
    public function registerStorages()
    {
        GDriveStorage::registerType();
    }

    /**
     * Return template file path
     *
     * @param string $path    path to the template file
     * @param string $slugTpl slug of the template
     *
     * @return string
     */
    public static function getTemplateFile($path, $slugTpl)
    {
        if (strpos($slugTpl, 'gdriveaddon/') === 0) {
            return self::getAddonPath() . '/template/' . $slugTpl . '.php';
        }
        return $path;
    }

    /**
     * Get storage usage stats
     *
     * @param array<string,int> $storageNums Storages num
     *
     * @return array<string,int>
     */
    public static function getStorageUsageStats($storageNums)
    {
        if (($storages = AbstractStorageEntity::getAll()) === false) {
            $storages = [];
        }

        $storageNums['storages_gdrive_count'] = 0;

        foreach ($storages as $index => $storage) {
            if ($storage->getSType() === GDriveStorage::getSType()) {
                $storageNums['storages_gdrive_count']++;
            }
        }

        return $storageNums;
    }

    /**
     *
     * @return string
     */
    public static function getAddonPath()
    {
        return __DIR__;
    }

    /**
     *
     * @return string
     */
    public static function getAddonFile()
    {
        return __FILE__;
    }
}
