<?php

namespace VendorGambWPMigrator\Psr\Http\Client;

use VendorGambWPMigrator\Psr\Http\Message\RequestInterface;
use VendorGambWPMigrator\Psr\Http\Message\ResponseInterface;
interface ClientInterface
{
    /**
     * Sends a PSR-7 request and returns a PSR-7 response.
     *
     * @param RequestInterface $request
     *
     * @return ResponseInterface
     *
     * @throws \VendorGambWPMigrator\Psr\Http\Client\ClientExceptionInterface If an error happens while processing the request.
     */
    public function sendRequest(RequestInterface $request): ResponseInterface;
}
