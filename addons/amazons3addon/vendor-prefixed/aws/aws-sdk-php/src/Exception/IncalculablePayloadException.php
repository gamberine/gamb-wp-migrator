<?php

namespace VendorGambWPMigrator\Aws\Exception;

use VendorGambWPMigrator\Aws\HasMonitoringEventsTrait;
use VendorGambWPMigrator\Aws\MonitoringEventsInterface;
class IncalculablePayloadException extends \RuntimeException implements MonitoringEventsInterface
{
    use HasMonitoringEventsTrait;
}
