<?php

namespace VendorGambWPMigrator\Spatie\Dropbox;

interface TokenProvider
{
    public function getToken(): string;
}
