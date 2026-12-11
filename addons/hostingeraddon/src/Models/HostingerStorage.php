<?php

/**
 * Hostinger Direct SSH storage entity reusing SFTPStorageAdapter.
 *
 * @package   gamb-wp-migrator
 */

namespace GambWPMigrator\Addons\HostingerAddon\Models;

use Exception;
use GambWPMigrator\Addons\FtpAddon\Models\SFTPStorageAdapter;
use GambWPMigrator\Addons\HostingerAddon\Utils\HostingerPluginHelper;
use GambWPMigrator\Libs\Snap\SnapUtil;
use GambWPMigrator\Models\DynamicGlobalEntity;
use GambWPMigrator\Models\Storages\AbstractStorageEntity;

/** @property SFTPStorageAdapter $adapter */
class HostingerStorage extends AbstractStorageEntity
{
    const DEFAULT_SSH_PORT                  = 65002;
    const DEFAULT_DOWNLOAD_CHUNK_SIZE_IN_MB = 10;

    /**
     * Get SFTP/SSH storage adapter.
     *
     * @return SFTPStorageAdapter
     */
    protected function getAdapter()
    {
        if ($this->adapter !== null) {
            return $this->adapter;
        }

        $this->adapter = new SFTPStorageAdapter(
            $this->config['server'],
            $this->config['port'],
            $this->config['username'],
            $this->config['password'],
            $this->config['storage_folder'],
            $this->config['private_key'],
            $this->config['private_key_password'],
            $this->config['timeout_in_secs']
        );

        return $this->adapter;
    }

    /**
     * Default configuration keys for Hostinger Direct SSH.
     *
     * @return array<string,scalar>
     */
    protected static function getDefaultConfig()
    {
        $config = parent::getDefaultConfig();
        return array_merge(
            $config,
            [
                'hostinger_plugin_slug' => HostingerPluginHelper::DEFAULT_PLUGIN_SLUG,
                'hostinger_auth_ok'     => false,
                'hostinger_api_token'   => '',
                'server'                => '',
                'port'                  => self::DEFAULT_SSH_PORT,
                'username'              => '',
                'password'              => '',
                'private_key'           => '',
                'private_key_password'  => '',
                'timeout_in_secs'       => 15,
            ]
        );
    }

    /**
     * Normalize integer config fields on wakeup.
     *
     * @return void
     */
    public function __wakeup()
    {
        parent::__wakeup();
        $this->config['port']            = (int) ($this->config['port'] ?? self::DEFAULT_SSH_PORT);
        $this->config['max_packages']    = (int) ($this->config['max_packages'] ?? 10);
        $this->config['timeout_in_secs'] = (int) ($this->config['timeout_in_secs'] ?? 15);
    }

    /**
     * Unique storage type ID.
     *
     * @return int
     */
    public static function getSType()
    {
        return 101;
    }

    /**
     * FontAwesome icon allowed by storage template kses rules.
     *
     * @return string
     */
    public static function getStypeIcon(): string
    {
        return '<i class="fas fa-server fa-fw"></i>';
    }

    /**
     * Display name in storage type dropdown and lists.
     *
     * @return string
     */
    public static function getStypeName()
    {
        return __('Hostinger Direto (SSH)', 'gamb-wp-migrator');
    }

    /**
     * Location label shown in storage listings.
     *
     * @return string
     */
    public function getLocationString()
    {
        return $this->config['server'] . ':' . $this->config['port'];
    }

    /**
     * Priority in storage type selector (smaller = higher).
     *
     * @return int
     */
    public static function getPriority()
    {
        return 75;
    }

    /**
     * Supported whenever phpseclib3 SFTP adapter class is available.
     *
     * @return bool
     */
    public static function isSupported()
    {
        return class_exists(SFTPStorageAdapter::class);
    }

    /**
     * Not supported notice if FtpAddon SFTP adapter is unavailable.
     *
     * @return string
     */
    public static function getNotSupportedNotice()
    {
        if (static::isSupported()) {
            return '';
        }

        return esc_html__('Hostinger Direto (SSH) requer o adaptador SFTP ativo no plugin.', 'gamb-wp-migrator');
    }

    /**
     * Check if storage configuration and SSH connection are valid.
     *
     * @return bool
     */
    public function isValid()
    {
        return $this->getAdapter()->isValid();
    }

