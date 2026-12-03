<?php

/**
 * gamb-wp-migrator messages sections
 *
 * @package   gamb-wp-migrator
 * @copyright (c) 2022, Snap Creek LLC
 */

use GambWPMigrator\Addons\FtpAddon\Models\FTPStorage;

defined("ABSPATH") or die("");

/**
 * Variables
 *
 * @var \gamb-wp-migrator\Core\Controllers\ControllersManager $ctrlMng
 * @var \gamb-wp-migrator\Core\Views\TplMng  $tplMng
 * @var array<string, mixed> $tplData
 */

$uploadChunkSize   = $tplData['uploadChunkSize'];
$downloadChunkSize = $tplData['downloadChunkSize'];
?>
<div class="dup-accordion-wrapper display-separators close" >
    <div class="accordion-header" >
        <h3 class="title"><?php echo esc_html(FTPStorage::getStypeName()); ?></h3>
    </div>
    <div class="accordion-content">
        <label class="lbl-larger" >
            <?php esc_html_e("Upload Chunk Size", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input
                class="text-right inline-display width-tiny margin-bottom-0"
                name="ftp_upload_chunksize_in_mb"
                id="ftp_upload_chunksize_in_mb"
                type="number"
                min="<?php echo (int) FTPStorage::MIN_UPLOAD_CHUNK_SIZE_IN_MB; ?>"
                max="<?php echo (int) FTPStorage::MAX_UPLOAD_CHUNK_SIZE_IN_MB; ?>"
                data-parsley-required
                data-parsley-type="number"
                data-parsley-errors-container="#ftp_upload_chunksize_in_mb_error_container"
                value="<?php echo (int) $uploadChunkSize; ?>"
            >&nbsp;<b>MB</b>
            <div id="ftp_upload_chunksize_in_mb_error_container" class="gamb-wp-migrator-error-container"></div>
            <p class="description">
                <?php esc_html_e('How much should be uploaded to the server per attempt.', 'gamb-wp-migrator'); ?>
                <?php echo esc_html(sprintf(__('Min size %smb.', 'gamb-wp-migrator'), FTPStorage::MIN_UPLOAD_CHUNK_SIZE_IN_MB)); ?>
            </p>
        </div>
    
        <label class="lbl-larger" >
            <?php esc_html_e("Download Chunk Size", 'gamb-wp-migrator'); ?>
        </label>
        <div class="margin-bottom-1" >
            <input
                class="text-right inline-display width-tiny margin-bottom-0"
                name="ftp_download_chunksize_in_mb"
                id="ftp_download_chunksize_in_mb"
                type="number"
                min="<?php echo (int) FTPStorage::MIN_DOWNLOAD_CHUNK_SIZE_IN_MB; ?>"
                max="<?php echo (int) FTPStorage::MAX_DOWNLOAD_CHUNK_SIZE_IN_MB; ?>"
                data-parsley-required
                data-parsley-type="number"
                data-parsley-errors-container="#ftp_download_chunksize_in_mb_error_container"
                value="<?php echo (int) $downloadChunkSize; ?>"
            >&nbsp;<b>MB</b>
            <div id="ftp_download_chunksize_in_mb_error_container" class="gamb-wp-migrator-error-container"></div>
            <p class="description">
                <?php esc_html_e('How much should be downloaded from the server per attempt.', 'gamb-wp-migrator'); ?>
                <?php echo esc_html(sprintf(__('Min size %smb.', 'gamb-wp-migrator'), FTPStorage::MIN_DOWNLOAD_CHUNK_SIZE_IN_MB)); ?>
            </p>
        </div>
    </div>
</div>
