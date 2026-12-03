<?php

/**
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

defined('ABSPATH') || exit;

/** @var string $currentPluginBootFile */

use GambWPMigrator\Pro as GambWPMigrator;

// CHECK IF PLUGIN CAN BE EXECTUED
require_once __DIR__ . '/src/Core/RequirementsInterface.php';
require_once __DIR__ . '/src/Pro/Requirements.php';

if (GambWPMigrator\Requirements::canRun($currentPluginBootFile) === false) {
    return;
} else {
    // NOTE: Plugin code must be inside a conditional block to prevent functions definition, simple return is not enough
    define('GambWPMigrator____PATH', dirname($currentPluginBootFile));
    define('GambWPMigrator____FILE', $currentPluginBootFile);
    define('GambWPMigrator____PLUGIN_URL', plugins_url('', $currentPluginBootFile));

    require_once GambWPMigrator____PATH . '/src/Utils/AbstractAutoloader.php';
    require_once GambWPMigrator____PATH . '/src/Utils/Autoloader.php';
    \GambWPMigrator\Utils\Autoloader::register();

    require_once GambWPMigrator____PATH . "/helper.php";
    require_once GambWPMigrator____PATH . "/define.php";
    \GambWPMigrator\Core\Bootstrap::init(GambWPMigrator\Requirements::getAddsHash());
}