    /**
     * Upload action messages.
     *
     * @param string $key Message key
     *
     * @return string
     */
    protected function getUploadActionKeyText($key)
    {
        switch ($key) {
            case 'action':
                return sprintf(
                    __('Transferring to Hostinger SSH %1$s in folder:<br/> <i>%2$s</i>', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'pending':
                return sprintf(
                    __('Transfer to Hostinger SSH %1$s in folder %2$s is pending', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'failed':
                return sprintf(
                    __('Failed to transfer to Hostinger SSH %1$s in folder %2$s', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'cancelled':
                return sprintf(
                    __('Cancelled before could transfer to Hostinger SSH:<br/>%1$s in folder %2$s', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'success':
                return sprintf(
                    __('Transferred Backup to Hostinger SSH:<br/>%1$s in folder %2$s', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            default:
                throw new Exception('Invalid key');
        }
    }

    /**
     * Download action messages.
     *
     * @param string $key Message key
     *
     * @return string
     */
    protected function getDownloadActionKeyText($key)
    {
        switch ($key) {
            case 'action':
                return sprintf(
                    __('Downloading from Hostinger SSH %1$s from folder:<br/> <i>%2$s</i>', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'pending':
                return sprintf(
                    __('Download from Hostinger SSH %1$s from folder %2$s is pending', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'failed':
                return sprintf(
                    __('Failed to download from Hostinger SSH %1$s from folder %2$s', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'cancelled':
                return sprintf(
                    __('Cancelled before could download from Hostinger SSH:<br/>%1$s from folder %2$s', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            case 'success':
                return sprintf(
                    __('Downloaded Backup from Hostinger SSH:<br/>%1$s from folder %2$s', 'gamb-wp-migrator'),
                    $this->config['server'],
                    $this->getStorageFolder()
                );
            default:
                throw new Exception('Invalid key');
        }
    }

    /**
     * Quick summary rendered in Storage list table.
     *
     * @param bool $echo Echo or return string
     *
     * @return string
     */
    public function getListQuickView($echo = true)
    {
        ob_start();
        ?>
        <div>
            <label><?php esc_html_e('Plugin Hostinger', 'gamb-wp-migrator'); ?>:</label>
            <?php echo esc_html((string) ($this->config['hostinger_plugin_slug'] ?? HostingerPluginHelper::DEFAULT_PLUGIN_SLUG)); ?><br/>
            <label><?php esc_html_e('Server', 'gamb-wp-migrator'); ?>:</label>
            <?php echo esc_html($this->config['server']); ?>:<?php echo (int) $this->config['port']; ?><br/>
            <label><?php esc_html_e('Location', 'gamb-wp-migrator'); ?>:</label>
            <?php
            echo wp_kses(
                $this->getHtmlLocationLink(),
                [
                    'a' => [
                        'href'   => [],
                        'target' => [],
                    ],
                ]
            );
            ?>
        </div>
        <?php
        if ($echo) {
            ob_end_flush();
            return '';
        }
        return ob_get_clean();
    }

    /**
     * Template data for Hostinger config fields.
     *
     * @return array<string, mixed>
     */
    protected function getConfigFieldsData()
    {
        return $this->getDefaultConfigFieldsData();
    }

    /**
     * Default template data.
     *
     * @return array<string, mixed>
     */
    protected function getDefaultConfigFieldsData()
    {
        $pluginSlug = (string) ($this->config['hostinger_plugin_slug'] ?? HostingerPluginHelper::DEFAULT_PLUGIN_SLUG);
        return [
            'storage'             => $this,
            'pluginSlug'          => $pluginSlug,
            'supportedPlugins'    => HostingerPluginHelper::getSupportedPlugins(),
            'pluginStatus'        => HostingerPluginHelper::getPluginStatus($pluginSlug),
            'hasApiToken'         => strlen((string) ($this->config['hostinger_api_token'] ?? '')) > 0,
            'server'              => $this->config['server'],
            'port'                => $this->config['port'],
            'username'            => $this->config['username'],
            'password'            => $this->config['password'],
            'privateKey'          => $this->config['private_key'],
            'privateKeyPwd'       => $this->config['private_key_password'],
            'storageFolder'       => $this->config['storage_folder'],
            'maxPackages'         => $this->config['max_packages'],
            'timeout'             => $this->config['timeout_in_secs'],
        ];
    }

    /**
     * Config template slug.
     *
     * @return string
     */
    protected function getConfigFieldsTemplatePath(): string
    {
        return 'hostingeraddon/configs/hostinger';
    }

    /**
     * Upload chunk size (-1 = full/adapter default).
     *
     * @return int
     */
    public function getUploadChunkSize()
    {
        return -1;
    }

    /**
     * Download chunk size in bytes.
     *
     * @return int
     */
    public function getDownloadChunkSize()
    {
        $dGlobal = DynamicGlobalEntity::getInstance();
        return $dGlobal->getVal('sftp_download_chunksize_in_mb', self::DEFAULT_DOWNLOAD_CHUNK_SIZE_IN_MB) * 1024 * 1024;
    }

    /**
     * Chunk timeout in microseconds.
     *
     * @return int
     */
    public function getUploadChunkTimeout()
    {
        return (int) ($this->config['timeout_in_secs'] <= 0 ? 0 : $this->config['timeout_in_secs'] * SECONDS_IN_MICROSECONDS);
    }

    /**
     * Validate plugin dependency + Hostinger auth + SSH connection from HTTP POST.
     *
     * @param string $message Feedback message
     *
     * @return bool
     */
    public function updateFromHttpRequest(&$message = ''): bool
    {
        if (parent::updateFromHttpRequest($message) === false) {
            return false;
        }

        $pluginSlug = HostingerPluginHelper::normalizeSlug(
            SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_plugin_slug', HostingerPluginHelper::DEFAULT_PLUGIN_SLUG)
        );
        $this->config['hostinger_plugin_slug'] = $pluginSlug;

        $apiToken = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_api_token', '');
        if (strlen($apiToken) > 0) {
            $this->config['hostinger_api_token'] = $apiToken;
        }

        $pluginStatus = HostingerPluginHelper::getPluginStatus($pluginSlug);
        if (empty($pluginStatus['installed']) || empty($pluginStatus['active'])) {
            $message = __('O plugin Hostinger selecionado precisa estar instalado e ativo antes de salvar este conector.', 'gamb-wp-migrator');
            return false;
        }

        if (empty($pluginStatus['authenticated'])) {
            if (strlen((string) $this->config['hostinger_api_token']) > 0) {
                $validation = HostingerPluginHelper::validateAuthentication($pluginSlug, (string) $this->config['hostinger_api_token']);
                if (is_wp_error($validation)) {
                    $message = $validation->get_error_message();
                    return false;
                }
                $pluginStatus = $validation;
            }
            if (empty($pluginStatus['authenticated'])) {
                $message = __('Conclua e valide a autenticação do plugin Hostinger antes de salvar este conector.', 'gamb-wp-migrator');
                return false;
            }
        }
        $this->config['hostinger_auth_ok'] = true;

        $this->config['max_packages']    = SnapUtil::sanitizeIntInput(SnapUtil::INPUT_REQUEST, 'hostinger_max_files', 10);
        $this->config['server']          = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_server', '');
        $this->config['port']            = SnapUtil::sanitizeIntInput(SnapUtil::INPUT_REQUEST, 'hostinger_port', self::DEFAULT_SSH_PORT);
        $this->config['username']        = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_username', '');
        $password                        = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_password', '');
        $password2                       = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_password2', '');
        $privateKey                      = SnapUtil::sanitizeDefaultInput(SnapUtil::INPUT_REQUEST, 'hostinger_private_key', '');
        $keyPassword                     = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_private_key_password', '');
        $keyPassword2                    = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'hostinger_private_key_password2', '');

        if (strlen($privateKey) > 0) {
            $this->config['private_key'] = $privateKey;
        }

        if (strlen($password) > 0) {
            if ($password !== $password2) {
                $message = __('Passwords do not match', 'gamb-wp-migrator');
                return false;
            }
            $this->config['password'] = $password;
        }

        if (strlen($keyPassword) > 0) {
            if ($keyPassword !== $keyPassword2) {
                $message = __('Private key Passwords do not match', 'gamb-wp-migrator');
                return false;
            }
            $this->config['private_key_password'] = $keyPassword;
        }

        $this->config['storage_folder']  = self::getSanitizedInputFolder('_hostinger_storage_folder', 'add');
        $this->config['timeout_in_secs'] = max(10, SnapUtil::sanitizeIntInput(SnapUtil::INPUT_REQUEST, 'hostinger_timeout_in_secs', 15));
        $this->adapter                   = null;

        $errorMsg = '';
        if ($this->getAdapter()->initialize($errorMsg) === false) {
            $message = sprintf(
                __('Falha ao conectar via SSH na Hostinger: %1$s', 'gamb-wp-migrator'),
                $errorMsg
            );
            return false;
        }

        $message = sprintf(
            __('Conector Hostinger Direto (SSH) atualizado - Servidor %1$s, Pasta %2$s.', 'gamb-wp-migrator'),
            $this->config['server'],
            $this->getStorageFolder()
        );
        return true;
    }
}
