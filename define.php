<?php

/**
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined('ABSPATH') || exit;

// For compatibility to an older WP
if (!defined('KB_IN_BYTES')) {
    define('KB_IN_BYTES', 1024);
}
if (!defined('MB_IN_BYTES')) {
    define('MB_IN_BYTES', 1024 * KB_IN_BYTES);
}
if (!defined('GB_IN_BYTES')) {
    define('GB_IN_BYTES', 1024 * MB_IN_BYTES);
}

if (!defined('MONTH_IN_SECONDS')) {
    define('MONTH_IN_SECONDS', 30 * DAY_IN_SECONDS);
}

if (!defined('SECONDS_IN_MICROSECONDS')) {
    define('SECONDS_IN_MICROSECONDS', 1000000);
}

define('GambWPMigrator_PRO_VERSION', '5.2.0');
define('GambWPMigrator_PRO_PLUGIN_URL', plugin_dir_url(__FILE__));
define('GambWPMigrator_PRO_SITE_URL', get_site_url());
define('GambWPMigrator_PRO_IMG_URL', GambWPMigrator_PRO_PLUGIN_URL . 'assets/img');

if (!defined("GambWPMigrator_PRO_SSDIR_NAME")) {
    define("GambWPMigrator_PRO_SSDIR_NAME", 'gamb-wp-migrator-backups');
}

if (!defined("GambWPMigrator_DEBUG")) {
    define("GambWPMigrator_DEBUG", false);
}

if (!defined("GambWPMigrator_PRO_DEBUG_TPL_OUTPUT_INVALID")) {
    define("GambWPMigrator_PRO_DEBUG_TPL_OUTPUT_INVALID", false);
}

if (!defined("GambWPMigrator_PRO_DEBUG_TPL_DATA")) {
    define("GambWPMigrator_PRO_DEBUG_TPL_DATA", false);
}

if (!defined("GambWPMigrator_FORCE_IMPORT_BRIDGE_MODE")) {
    define("GambWPMigrator_FORCE_IMPORT_BRIDGE_MODE", false);
}

// PATHS
$contentPath = untrailingslashit(wp_normalize_path(realpath(WP_CONTENT_DIR)));

define("GambWPMigrator_PRO_SSDIR_PATH", $contentPath . '/' . GambWPMigrator_PRO_SSDIR_NAME);
define("GambWPMigrator_PRO_SSDIR_URL", content_url() . '/' . GambWPMigrator_PRO_SSDIR_NAME);
define("GambWPMigrator_PRO_IMPORTS_DIR_NAME", 'imports');
define("GambWPMigrator_PRO_RECOVER_DIR_NAME", 'recover');

define("GambWPMigrator_PRO_SSDIR_PATH_TMP", GambWPMigrator_PRO_SSDIR_PATH . '/tmp');
define("GambWPMigrator_PRO_PATH_IMPORTS", GambWPMigrator_PRO_SSDIR_PATH . '/' . GambWPMigrator_PRO_IMPORTS_DIR_NAME);
define("GambWPMigrator_PRO_URL_IMPORTS", GambWPMigrator_PRO_SSDIR_URL . '/' . GambWPMigrator_PRO_IMPORTS_DIR_NAME);
define("GambWPMigrator_PRO_SSDIR_PATH_TMP_IMPORT", GambWPMigrator_PRO_SSDIR_PATH_TMP . '/import');

define("GambWPMigrator_PRO_PATH_RECOVER", GambWPMigrator_PRO_SSDIR_PATH . '/' . GambWPMigrator_PRO_RECOVER_DIR_NAME);
define("GambWPMigrator_PRO_URL_RECOVER", GambWPMigrator_PRO_SSDIR_URL . '/' . GambWPMigrator_PRO_RECOVER_DIR_NAME);

define("GambWPMigrator_PRO_SSDIR_PATH_INSTALLER", GambWPMigrator_PRO_SSDIR_PATH . '/installer');
define('GambWPMigrator_PRO_LOCAL_OVERWRITE_PARAMS', 'gamb-wp-migrator_pro_params_overwrite');

// MATCH generic archive pattern, matches[1] is archive name and hash
define('GambWPMigrator_PRO_GEN_FILE_REGEX_PATTERN', '/^(.+_[a-z0-9]{7,}_[0-9]{14})_.+\\.(?:zip|daf|php|bak)$/');
// MATCH archive pattern, matches[1] is archive name and hash
define('GambWPMigrator_PRO_ARCHIVE_REGEX_PATTERN', '/^(.+_[a-z0-9]{7,}_[0-9]{14})_archive\\.(?:zip|daf)$/');
// MATCH installer.php installer-backup.php and full installer with hash
define('GambWPMigrator_PRO_INSTALLER_REGEX_PATTERN', '/^(?:.+_[a-z0-9]{7,}_[0-9]{14}_)?installer(?:-backup)?\\.php$/');
// MATCH dup-installer and dup-installer-[HASH]
define('GambWPMigrator_PRO_DUP_INSTALLER_FOLDER_REGEX_PATTERN', '/^dup-installer(?:-[a-z0-9]{7,}-[0-9]{8})?$/');
define('GambWPMigrator_PRO_DUP_INSTALLER_BOOTLOG_REGEX_PATTERN', '/^dup-installer-bootlog__[a-z0-9]{7,}-[0-9]{8}.txt$/');
define('GambWPMigrator_PRO_DUP_INSTALLER_OWRPARAM_REGEX_PATTERN', '/^' . GambWPMigrator_PRO_LOCAL_OVERWRITE_PARAMS . '_[a-z0-9]{7,}-[0-9]{8}.json$/');
define("GambWPMigrator_PRO_DUMP_PATH", GambWPMigrator_PRO_SSDIR_PATH . '/dump');
define("GambWPMigrator_PRO_ORIG_FOLDER_PREFIX", 'original_files_');
define('GambWPMigrator_PRO_LIB_PATH', GambWPMigrator____PATH . '/lib');
define('GambWPMigrator_PRO_CERT_PATH', apply_filters('gamb-wp-migrator_pro_certificate_path', GambWPMigrator____PATH . '/src/Libs/Certificates/cacert.pem'));

//RESTRAINT CONSTANTS
define('GambWPMigrator_PRO_PHP_MAX_MEMORY', 4 * GB_IN_BYTES);
define("GambWPMigrator_PRO_MIN_MEMORY_LIMIT", '256M');
define("GambWPMigrator_PRO_DB_MAX_TIME", 5000);
define("GambWPMigrator_PRO_DB_EOF_MARKER", 'gamb-wp-migrator_PRO_MYSQLDUMP_EOF');
define("GambWPMigrator_PRO_DB_MYSQLDUMP_ERROR_CONTAINING_LINE_COUNT", 10);
define("GambWPMigrator_PRO_DB_MYSQLDUMP_ERROR_CHARS_IN_LINE_COUNT", 1000);
define("GambWPMigrator_PRO_SCAN_SITE_ZIP_ARCHIVE_WARNING_SIZE", 350 * MB_IN_BYTES);
define("GambWPMigrator_PRO_SCAN_SITE_WARNING_SIZE", 1.5 * GB_IN_BYTES);

define("GambWPMigrator_PRO_SCAN_WARN_FILE_SIZE", 4 * MB_IN_BYTES);
define("GambWPMigrator_PRO_SCAN_WARN_DIR_SIZE", 100 * MB_IN_BYTES);
define("GambWPMigrator_PRO_SCAN_CACHESIZE", 1 * MB_IN_BYTES);
define("GambWPMigrator_PRO_SCAN_DB_ALL_SIZE", 100 * MB_IN_BYTES);
define("GambWPMigrator_PRO_SCAN_DB_ALL_ROWS", 1000000); //1 million rows
define('GambWPMigrator_PRO_SCAN_DB_TBL_ROWS', 100000); //100K rows per table
define('GambWPMigrator_PRO_SCAN_DB_TBL_SIZE', 10 * MB_IN_BYTES);
define("GambWPMigrator_PRO_SCAN_TIMEOUT", 25); //Seconds
define("GambWPMigrator_PRO_SCAN_MAX_UNREADABLE_COUNT", 1000);
define("GambWPMigrator_PRO_MAX_FAILURE_COUNT", 1000);
define("GambWPMigrator_PRO_BUFFER_DOWNLOAD_SIZE", 4377); // BYTES
define("GambWPMigrator_PRO_DEFAULT_CHUNK_UPLOAD_SIZE", 1024); // KB
define('GambWPMigrator_PRO_SQL_SCRIPT_PHP_CODE_MULTI_THREADED_MAX_RETRIES', 10);
define("GambWPMigrator_PRO_FTP_CURL_CHUNK_SIZE", 2 * MB_IN_BYTES);

define("GambWPMigrator_PRO_MIN_SIZE_DBFILE_WITHOUT_FILTERS", 5120); // SQL CHECK:  File should be at minimum 5K.
                                                                // A base WP install with only Create tables is about 9K
define("GambWPMigrator_PRO_MIN_SIZE_DBFILE_WITH_FILTERS", 800);

define("GambWPMigrator_PRO_ONEDRIVE_UPLOAD_CHUNK_MIN_SIZE_IN_KB", 320);
define("GambWPMigrator_PRO_ONEDRIVE_UPLOAD_CHUNK_DEFAULT_SIZE_IN_KB", 3200);

$GLOBALS['gamb-wp-migrator_PRO_SERVER_LIST'] = array(
    'Apache',
    'LiteSpeed',
    'Nginx',
    'Lighttpd',
    'IIS',
    'WebServerX',
    'uWSGI',
    'Flywheel',
);
$GLOBALS['gamb-wp-migrator_PRO_OPTS_DELETE'] = array(
    'gamb-wp-migrator_pro_ui_view_state',
    'gamb-wp-migrator_pro_package_active',
    'gamb-wp-migrator_pro_settings',
);

$GLOBALS['gamb-wp-migrator_PRO_GLOBAL_FILE_FILTERS_ON'] = true;
$GLOBALS['gamb-wp-migrator_PRO_GLOBAL_DIR_FILTERS_ON']  = true;

/* TRANSIENT OPTIONS */
define('GambWPMigrator_PRO_FRONTEND_TRANSIENT', 'gamb-wp-migrator_pro_frotend_delay');
define('GambWPMigrator_PRO_FRONTEND_ACTION_DELAY', 1 * MINUTE_IN_SECONDS);

