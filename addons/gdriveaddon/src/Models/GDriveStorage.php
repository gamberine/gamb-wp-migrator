<?php

/**
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

namespace GambWPMigrator\Addons\GDriveAddon\Models;

use GAMB_WP_MIGRATOR_Global_Entity;
use GAMB_WP_MIGRATOR_Google_Drive_Transfer_Mode;
use GAMB_WP_MIGRATOR_Log;
use GAMB_WP_MIGRATOR_Package_Upload_Info;
use GAMB_WP_MIGRATOR_Server;
use GambWPMigrator\Addons\GDriveAddon\Utils\GoogleClient;
use GambWPMigrator\Core\Views\TplMng;
use GambWPMigrator\Libs\Snap\SnapUtil;
use GambWPMigrator\Models\DynamicGlobalEntity;
use GambWPMigrator\Models\Storages\AbstractStorageEntity;
use GambWPMigrator\Models\Storages\StorageAuthInterface;
use GambWPMigrator\Utils\OAuth\TokenEntity;
use GambWPMigrator\Utils\OAuth\TokenService;
use GambWPMigrator\Views\AdminNotices;
use Exception;

/**
 * @property GDriveAdapter $adapter
 */
class GDriveStorage extends AbstractStorageEntity implements StorageAuthInterface
{
    // These numbers represent clients created in Google Cloud Console
    const GDRIVE_CLIENT_NATIVE  = 1; // Native client 1
    const GDRIVE_CLIENT_WEB0722 = 2; // Web client 07/2022
    const GDRIVE_CLIENT_LATEST  = 2; // Latest out of these above

    const REQUIRED_SCOPES = [
        "openid",
        "https://www.googleapis.com/auth/userinfo.profile",
        "https://www.googleapis.com/auth/userinfo.email",
        // The drive.file scope limits access to just those files created by the plugin
        "https://www.googleapis.com/auth/drive.file",
    ];

    /**
     * Get default config
     *
     * @return array<string,scalar>
     */
    protected static function getDefaultConfig()
    {
        $config = parent::getDefaultConfig();
        return array_merge(
            $config,
            [
                'storage_folder_id'      => '',
                'storage_folder_web_url' => '',
                'client_id'              => '',
                'client_secret'          => '',
                'token_json'             => '',
                'refresh_token'          => '',
                'client_number'          => -1,
                'authorized'             => false,
            ]
        );
    }

    /**
     * Serialize
     *
     * Wakeup method.
     *
     * @return void
     */
    public function __wakeup()
    {
        parent::__wakeup();

        if ($this->legacyEntity) {
            // Old storage entity
            $this->legacyEntity = false;
            // Make sure the storage type is right from the old entity
            $this->storage_type = static::getSType();
            $this->config       = [
                'token_json'     => $this->gdrive_access_token_set_json,
                'refresh_token'  => $this->gdrive_refresh_token,
                'storage_folder' => ltrim($this->gdrive_storage_folder, '/\\'),
                'client_number'  => $this->gdrive_client_number,
                'max_packages'   => $this->gdrive_max_files,
                'authorized'     => ($this->gdrive_authorization_state == 1),
            ];
            // reset old values
            $this->gdrive_access_token_set_json = '';
            $this->gdrive_refresh_token         = '';
            $this->gdrive_storage_folder        = '';
            $this->gdrive_client_number         = -1;
            $this->gdrive_max_files             = 10;
            $this->gdrive_authorization_state   = 0;
        }
    }

    /**
     * Return the storage type
     *
     * @return int
     */
    public static function getSType()
    {
        return 3;
    }

    /**
     * Returns the storage type icon.
     *
     * @return string Returns the storage icon
     */
    public static function getStypeIcon()
    {
        $imgUrl = GambWPMigrator_PRO_IMG_URL . '/google-drive.svg';
        return '<img src="' . esc_url($imgUrl) . '" class="dup-storage-icon" alt="' . esc_attr(static::getStypeName()) . '" />';
    }

    /**
     * Returns the storage type name.
     *
     * @return string
     */
    public static function getStypeName()
    {
        return __('Google Drive', 'gamb-wp-migrator');
    }

