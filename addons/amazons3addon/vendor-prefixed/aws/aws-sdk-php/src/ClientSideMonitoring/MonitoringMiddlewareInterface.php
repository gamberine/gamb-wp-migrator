<?php

namespace VendorGambWPMigrator\Aws\ClientSideMonitoring;

use VendorGambWPMigrator\Aws\CommandInterface;
use VendorGambWPMigrator\Aws\Exception\AwsException;
use VendorGambWPMigrator\Aws\ResultInterface;
use VendorGambWPMigrator\GuzzleHttp\Psr7\Request;
use VendorGambWPMigrator\Psr\Http\Message\RequestInterface;
/**
 * @internal
 */
interface MonitoringMiddlewareInterface
{
    /**
     * Data for event properties to be sent to the monitoring agent.
     *
     * @param RequestInterface $request
     * @return array
     */
    public static function getRequestData(RequestInterface $request);
    /**
     * Data for event properties to be sent to the monitoring agent.
     *
     * @param ResultInterface|AwsException|\Exception $klass
     * @return array
     */
    public static function getResponseData($klass);
    public function __invoke(CommandInterface $cmd, RequestInterface $request);
}
