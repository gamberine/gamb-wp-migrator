<?php

namespace VendorGambWPMigrator\Aws\Arn\S3;

use VendorGambWPMigrator\Aws\Arn\ArnInterface;
/**
 * @internal
 */
interface OutpostsArnInterface extends ArnInterface
{
    public function getOutpostId();
}
