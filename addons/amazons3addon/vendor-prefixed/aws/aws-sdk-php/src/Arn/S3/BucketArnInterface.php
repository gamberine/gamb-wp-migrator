<?php

namespace VendorGambWPMigrator\Aws\Arn\S3;

use VendorGambWPMigrator\Aws\Arn\ArnInterface;
/**
 * @internal
 */
interface BucketArnInterface extends ArnInterface
{
    public function getBucketName();
}
