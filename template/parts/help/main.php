<?php

/**
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Utils\Help\Help;
use GambWPMigrator\Utils\Support\SupportToolkit;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 */
?>
<div id="gamb-wp-migrator-help-wrapper">
    <div id="gamb-wp-migrator-help-header">
        <img src="<?php echo esc_url(GambWPMigrator_PRO_PLUGIN_URL . 'assets/img/gamb-wp-migrator-header-logo.svg'); ?>" />
    </div>
    <div id="gamb-wp-migrator-help-content">
        <div id="gamb-wp-migrator-help-search">
            <input type="text" placeholder="<?php esc_attr_e("Search", "gamb-wp-migrator"); ?>" />
            <ul id="gamb-wp-migrator-help-search-results"></ul>
            <div id="gamb-wp-migrator-help-search-results-empty"><?php esc_html_e("No results found", "gamb-wp-migrator"); ?></div>
        </div>
        <div id="gamb-wp-migrator-context-articles">
            <?php if (count(Help::getInstance()->getArticlesByTag($tplData['tag'])) > 0) : ?>
                <h2><?php esc_html_e("Related Articles", "gamb-wp-migrator"); ?></h2>
                <?php $tplMng->render('parts/help/article-list', ['articles' => Help::getInstance()->getArticlesByTag($tplData['tag'])]); ?>
            <?php endif; ?>
        </div>
        <div id="gamb-wp-migrator-help-categories">
            <?php $tplMng->render('parts/help/category-list', ['categories' => Help::getInstance()->getTopLevelCategories()]); ?>
        </div>
        <div id="gamb-wp-migrator-help-footer">
            <div class="gamb-wp-migrator-help-footer-block">
                <i aria-hidden="true" class="fa fa-file-alt"></i>
                <h3><?php esc_html_e("View Documentation", "gamb-wp-migrator"); ?></h3>
                <p>
                    <?php esc_html_e("Browse documentation, reference material, and tutorials for gamb-wp-migrator.", "gamb-wp-migrator"); ?>
                </p>
                <a 
                    href="<?php echo esc_url(GambWPMigrator_PRO_BLOG_URL . 'docs'); ?>"
                    rel="noopener noreferrer" 
                    target="_blank" 
                    class="button">
                  <?php esc_html_e("View All Documentation", "gamb-wp-migrator"); ?>
                </a>
            </div>
            <div class="gamb-wp-migrator-help-footer-block">
                <i aria-hidden="true" class="fa fa-life-ring"></i>
                <h3><?php esc_html_e("Get Support", "gamb-wp-migrator"); ?></h3>
                <p>
                    <?php esc_html_e("You can access our world-class support below.", "gamb-wp-migrator"); ?>
                    <?php echo wp_kses(
                        sprintf(
                            _x(
                                'If reporting a bug, remember to include the %1$s to speed up the debugging process.',
                                '1: diagnostic data link with label or link to instructions to download logs manually',
                                'gamb-wp-migrator'
                            ),
                            SupportToolkit::getDiagnosticInfoLinks()
                        ),
                        [
                            'a' => [
                                'href'   => [],
                                'target' => [],
                            ],
                        ]
                    ); ?>
                </p>
                <a 
                    href="<?php echo esc_url(GambWPMigrator_PRO_BLOG_URL . 'my-account/support/'); ?>"
                    rel="noopener noreferrer" 
                    target="_blank" 
                    class="button">
                    <?php esc_html_e("Get Support", "gamb-wp-migrator"); ?>
                </a>
            </div>
        </div>
    </div>
</div>
