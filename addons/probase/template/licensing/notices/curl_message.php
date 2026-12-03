<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Views\ViewHelper;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 */
?>
<p>
    <?php
    echo wp_kses(
        __(
            '<b>CURL isn\'t enabled.</b> This module is far more reliable for remote communication.',
            'gamb-wp-migrator'
        ),
        ViewHelper::GEN_KSES_TAGS
    );
    ?>
    </br>
    <?php esc_html_e('A possible solution to the problem could be to activate it.', 'gamb-wp-migrator'); ?>
    </br>
    <?php
        printf(
            wp_kses(
                _x(
                    'For detailed steps on how to enable cURL please see <b>Solution 3, Issue A</b> in %1$sthis FAQ Entry%2$s.',
                    '%1$s and %2$s represents the opening and closing HTML tags for an anchor or link',
                    'gamb-wp-migrator'
                ),
                ViewHelper::GEN_KSES_TAGS
            ),
            '<a href="' . esc_url(GambWPMigrator_PRO_GambWPMigrator_DOCS_URL . 'how-to-resolve-license-activation-issues/') . '" target="_blank">',
            '</a>'
        );
        ?>
    <br/>
</p>
