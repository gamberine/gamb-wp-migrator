<?php

namespace VendorGambWPMigrator\Aws\Api\Parser;

use VendorGambWPMigrator\Aws\Api\Service;
use VendorGambWPMigrator\Aws\Api\StructureShape;
use VendorGambWPMigrator\Aws\CommandInterface;
use VendorGambWPMigrator\Aws\ResultInterface;
use VendorGambWPMigrator\Psr\Http\Message\ResponseInterface;
use VendorGambWPMigrator\Psr\Http\Message\StreamInterface;
/**
 * @internal
 */
abstract class AbstractParser
{
    /** @var \VendorGambWPMigrator\Aws\Api\Service Representation of the service API*/
    protected $api;
    /** @var callable */
    protected $parser;
    /**
     * @param Service $api Service description.
     */
    public function __construct(Service $api)
    {
        $this->api = $api;
    }
    /**
     * @param CommandInterface  $command  Command that was executed.
     * @param ResponseInterface $response Response that was received.
     *
     * @return ResultInterface
     */
    abstract public function __invoke(CommandInterface $command, ResponseInterface $response);
    abstract public function parseMemberFromStream(StreamInterface $stream, StructureShape $member, $response);
}
