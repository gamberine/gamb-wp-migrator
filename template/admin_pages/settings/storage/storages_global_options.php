<?php

/**
 * @package gamb-wp-migrator
 */

defined("ABSPATH") or die("");

use GambWPMigrator\Controllers\SettingsPageController;
use GambWPMigrator\Models\Storages\StoragesUtil;

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */

StoragesUtil::renderGlobalOptions();