    /**
     * Get storage location string
     *
     * @return string
     */
    public function getLocationString()
    {
        if ($this->isAuthorized()) {
            return $this->config['storage_folder_web_url'];
        } else {
            return __('Not Authenticated', 'gamb-wp-migrator');
        }
    }

    /**
     * Check if storage is supported
     *
     * @return bool
     */
    public static function isSupported()
    {
        return (SnapUtil::isCurlEnabled() || SnapUtil::isUrlFopenEnabled());
    }

    /**
     * Get supported notice, displayed if storage isn't supported
     *
     * @return string html string or empty if storage is supported
     */
    public static function getNotSupportedNotice()
    {
        if (static::isSupported()) {
            return '';
        }

        if (!SnapUtil::isCurlEnabled() && !SnapUtil::isUrlFopenEnabled()) {
            return esc_html__(
                'Google Drive requires either the PHP CURL extension enabled or the allow_url_fopen runtime configuration to be enabled.',
                'gamb-wp-migrator'
            );
        } elseif (!SnapUtil::isCurlEnabled()) {
            return esc_html__('Google Drive requires the PHP CURL extension enabled.', 'gamb-wp-migrator');
        } else {
            return esc_html__('Google Drive requires the allow_url_fopen runtime configuration to be enabled.', 'gamb-wp-migrator');
        }
    }

    /**
     * Get upload chunk size in bytes
     *
     * @return int bytes
     */
    public function getUploadChunkSize()
    {
        $dGlobal     = DynamicGlobalEntity::getInstance();
        $chunkSizeKb = $dGlobal->getVal('gdrive_upload_chunksize_in_kb', 256);

        return $chunkSizeKb * KB_IN_BYTES;
    }

    /**
     * Get download chunk size in bytes
     *
     * @return int bytes
     */
    public function getDownloadChunkSize()
    {
        $dGlobal     = DynamicGlobalEntity::getInstance();
        $chunkSizeKb = $dGlobal->getVal('gdrive_download_chunksize_in_kb', 10 * 1024);

        return $chunkSizeKb * KB_IN_BYTES;
    }

    /**
     * Get upload chunk timeout in seconds
     *
     * @return int timeout in microseconds, 0 unlimited
     */
    public function getUploadChunkTimeout()
    {
        // @todo: fixed to 10 seconds for historical reasons, make it configurable.
        return 10 * 1000000;
    }

    /**
     * Check if storage is valid
     *
     * @return bool Return true if storage is valid and ready to use, false otherwise
     */
    public function isValid()
    {
        return $this->isAuthorized();
    }

    /**
     * Is autorized
     *
     * @return bool
     */
    public function isAuthorized()
    {
        return $this->config['authorized'];
    }

    /**
     * Returns an HTML anchor tag of location
     *
     * @return string Returns an HTML anchor tag with the storage location as a hyperlink.
     */
    public function getHtmlLocationLink()
    {
        if (! $this->isAuthorized() || empty($this->config['storage_folder_web_url'])) {
            return '<span>' . esc_html($this->getStorageFolder()) . '</span>';
        }

        return sprintf("<a href=\"%s\" target=\"_blank\">%s</a>", esc_url($this->config['storage_folder_web_url']), esc_html($this->getStorageFolder()));
    }

