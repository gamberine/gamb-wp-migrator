<?php

/**
 * Helper for shared Hostinger plugin detection, installation, activation, and auth validation.
 *
 * @package   gamb-wp-migrator
 */

namespace GambWPMigrator\Addons\HostingerAddon\Utils;

use WP_Error;

defined('ABSPATH') || exit;

class HostingerPluginHelper
{
    const DEFAULT_PLUGIN_SLUG = 'hostinger';
    const AUTH_TRANSIENT_PREFIX = 'gamb_wp_migrator_hostinger_auth_';
    const HOSTINGER_API_WEBSITES_URL = 'https://developers.hostinger.com/api/hosting/v1/websites';

    /**
     * Supported Hostinger plugins catalog.
     *
     * @return array<string, array{label:string, plugin_file:string, default_admin_page:string, description:string}>
     */
    public static function getSupportedPlugins(): array
    {
        return [
            'hostinger' => [
                'label'              => __('Hostinger Tools (hostinger)', 'gamb-wp-migrator'),
                'plugin_file'        => 'hostinger/hostinger.php',
                'default_admin_page' => 'hostinger',
                'description'        => __('Plugin oficial Hostinger Tools para administração e integração do site.', 'gamb-wp-migrator'),
            ],
            'hostinger-easy-onboarding' => [
                'label'              => __('Hostinger Easy Onboarding (hostinger-easy-onboarding)', 'gamb-wp-migrator'),
                'plugin_file'        => 'hostinger-easy-onboarding/hostinger-easy-onboarding.php',
                'default_admin_page' => 'hostinger',
                'description'        => __('Plugin oficial Hostinger Hub / Onboarding para conexão e painel.', 'gamb-wp-migrator'),
            ],
        ];
    }

    /**
     * Normalize requested plugin slug against supported catalog.
     *
     * @param string $slug Requested plugin slug
     *
     * @return string
     */
    public static function normalizeSlug(string $slug): string
    {
        $slug    = sanitize_key($slug);
        $plugins = self::getSupportedPlugins();
        return isset($plugins[$slug]) ? $slug : self::DEFAULT_PLUGIN_SLUG;
    }