define('GambWPMigrator_PRO_INSTALLER_RENAME_KEY', 'rename_delay');
define('GambWPMigrator_PRO_INSTALLER_RENAME_DELAY', 12 * HOUR_IN_SECONDS);

define('GambWPMigrator_PRO_PENDING_CANCELLATION_TRANSIENT', 'gamb-wp-migrator_pro_pending_cancellations');
define('GambWPMigrator_PRO_PENDING_CANCELLATION_TIMEOUT', 1 * DAY_IN_SECONDS);

define('GambWPMigrator_TMP_CLEANUP_CHECK_KEY', 'tmp_cleanup_check');
define('GambWPMigrator_TMP_CLEANUP_CHECK_DELAY', 1 * DAY_IN_SECONDS);

define('GambWPMigrator_PRO_DEFAULT_AJAX_PROTOCOL', 'admin');

/* TODO: Replace all target opening up in different target with the common help target */
define('GambWPMigrator_PRO_HELP_TARGET', '_sc-help');

/* Help URLs */
/* TODO: search for these URLs throughout the code and replace with the corresponding define */
define('GambWPMigrator_PRO_BLOG_URL', 'https://github.com/gamberine/gamb-wp-migrator');
define('GambWPMigrator_PRO_GambWPMigrator_DOCS_URL', GambWPMigrator_PRO_BLOG_URL . '/blob/main/README.md');
define('GambWPMigrator_PRO_USER_GUIDE_URL', GambWPMigrator_PRO_GambWPMigrator_DOCS_URL);
define('GambWPMigrator_PRO_TECH_FAQ_URL', GambWPMigrator_PRO_BLOG_URL . '/blob/main/docs/AUDIT.md');
define('GambWPMigrator_PRO_RECOVERY_GUIDE_URL', GambWPMigrator_PRO_BLOG_URL . '/blob/main/docs/OPERATIONS.md');
define('GambWPMigrator_PRO_DRAG_DROP_GUIDE_URL', GambWPMigrator_PRO_RECOVERY_GUIDE_URL);

