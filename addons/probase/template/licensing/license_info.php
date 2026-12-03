<?php

/**
 * @package gamb-wp-migrator
 */

use GambWPMigrator\Addons\ProBase\License\License;
use GambWPMigrator\Addons\ProBase\LicensingController;
use GambWPMigrator\Addons\ProBase\Models\LicenseData;
use GambWPMigrator\Core\Controllers\PageAction;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var gamb-wp-migrator\Core\Views\TplMng $tplMng
 * @var array<string, mixed> $tplData
 * @var gamb-wp-migrator\Core\Controllers\PageAction $refreshAction
 */
$refreshAction = $tplData['actions'][LicensingController::ACTION_FORCE_REFRESH];
?>
<p>
    <i>
        <?php
        printf(
            esc_html_x(
                'If your license has been updated or is incorrect, then please %1$sForce a Refresh%2$s.',
                '1: <a> tag, 2: </a> tag',
                'gamb-wp-migrator'
            ),
            '<a href="' . esc_url($refreshAction->getUrl()) . '">',
            '</a>'
        );
        ?>
    </i>
</p>
<div id="dup-license-info" >
    <?php
    switch (LicenseData::getInstance()->getStatus()) {
        case LicenseData::STATUS_VALID:
            $statusClass = "";
            $statusText  = '<b>' . License::getLicenseToString() . '</b> ' . __('License expires on', 'gamb-wp-migrator') . ' ';
            $statusText .= '<b>' . LicenseData::getInstance()->getExpirationDate(get_option('date_format')) . '</b> ';

            $expDays     = LicenseData::getInstance()->getExpirationDays();
            $statusText .= ' (';
            if ($expDays === false) {
                $statusText .= __('no data', 'gamb-wp-migrator');
            } elseif ($expDays <= 0) {
                $statusText .= __('expired', 'gamb-wp-migrator');
            } elseif ($expDays == PHP_INT_MAX) {
                $statusText .= __('no expiration', 'gamb-wp-migrator');
            } else {
                $statusText .= sprintf(__('%d days left', 'gamb-wp-migrator'), $expDays);
            }
            $statusText .= ')';
            break;
        case LicenseData::STATUS_INACTIVE:
            $statusClass = "alert-color";
            $statusText  = __('License Inactive', 'gamb-wp-migrator');
            break;
        case LicenseData::STATUS_SITE_INACTIVE:
            $statusClass = "alert-color";
            if (LicenseData::getInstance()->haveNoActivationsLeft()) {
                $statusText = __('License Inactive (out of site licenses).', 'gamb-wp-migrator') . '<br>' . License::getNoActivationLeftMessage();
            } else {
                $statusText = __('License Inactive', 'gamb-wp-migrator');
            }
            break;
        case LicenseData::STATUS_EXPIRED:
            $statusClass = "alert-color";
            $statusText  = sprintf(
                _x(
                    'Your gamb-wp-migrator Pro license key has expired so you aren\'t getting important updates! %1$sRenew your license now%2$s',
                    '1: <a> tag, 2: </a> tag',
                    'gamb-wp-migrator'
                ),
                '<a target="_blank" href="' . esc_url(License::getLicenseCheckoutURL()) . '">',
                '</a>'
            );
            break;
        case LicenseData::STATUS_INVALID:
        case LicenseData::STATUS_UNKNOWN:
        default:
            // https://gamb-wp-migrator.com/knowledge-base/how-to-resolve-license-activation-issues/
            $statusClass = "alert-color";
            $statusText  = sprintf(
                _x(
                    'License %1$s',
                    '1: License status (Invalid, Unknown)',
                    'gamb-wp-migrator'
                ),
                '</b>' . LicenseData::getInstance()->getLicenseStatusString() . '<br/>'
            );
            break;
    }
    ?>
    <div class="<?php echo esc_attr($statusClass); ?>" >
        <?php
        echo wp_kses(
            $statusText,
            [
                'a'  => [
                    'href'   => [],
                    'target' => [],
                ],
                'b'  => [],
                'br' => [],
            ]
        );
        ?>
    </div>
    <ul class="dup-license-type-info no-bullet">
        <li>
            <?php
            $checkedClass = (LicenseData::getInstance()->getStatus() == LicenseData::STATUS_VALID ? 'far fa-check-circle' : 'far fa-circle');
            $sitesLimit   = (License::isUnlimited() ? __('Unlimited', 'gamb-wp-migrator') :  LicenseData::getInstance()->getLicenseLimit());
            $sitesCount   = (LicenseData::getInstance()->getSiteCount() < 0 ? '?' : LicenseData::getInstance()->getSiteCount());
            ?>
            <i class="<?php echo esc_attr($checkedClass); ?>"></i>
            <?php
            printf(
                esc_html_x(
                    'Site Licenses: %1$s of %2$s',
                    '1 = (string) Site Licenses, 2 = (number) Active sites, 3 = (number) License limit',
                    'gamb-wp-migrator'
                ),
                esc_html($sitesCount),
                esc_html($sitesLimit)
            );
            $tipContent = __(
                'Indicates the number of sites the plugin can be active on at any one time. 
                At any point you may deactivate/uninstall the plugin to free up the license and use the plugin elsewhere if needed.',
                'gamb-wp-migrator'
            );
            ?>
            <i
            class='fa-solid fa-question-circle fa-sm dark-gray-color'
            data-tooltip-title='<?php esc_attr_e('Site Licenses', 'gamb-wp-migrator') ?>'
            data-tooltip='<?php echo esc_attr($tipContent) ?>'
            >
            </i>
        </li>
        <li>
            <?php
            $checkedClass = License::can(License::CAPABILITY_POWER_TOOLS) ? 'far fa-check-circle' : 'far fa-circle';
            $tipContent   = __(
                'Enhanced features that greatly improve the productivity of serious users. Include hourly schedules, 
                installer branding, salt & key replacement, priority support and more.',
                'gamb-wp-migrator'
            );
            ?>
            <i class="<?php echo esc_attr($checkedClass); ?>"></i>
            <?php esc_html_e('Powertools', 'gamb-wp-migrator') ?>
            <i
            class='fa-solid fa-question-circle fa-sm dark-gray-color'
            data-tooltip-title='<?php echo esc_attr_e('Powertools', 'gamb-wp-migrator') ?>'
            data-tooltip='<?php echo esc_attr($tipContent) ?>'
            >
            </i>
        </li>
        <li>
            <?php
            $checkedClass = License::can(License::CAPABILITY_MULTISITE_PLUS) ? 'far fa-check-circle' : 'far fa-circle';
            $tipContent   = __(
                'Adds the ability to install a subsite as a standalone site,
                insert a standalone site into a multisite, or insert a subsite from the same/different multisite into a multisite.',
                'gamb-wp-migrator'
            );
            ?>
            <i class="<?php echo esc_attr($checkedClass) ?>"></i>
            <?php esc_html_e('Multisite Plus+', 'gamb-wp-migrator') ?>
            <i
            class='fa-solid fa-question-circle fa-sm dark-gray-color'
            data-tooltip-title='<?php echo esc_attr_e('Multisite Plus+', 'gamb-wp-migrator') ?>'
            data-tooltip='<?php echo esc_attr($tipContent) ?>'
            >
            </i>
        </li>
        <?php if (License::canBeUpgraded()) { ?>
        <li>
            <div class="margin-top-1" >
                <?php
                printf(
                    esc_html_x(
                        '🔥 To unlock more features see our %1$sUpgrade Offers%2$s.',
                        '1: <a> tag, 2: </a> tag',
                        'gamb-wp-migrator'
                    ),
                    '<a class="dup-upgrade-license-link primary-color" href="' . esc_url(License::getUpsellURL()) . '" target="_blank">',
                    '</a>'
                );
                ?>
            </div>
        </li>
        <?php } ?>
    </ul>
    
</div>