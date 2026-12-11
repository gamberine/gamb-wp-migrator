<?php

/**
 * Hostinger Direct SSH Storage Addon
 *
 * Name: Hostinger Direct ADDON
 * Version: 1.0.0
 * Author: Gamb
 * Author URI: https://github.com/gamberine
 * Requires addons: FtpAddon
 *
 * @package gamb-wp-migrator
 */

namespace GambWPMigrator\Addons\HostingerAddon;

use GambWPMigrator\Addons\HostingerAddon\Models\HostingerStorage;
use GambWPMigrator\Addons\HostingerAddon\Utils\HostingerPluginHelper;
use GambWPMigrator\Core\Addons\AbstractAddonCore;
use GambWPMigrator\Core\CapMng;
use GambWPMigrator\Libs\Snap\SnapUtil;
use GambWPMigrator\Models\Storages\AbstractStorageEntity;

defined('ABSPATH') || exit;

class HostingerAddon extends AbstractAddonCore
{
    const ADDON_PATH = __DIR__;

    /**
     * Register hooks and AJAX handlers.
     *
     * @return void
     */
    public function init()
    {
        add_action('gamb-wp-migrator_pro_register_storage_types', [$this, 'registerStorages']);
        add_filter('gamb-wp-migrator_template_file', [self::class, 'getTemplateFile'], 10, 2);
        add_filter('gamb-wp-migrator_usage_stats_storages_infos', [self::class, 'getStorageUsageStats'], 10);

        add_action('wp_ajax_gamb-wp-migrator_pro_hostinger_plugin_status', [self::class, 'ajaxPluginStatus']);
        add_action('wp_ajax_gamb-wp-migrator_pro_hostinger_install_plugin', [self::class, 'ajaxInstallPlugin']);
        add_action('wp_ajax_gamb-wp-migrator_pro_hostinger_validate_auth', [self::class, 'ajaxValidateAuth']);
    }

    /**
     * Register storage type.
     *
     * @return void
     */
    public function registerStorages()
    {
        HostingerStorage::registerType();
    }

    /**
     * Resolve template file path for hostingeraddon/*.
     *
     * @param string $path    Default path
     * @param string $slugTpl Template slug
     *
     * @return string
     */
    public static function getTemplateFile($path, $slugTpl)
    {
        if (strpos($slugTpl, 'hostingeraddon/') === 0) {
            return self::getAddonPath() . '/template/' . $slugTpl . '.php';
        }
        return $path;
    }

    /**
     * Get storage usage stats.
     *
     * @param array<string,int> $storageNums Storages count map
     *
     * @return array<string,int>
     */
    public static function getStorageUsageStats($storageNums)
    {
        if (($storages = AbstractStorageEntity::getAll()) === false) {
            $storages = [];
        }

        $storageNums['storages_hostinger_count'] = 0;
        foreach ($storages as $storage) {
            if ($storage->getSType() === HostingerStorage::getSType()) {
                $storageNums['storages_hostinger_count']++;
            }
        }

        return $storageNums;
    }

    /**
     * AJAX: inspect Hostinger plugin install/active/auth state.
     *
     * @return void
     */
    public static function ajaxPluginStatus(): void
    {
        self::guardAjaxRequest('gamb-wp-migrator_pro_hostinger_plugin_status');
        $slug = SnapUtil::sanitizeTextInput(INPUT_POST, 'plugin_slug', HostingerPluginHelper::DEFAULT_PLUGIN_SLUG);
        wp_send_json_success(HostingerPluginHelper::getPluginStatus($slug));
    }

    /**
     * AJAX: install and activate selected Hostinger plugin via WordPress core upgrader.
     *
     * @return void
     */
    public static function ajaxInstallPlugin(): void
    {
        self::guardAjaxRequest('gamb-wp-migrator_pro_hostinger_install_plugin');
        $slug   = SnapUtil::sanitizeTextInput(INPUT_POST, 'plugin_slug', HostingerPluginHelper::DEFAULT_PLUGIN_SLUG);
        $result = HostingerPluginHelper::installAndActivatePlugin($slug);

        if (is_wp_error($result)) {
            wp_send_json_error([
                'message' => $result->get_error_message(),
                'status'  => HostingerPluginHelper::getPluginStatus($slug),
            ]);
        }

        wp_send_json_success($result);
    }

    /**
     * AJAX: validate Hostinger authentication (via plugin state or Hostinger API token).
     *
     * @return void
     */
    public static function ajaxValidateAuth(): void
    {
        self::guardAjaxRequest('gamb-wp-migrator_pro_hostinger_validate_auth');
        $slug     = SnapUtil::sanitizeTextInput(INPUT_POST, 'plugin_slug', HostingerPluginHelper::DEFAULT_PLUGIN_SLUG);
        $apiToken = SnapUtil::sanitizeTextInput(INPUT_POST, 'api_token', '');
        $result   = HostingerPluginHelper::validateAuthentication($slug, $apiToken);

        if (is_wp_error($result)) {
            wp_send_json_error([
                'message' => $result->get_error_message(),
                'status'  => HostingerPluginHelper::getPluginStatus($slug),
            ]);
        }

        wp_send_json_success($result);
    }

    /**
     * Validate AJAX nonce and storage capability.
     *
     * @param string $nonceAction Nonce action key
     *
     * @return void
     */
    private static function guardAjaxRequest(string $nonceAction): void
    {
        if (!check_ajax_referer($nonceAction, 'nonce', false)) {
            wp_send_json_error(['message' => __('Token de segurança inválido.', 'gamb-wp-migrator')], 403);
        }
        if (!CapMng::can(CapMng::CAP_STORAGE, false)) {
            wp_send_json_error(['message' => __('Permissão insuficiente para gerenciar armazenamentos.', 'gamb-wp-migrator')], 403);
        }
    }

    /**
     * Return addon directory path.
     *
     * @return string
     */
    public static function getAddonPath()
    {
        return __DIR__;
    }

    /**
     * Return addon main file path.
     *
     * @return string
     */
    public static function getAddonFile()
    {
        return __FILE__;
    }
}