define('GambWPMigrator_PRO_LOCKING_FILE_FILENAME', GambWPMigrator____PATH . '/dup_pro_lock.bin');

if (!defined('GambWPMigrator_PRO_INDEX_INCLUDE_HASH')) {
    define('GambWPMigrator_PRO_INDEX_INCLUDE_HASH', false);
}

if (!defined('GambWPMigrator_PRO_INDEX_INCLUDE_INSTALLER_FILES')) {
    define('GambWPMigrator_PRO_INDEX_INCLUDE_INSTALLER_FILES', false);
}

if (!defined('GambWPMigrator_PRO_DISALLOW_IMPORT')) {
    define('GambWPMigrator_PRO_DISALLOW_IMPORT', false);
}

if (!defined('GambWPMigrator_PRO_DISALLOW_RECOVERY')) {
    define('GambWPMigrator_PRO_DISALLOW_RECOVERY', false);
}

if (!defined('GambWPMigrator_AUTH_KEY')) {
    define('GambWPMigrator_AUTH_KEY', '');
}

if (!defined('GambWPMigrator_CAPABILITIES_RESET')) {
    define('GambWPMigrator_CAPABILITIES_RESET', false);
}

if (!defined('GambWPMigrator_CUSTOM_STATS_REMOTE_HOST')) {
    define('GambWPMigrator_CUSTOM_STATS_REMOTE_HOST', '');
}