    /**
     * Resolve actual plugin main file path if installed.
     *
     * @param string $slug Plugin slug
     *
     * @return string|false
     */
    public static function resolveInstalledPluginFile(string $slug)
    {
        $slug    = self::normalizeSlug($slug);
        $catalog = self::getSupportedPlugins();
        $default = $catalog[$slug]['plugin_file'];

        if (!function_exists('get_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $allPlugins = get_plugins();
        if (isset($allPlugins[$default])) {
            return $default;
        }

        $folderPlugins = get_plugins('/' . $slug);
        if (!empty($folderPlugins)) {
            $firstFile = array_key_first($folderPlugins);
            if (is_string($firstFile) && $firstFile !== '') {
                return $slug . '/' . $firstFile;
            }
        }

        if (file_exists(WP_PLUGIN_DIR . '/' . $default)) {
            return $default;
        }

        return false;
    }

    /**
     * Detect whether the Hostinger plugin has an active authentication/connection in WordPress.
     *
     * @param string $slug Plugin slug
     *
     * @return array{authenticated:bool, source:string, details:string}
     */
    public static function detectPluginAuthentication(string $slug): array
    {
        $slug       = self::normalizeSlug($slug);
        $pluginFile = self::resolveInstalledPluginFile($slug);
        if ($pluginFile === false || !is_plugin_active($pluginFile)) {
            return [
                'authenticated' => false,
                'source'        => 'plugin_inactive',
                'details'       => __('Plugin Hostinger não está instalado ou ativo.', 'gamb-wp-migrator'),
            ];
        }

        $verifiedState = get_transient(self::AUTH_TRANSIENT_PREFIX . $slug . '_' . get_current_user_id());
        if (is_array($verifiedState) && !empty($verifiedState['verified'])) {
            return [
                'authenticated' => true,
                'source'        => (string) ($verifiedState['source'] ?? 'verified_session'),
                'details'       => (string) ($verifiedState['details'] ?? __('Autenticação Hostinger validada.', 'gamb-wp-migrator')),
            ];
        }

        $tokenOptions = [
            'hostinger_api_token',
            'hostinger_token',
            'hostinger_jwt_token',
            'hostinger_hub_token',
            'hostinger_access_token',
        ];
        foreach ($tokenOptions as $optionName) {
            $val = get_option($optionName, '');
            if (is_string($val) && trim($val) !== '') {
                return [
                    'authenticated' => true,
                    'source'        => 'wp_option:' . $optionName,
                    'details'       => __('Token de autenticação detectado no plugin Hostinger.', 'gamb-wp-migrator'),
                ];
            }
        }

        $flagOptions = [
            'hostinger_hub_connected',
            'hostinger_is_connected',
            'hostinger_onboarding_completed',
        ];
        foreach ($flagOptions as $optionName) {
            $val = get_option($optionName, false);
            if ($val === true || $val === '1' || $val === 1 || $val === 'yes' || $val === 'true') {
                return [
                    'authenticated' => true,
                    'source'        => 'wp_option:' . $optionName,
                    'details'       => __('Conexão com a conta Hostinger detectada no WordPress.', 'gamb-wp-migrator'),
                ];
            }
        }

        $filtered = apply_filters('gamb_wp_migrator_hostinger_is_authenticated', false, $slug, $pluginFile);
        if ($filtered === true) {
            return [
                'authenticated' => true,
                'source'        => 'filter',
                'details'       => __('Autenticação Hostinger confirmada por integração ativa.', 'gamb-wp-migrator'),
            ];
        }

        return [
            'authenticated' => false,
            'source'        => 'pending',
            'details'       => __('Plugin ativo, aguardando autenticação/conexão com a conta Hostinger.', 'gamb-wp-migrator'),
        ];
    }

    /**
     * Resolve best wp-admin URL for the installed Hostinger plugin screen.
     *
     * @param string $slug Plugin slug
     *
     * @return string
     */
    public static function getPluginAdminUrl(string $slug): string
    {
        $slug    = self::normalizeSlug($slug);
        $catalog = self::getSupportedPlugins();
        $page    = $catalog[$slug]['default_admin_page'];

        global $menu, $submenu;
        $candidates = ['hostinger', 'hostinger-tools', 'hostinger-onboarding'];
        if (is_array($menu)) {
            foreach ($menu as $item) {
                if (isset($item[2]) && in_array($item[2], $candidates, true)) {
                    $page = (string) $item[2];
                    break;
                }
            }
        }
        if (is_array($submenu)) {
            foreach ($candidates as $candidate) {
                if (isset($submenu[$candidate]) && is_array($submenu[$candidate])) {
                    $page = $candidate;
                    break;
                }
            }
        }

        return admin_url('admin.php?page=' . rawurlencode($page));
    }

    /**
     * Return full status payload for UI and backend checks.
     *
     * @param string $slug Plugin slug
     *
     * @return array<string, mixed>
     */
    public static function getPluginStatus(string $slug): array
    {
        $slug       = self::normalizeSlug($slug);
        $catalog    = self::getSupportedPlugins();
        $meta       = $catalog[$slug];
        $pluginFile = self::resolveInstalledPluginFile($slug);
        $installed  = ($pluginFile !== false);
        $active     = ($installed && is_plugin_active($pluginFile));
        $auth       = self::detectPluginAuthentication($slug);

        return [
            'slug'                 => $slug,
            'label'                => $meta['label'],
            'description'          => $meta['description'],
            'plugin_file'          => $installed ? $pluginFile : $meta['plugin_file'],
            'installed'            => $installed,
            'active'               => $active,
            'authenticated'        => $auth['authenticated'],
            'auth_source'          => $auth['source'],
            'auth_details'         => $auth['details'],
            'can_install'          => current_user_can('install_plugins'),
            'can_activate'         => current_user_can('activate_plugins'),
            'installer_modal_url'  => admin_url(
                'plugin-install.php?tab=plugin-information&plugin=' . rawurlencode($slug) . '&TB_iframe=true&width=780&height=560'
            ),
            'installer_search_url' => admin_url(
                'plugin-install.php?s=' . rawurlencode($slug) . '&tab=search&type=term'
            ),
            'plugin_admin_url'     => self::getPluginAdminUrl($slug),
        ];
    }

    /**
     * Install (if needed) and activate the selected Hostinger plugin via WordPress core upgrader.
     *
     * @param string $slug Plugin slug
     *
     * @return array<string, mixed>|WP_Error
     */
    public static function installAndActivatePlugin(string $slug)
    {
        $slug = self::normalizeSlug($slug);
        if (!function_exists('get_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $pluginFile = self::resolveInstalledPluginFile($slug);
        if ($pluginFile === false) {
            if (!current_user_can('install_plugins')) {
                return new WP_Error(
                    'hostinger_install_forbidden',
                    __('Você não tem permissão (install_plugins) para instalar o plugin Hostinger.', 'gamb-wp-migrator')
                );
            }

            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
            require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';

            $api = plugins_api(
                'plugin_information',
                [
                    'slug'   => $slug,
                    'fields' => [
                        'short_description' => false,
                        'sections'          => false,
                        'requires'          => false,
                        'rating'            => false,
                        'ratings'           => false,
                        'downloaded'        => false,
                        'last_updated'      => false,
                        'added'             => false,
                        'tags'              => false,
                        'compatibility'     => false,
                        'homepage'          => false,
                        'donate_link'       => false,
                    ],
                ]
            );

            if (is_wp_error($api)) {
                return $api;
            }
            if (!is_object($api) || empty($api->download_link)) {
                return new WP_Error(
                    'hostinger_api_missing_download',
                    __('Não foi possível obter o link oficial de download do plugin Hostinger.', 'gamb-wp-migrator')
                );
            }

            $skin     = new \Automatic_Upgrader_Skin();
            $upgrader = new \Plugin_Upgrader($skin);
            ob_start();
            try {
                $result = $upgrader->install($api->download_link);
            } finally {
                ob_end_clean();
            }

            if (is_wp_error($result)) {
                return $result;
            }
            if ($result !== true) {
                $skinError = method_exists($skin, 'get_errors') ? $skin->get_errors() : null;
                if (is_wp_error($skinError) && $skinError->has_errors()) {
                    return $skinError;
                }
                return new WP_Error(
                    'hostinger_install_failed',
                    __('Falha ao instalar o plugin Hostinger pelo instalador do WordPress.', 'gamb-wp-migrator')
                );
            }

            wp_clean_plugins_cache(true);
            $pluginFile = self::resolveInstalledPluginFile($slug);
            if ($pluginFile === false) {
                return new WP_Error(
                    'hostinger_plugin_not_found_after_install',
                    __('O plugin foi instalado, mas o arquivo principal não foi localizado.', 'gamb-wp-migrator')
                );
            }
        }

        if (!is_plugin_active($pluginFile)) {
            if (!current_user_can('activate_plugins')) {
                return new WP_Error(
                    'hostinger_activate_forbidden',
                    __('Você não tem permissão (activate_plugins) para ativar o plugin Hostinger.', 'gamb-wp-migrator')
                );
            }

            $activated = activate_plugin($pluginFile);
            if (is_wp_error($activated)) {
                return $activated;
            }
        }

        return self::getPluginStatus($slug);
    }

    /**
     * Validate Hostinger authentication via WordPress plugin state or optional Hostinger API token.
     *
     * @param string $slug     Plugin slug
     * @param string $apiToken Optional Hostinger API token
     *
     * @return array<string, mixed>|WP_Error
     */
    public static function validateAuthentication(string $slug, string $apiToken = '')
    {
        $slug       = self::normalizeSlug($slug);
        $pluginFile = self::resolveInstalledPluginFile($slug);
        if ($pluginFile === false || !is_plugin_active($pluginFile)) {
            return new WP_Error(
                'hostinger_plugin_required',
                __('Instale e ative o plugin Hostinger antes de validar a autenticação.', 'gamb-wp-migrator')
            );
        }

        $apiToken = trim($apiToken);
        if ($apiToken !== '') {
            $response = wp_remote_get(
                self::HOSTINGER_API_WEBSITES_URL,
                [
                    'timeout' => 15,
                    'headers' => [
                        'Authorization' => 'Bearer ' . $apiToken,
                        'Accept'        => 'application/json',
                    ],
                ]
            );

            if (is_wp_error($response)) {
                return new WP_Error(
                    'hostinger_api_request_failed',
                    sprintf(
                        __('Falha ao validar token na API Hostinger: %s', 'gamb-wp-migrator'),
                        $response->get_error_message()
                    )
                );
            }

            $httpCode = (int) wp_remote_retrieve_response_code($response);
            if ($httpCode < 200 || $httpCode >= 300) {
                return new WP_Error(
                    'hostinger_api_unauthorized',
                    sprintf(
                        __('A API da Hostinger recusou a autenticação (HTTP %d). Verifique o token informado.', 'gamb-wp-migrator'),
                        $httpCode
                    )
                );
            }

            set_transient(
                self::AUTH_TRANSIENT_PREFIX . $slug . '_' . get_current_user_id(),
                [
                    'verified' => true,
                    'source'   => 'hostinger_api_token',
                    'details'  => __('Token Hostinger validado junto à API oficial da Hostinger.', 'gamb-wp-migrator'),
                ],
                HOUR_IN_SECONDS
            );

            return self::getPluginStatus($slug);
        }

        $detected = self::detectPluginAuthentication($slug);
        if ($detected['authenticated']) {
            return self::getPluginStatus($slug);
        }

        return new WP_Error(
            'hostinger_auth_pending',
            __('Autenticação ainda não detectada no plugin Hostinger. Conclua o login na tela do plugin ou valide com seu API Token da Hostinger.', 'gamb-wp-migrator')
        );
    }
}
