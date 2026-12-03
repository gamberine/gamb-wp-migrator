<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Utils\Help\Help;
use GambWPMigrator\Libs\Snap\SnapJson;

defined("ABSPATH") || exit;

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 */

$helpPageUrl = SnapJson::jsonEncode(Help::getHelpPageUrl());
?>
<div id="dup-meta-screen" class="dup-styles"></div>
<div class="dup-header dup-styles">
    <img src="<?php echo esc_url(GambWPMigrator_PRO_PLUGIN_URL . 'assets/img/gamb-wp-migrator-header-logo.svg'); ?>" alt="Gamb WP Migrator" width="320" height="50">
    <a class="dup-global-help" href="https://github.com/gamberine/gamb-wp-migrator/blob/main/README.md" target="_blank" rel="noopener noreferrer">Documenta??o</a>
</div>