if (!defined('GambWPMigrator_USTATS_DISALLOW')) {
    define('GambWPMigrator_USTATS_DISALLOW', false);
}

if (!defined('GambWPMigrator_PRO_PRIMARY_OAUTH_SERVER')) {
    define('GambWPMigrator_PRO_PRIMARY_OAUTH_SERVER', 'https://connect.gamb-wp-migrator.com');
}
if (!defined('GambWPMigrator_PRO_SECONDARY_OAUTH_SERVER')) {
    define('GambWPMigrator_PRO_SECONDARY_OAUTH_SERVER', 'https://connect2.gamb-wp-migrator.com');
}
if (!defined('GambWPMigrator_DISABLE_CAP_BASIC')) {
    define('GambWPMigrator_DISABLE_CAP_BASIC', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_CREATE')) {
    define('GambWPMigrator_DISABLE_CAP_CREATE', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_SCHEDULE')) {
    define('GambWPMigrator_DISABLE_CAP_SCHEDULE', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_STORAGE')) {
    define('GambWPMigrator_DISABLE_CAP_STORAGE', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_BACKUP_RESTORE')) {
    define('GambWPMigrator_DISABLE_CAP_BACKUP_RESTORE', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_IMPORT')) {
    define('GambWPMigrator_DISABLE_CAP_IMPORT', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_EXPORT')) {
    define('GambWPMigrator_DISABLE_CAP_EXPORT', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_SETTINGS')) {
    define('GambWPMigrator_DISABLE_CAP_SETTINGS', false);
}
if (!defined('GambWPMigrator_DISABLE_CAP_LICENSE')) {
    define('GambWPMigrator_DISABLE_CAP_LICENSE', false);
}
if (!defined('GambWPMigrator_TABLE_VALIDATION_FILTER_LIST')) {
    // It could be a string for single table or an array for multiple tables
    define('GambWPMigrator_TABLE_VALIDATION_FILTER_LIST', []);
}
