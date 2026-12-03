<?php

namespace VendorGambWPMigrator\Cron;

interface FieldFactoryInterface
{
    public function getField(int $position): FieldInterface;
}