    /**
     * Authorized from HTTP request
     *
     * @param string $message Message
     *
     * @return bool True if authorized, false if failed
     */
    public function authorizeFromRequest(&$message = ''): bool
    {
        try {
            if (($authCode = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'auth_code')) === '') {
                throw new Exception(__('Authorization code is empty', 'gamb-wp-migrator'));
            }

            $clientId     = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'client_id', '');
            $clientSecret = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'client_secret', '');
            if (strlen($clientId) === 0) {
                $clientId = (string) ($this->config['client_id'] ?? '');
            }
            if (strlen($clientSecret) === 0) {
                $clientSecret = (string) ($this->config['client_secret'] ?? '');
            }

            $this->name                     = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'name', '');
            $this->notes                    = SnapUtil::sanitizeDefaultInput(SnapUtil::INPUT_REQUEST, 'notes', '');
            $this->config['max_packages']   = SnapUtil::sanitizeIntInput(SnapUtil::INPUT_REQUEST, 'max_packages', 10);
            $this->config['storage_folder'] = self::getSanitizedInputFolder('storage_folder', 'remove');

            $this->revokeAuthorization();

            if (strlen($clientId) === 0 || strlen($clientSecret) === 0) {
                throw new Exception(__('Google OAuth Client ID and Client Secret are required.', 'gamb-wp-migrator'));
            }

            $client    = self::buildGoogleOAuthClient($clientId, $clientSecret);
            $tokenData = $client->fetchAccessTokenWithAuthCode($authCode);
            if (!is_array($tokenData) || !empty($tokenData['error'])) {
                $errDesc = is_array($tokenData) ? (string) ($tokenData['error_description'] ?? $tokenData['error'] ?? '') : '';
                throw new Exception(
                    strlen($errDesc) > 0
                        ? $errDesc
                        : __('Failed to exchange authorization code with Google Drive.', 'gamb-wp-migrator')
                );
            }

            $scopeList = [];
            if (!empty($tokenData['scope'])) {
                $scopeList = is_array($tokenData['scope'])
                    ? $tokenData['scope']
                    : preg_split('/\s+/', trim((string) $tokenData['scope']));
            }
            $token = new TokenEntity(static::getSType(), [
                'created'       => (int) ($tokenData['created'] ?? time()),
                'access_token'  => (string) ($tokenData['access_token'] ?? ''),
                'refresh_token' => (string) ($tokenData['refresh_token'] ?? $authCode),
                'expires_in'    => (int) ($tokenData['expires_in'] ?? 3600),
                'scope'         => $scopeList,
            ]);

            if (empty($token->getScope())) {
                throw new Exception(__("Couldn't connect. Google Drive scopes not found.", 'gamb-wp-migrator'));
            }

            if (! $token->hasScopes(static::REQUIRED_SCOPES)) {
                throw new Exception(
                    __(
                        "Authorization failed. You did not allow all required permissions. Try again and make sure that you checked all checkboxes.",
                        'gamb-wp-migrator'
                    )
                );
            }

            $this->config['client_id']     = $clientId;
            $this->config['client_secret'] = $clientSecret;
            $this->config['refresh_token'] = $token->getRefreshToken();
            $this->config['token_json']    = wp_json_encode([
                'created'       => $token->getCreated(),
                'access_token'  => $token->getAccessToken(),
                'refresh_token' => $token->getRefreshToken(),
                'expires_in'    => $token->getExpiresIn(),
                'scope'         => $token->getScope(),
            ]);
            $this->config['client_number'] = self::GDRIVE_CLIENT_LATEST;

            $this->config['authorized'] = $token->isValid();
        } catch (Exception $e) {
            GAMB_WP_MIGRATOR_Log::traceException($e, "Problem authorizing Google Drive access token");
            $message = $e->getMessage();
            return false;
        }
        $this->save();

        $message = __('Google Drive is connected successfully and Storage Provider Updated.', 'gamb-wp-migrator');
        return true;
    }

    /**
     * Revokes authorization
     *
     * @param string $message Message
     *
     * @return bool True if authorized, false if failed
     */
    public function revokeAuthorization(&$message = ''): bool
    {
        if (!$this->isAuthorized()) {
            $message = __('Google Drive isn\'t authorized.', 'gamb-wp-migrator');
            return true;
        }

        try {
            $client = $this->getAdapter()->getService()->getClient();

            if (!empty($this->config['refresh_token'])) {
                $client->revokeToken($this->config['refresh_token']);
            }

            $accessTokenObj = json_decode($this->config['token_json']);
            if (is_object($accessTokenObj) && property_exists($accessTokenObj, 'access_token')) {
                $gdrive_access_token = $accessTokenObj->access_token;
            } else {
                $gdrive_access_token = false;
            }

            if (!empty($gdrive_access_token)) {
                $client->revokeToken($gdrive_access_token);
            }
        } catch (Exception $e) {
            GAMB_WP_MIGRATOR_Log::trace("Problem revoking Google Drive access token msg: " . $e->getMessage());
            $message = $e->getMessage();
            return false;
        } finally {
            $this->config['token_json']    = '';
            $this->config['refresh_token'] = '';
            $this->config['client_number'] = -1;
            $this->config['authorized']    = false;
        }

        $message = __('Google Drive is disconnected successfully.', 'gamb-wp-migrator');
        return true;
    }

    /**
     * Get OAuth callback URL on current WordPress admin
     *
     * @return string
     */
    public static function getOAuthCallbackUrl(): string
    {
        return admin_url('admin-ajax.php?action=gamb-wp-migrator_pro_gdrive_oauth_callback');
    }

    /**
     * Build direct Google OAuth client configured with plugin SSL/IPv4 options
     *
     * @param string $clientId     Google OAuth Client ID
     * @param string $clientSecret Google OAuth Client Secret
     *
     * @return GoogleClient
     */
    public static function buildGoogleOAuthClient(string $clientId, string $clientSecret): GoogleClient
    {
        $global      = GAMB_WP_MIGRATOR_Global_Entity::getInstance();
        $httpOptions = [
            'verify' => $global->ssl_disableverify
                ? false
                : ($global->ssl_useservercerts ? true : GambWPMigrator_PRO_CERT_PATH),
        ];
        if ($global->ipv4_only) {
            $httpOptions['force_ip_resolve'] = 'v4';
        }

        $client = new GoogleClient();
        $client->setHttpClientOptions($httpOptions);
        $client->setClientId($clientId);
        $client->setClientSecret($clientSecret);
        $client->setRedirectUri(self::getOAuthCallbackUrl());
        $client->setAccessType('offline');
        $client->setPrompt('consent select_account');
        $client->setScopes(self::REQUIRED_SCOPES);

        return $client;
    }

    /**
     * Build direct Google OAuth authorization URL with CSRF state transient
     *
     * @param string $clientId     Google OAuth Client ID
     * @param string $clientSecret Google OAuth Client Secret
     *
     * @return string
     */
    public static function getDirectAuthorizationUrl(string $clientId, string $clientSecret): string
    {
        $state = wp_generate_password(32, false, false);
        set_transient('gamb_wp_migrator_gdrive_state_' . get_current_user_id(), $state, 15 * MINUTE_IN_SECONDS);

        $client = self::buildGoogleOAuthClient($clientId, $clientSecret);
        $client->setState($state);
        return $client->createAuthUrl();
    }

    public function getCustomClientId(): string
    {
        return (string) ($this->config['client_id'] ?? '');
    }

    /**
     * Get custom Google OAuth Client Secret
     *
     * @return string
     */
    public function getCustomClientSecret(): string
    {
        return (string) ($this->config['client_secret'] ?? '');
    }

    /**
     * Get authorization URL
     *
     * @return string
     */
    public function getAuthorizationUrl()
    {
        $clientId     = (string) ($this->config['client_id'] ?? '');
        $clientSecret = (string) ($this->config['client_secret'] ?? '');
        if (strlen($clientId) === 0 || strlen($clientSecret) === 0) {
            return '';
        }

        return self::getDirectAuthorizationUrl($clientId, $clientSecret);
    }

    /**
     * Get storage adapter
     *
     * @return GDriveAdapter
     */
    public function getAdapter()
    {
        $global = GAMB_WP_MIGRATOR_Global_Entity::getInstance();
        $token  = $this->getTokenFromConfig();

        if (! $this->adapter) {
            $storageFolderId = '';
            if (! empty($this->config['storage_folder_id'])) {
                $storageFolderId = $this->config['storage_folder_id'];
            }
            $this->adapter = new GDriveAdapter(
                $token,
                $this->config['storage_folder'],
                $storageFolderId,
                !$global->ssl_disableverify,
                ($global->ssl_useservercerts ? '' : GambWPMigrator_PRO_CERT_PATH),
                $global->ipv4_only,
                (string) ($this->config['client_id'] ?? ''),
                (string) ($this->config['client_secret'] ?? '')
            );
            $this->adapter->initialize();
            if ($token->isValid() && empty($this->config['storage_folder_id'])) {
                $storageFolder                          = $this->adapter->getPathInfo('/');
                $this->config['storage_folder_id']      = $storageFolder->id;
                $this->config['storage_folder_web_url'] = $storageFolder->webUrl;
                $this->save();
            }
        }
        if (! $token->isValid()) {
            return $this->adapter;
        }

        // This check is only needed if we have a valid storage.
        $storageFolder = $this->adapter->getPathInfo('/');
        if ($storageFolder->name !== basename($this->getStorageFolder())) {
            // root folder id & storage folder name is different.
            $this->adapter = new GDriveAdapter(
                $token,
                $this->config['storage_folder'],
                '',
                !$global->ssl_disableverify,
                ($global->ssl_useservercerts ? '' : GambWPMigrator_PRO_CERT_PATH),
                $global->ipv4_only,
                (string) ($this->config['client_id'] ?? ''),
                (string) ($this->config['client_secret'] ?? '')
            );
            $this->adapter->initialize();
            $storageFolder                          = $this->adapter->getPathInfo('/');
            $this->config['storage_folder_id']      = $storageFolder->id;
            $this->config['storage_folder_web_url'] = $storageFolder->webUrl;
            $this->save();
        }

        return $this->adapter;
    }

    /**
     * Returns the config fields template data
     *
     * @return array<string, mixed>
     */
    protected function getConfigFieldsData()
    {
        $userInfo    = false;
        $quotaString = '';
        $adapter     = $this->getAdapter();

        if ($this->isAuthorized() && $adapter->isValid()) {
            try {
                $serviceDrive = $adapter->getService();
                $optParams    = ['fields' => '*'];
                $about        = $serviceDrive->about->get($optParams);
                $storageQuota = $about->getStorageQuota();
                $quota_total  = max($storageQuota->getLimit(), 1);
                $quota_used   = $storageQuota->getUsage();
                $userInfo     = $about->getUser();

                if (is_numeric($quota_total) && is_numeric($quota_used)) {
                    $available_quota = $quota_total - $quota_used;
                    $used_perc       = round($quota_used * 100 / $quota_total, 1);
                    $quotaString     = sprintf(
                        __('%1$s%% used, %2$s available', 'gamb-wp-migrator'),
                        $used_perc,
                        size_format($available_quota)
                    );
                }
            } catch (\Exception $e) {
                GAMB_WP_MIGRATOR_Log::info("Problem getting Google Drive user info and quota: " . $e->getMessage());
                $userInfo = $quotaString = null;
            }
        }

        // Adapter is invalid, but we have a refresh token, so it has been revoked
        if (! $adapter->isValid() && ! empty($this->config['refresh_token'])) {
            $errorMessage = __('Google Drive has been disconnected. Please connect to Google Drive again.', 'gamb-wp-migrator');
            AdminNotices::displayGeneralAdminNotice($errorMessage, AdminNotices::GEN_ERROR_NOTICE);
        }

        return array_merge($this->getDefaultConfigFieldsData(), [
            'userInfo'    => $userInfo,
            'quotaString' => $quotaString,
        ]);
    }

    /**
     * Returns the default config fields template data
     *
     * @return array<string, mixed>
     */
    protected function getDefaultConfigFieldsData()
    {
        return [
            'storage'         => $this,
            'storageFolder'   => $this->config['storage_folder'],
            'maxPackages'     => $this->config['max_packages'],
            'clientId'        => (string) ($this->config['client_id'] ?? ''),
            'hasClientSecret' => strlen((string) ($this->config['client_secret'] ?? '')) > 0,
            'redirectUri'     => self::getOAuthCallbackUrl(),
            'userInfo'        => null,
            'quotaString'     => null,
        ];
    }

    /**
     * Returns the config fields template path
     *
     * @return string
     */
    protected function getConfigFieldsTemplatePath(): string
    {
        return 'gdriveaddon/configs/google_drive';
    }

    /**
     * Update data from http request, this method don't save data, just update object properties
     *
     * @param string $message Message
     *
     * @return bool True if success and all data is valid, false otherwise
     */
    public function updateFromHttpRequest(&$message = ''): bool
    {
        if ((parent::updateFromHttpRequest($message) === false)) {
            return false;
        }

        $previousStorageFolder          = $this->config['storage_folder'];
        $this->config['max_packages']   = SnapUtil::sanitizeIntInput(SnapUtil::INPUT_REQUEST, 'gdrive_max_files', 10);
        $this->config['storage_folder'] = self::getSanitizedInputFolder('_gdrive_storage_folder', 'remove');
        $clientId                       = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'gdrive_client_id', '');
        $clientSecret                   = SnapUtil::sanitizeTextInput(SnapUtil::INPUT_REQUEST, 'gdrive_client_secret', '');
        if (strlen($clientId) > 0) {
            $this->config['client_id'] = $clientId;
        }
        if (strlen($clientSecret) > 0) {
            $this->config['client_secret'] = $clientSecret;
        }

        if ($previousStorageFolder !== $this->config['storage_folder']) {
            $this->config['storage_folder_id']      = '';
            $this->config['storage_folder_web_url'] = '';
        }

        $message = __('Google Drive Storage Updated.', 'gamb-wp-migrator');
        return true;
    }

    /**
     * Get the token entity from config
     *
     * @return TokenEntity
     */
    protected function getTokenFromConfig()
    {
        $token = new TokenEntity(static::getSType(), $this->config['token_json']);
        if ($token->isValid() && $token->isAboutToExpire()) {
            try {
                $clientId     = (string) ($this->config['client_id'] ?? '');
                $clientSecret = (string) ($this->config['client_secret'] ?? '');
                $refreshedOk  = false;
                if (strlen($clientId) > 0 && strlen($clientSecret) > 0 && strlen($token->getRefreshToken()) > 0) {
                    $client    = self::buildGoogleOAuthClient($clientId, $clientSecret);
                    $refreshed = $client->fetchAccessTokenWithRefreshToken($token->getRefreshToken());
                    if (is_array($refreshed) && empty($refreshed['error']) && !empty($refreshed['access_token'])) {
                        $token->updateProperties($refreshed);
                        $refreshedOk = $token->isValid();
                    }
                } else {
                    $refreshedOk = $token->refresh(true);
                }
                if (!$refreshedOk) {
                    $token->updateProperties(['access_token' => '']); // clear access token
                    $this->config['authorized'] = false;
                    $this->save();
                    return $token;
                }
            } catch (Exception $e) {
                GAMB_WP_MIGRATOR_Log::traceException($e, "Problem refreshing Google Drive access token");
            }
            $this->config['token_json'] = wp_json_encode([
                'created'       => $token->getCreated(),
                'access_token'  => $token->getAccessToken(),
                'refresh_token' => $token->getRefreshToken(),
                'expires_in'    => $token->getExpiresIn(),
                'scope'         => $token->getScope(),
            ]);
            $this->save();
        }
        return $token;
    }

    /**
     * @return void
     */
    public static function registerType()
    {
        parent::registerType();

        add_action('gamb-wp-migrator_update_global_storage_settings', function (): void {
            $dGlobal = DynamicGlobalEntity::getInstance();

            foreach (static::getDefaultSettings() as $key => $default) {
                $value = SnapUtil::sanitizeIntInput(SnapUtil::INPUT_REQUEST, $key, $default);
                $dGlobal->setVal($key, $value);
            }
        });
    }

    /**
     * Get default settings
     *
     * @return array<string, scalar>
     */
    protected static function getDefaultSettings()
    {
        return [
            'gdrive_upload_chunksize_in_kb'   => 1024,
            'gdrive_download_chunksize_in_kb' => 10 * 1024,
            'gdrive_transfer_mode'            => GAMB_WP_MIGRATOR_Google_Drive_Transfer_Mode::Auto,
        ];
    }

    /**
     * @return void
     */
    public static function renderGlobalOptions()
    {
        $dGlobal = DynamicGlobalEntity::getInstance();

        TplMng::getInstance()->render(
            'gdriveaddon/configs/global_options',
            [
                'uploadChunkSize'   => $dGlobal->getVal('gdrive_upload_chunksize_in_kb', 1024),
                'downloadChunkSize' => $dGlobal->getVal('gdrive_download_chunksize_in_kb', 10 * 1024),
                'transferMode'      => $dGlobal->getVal('gdrive_transfer_mode', GAMB_WP_MIGRATOR_Google_Drive_Transfer_Mode::Auto),
            ]
        );
    }
}
