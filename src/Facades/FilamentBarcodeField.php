<?php

namespace Tivents\FilamentBarcodeField\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Tivents\FilamentBarcodeField\FilamentBarcodeField
 */
class FilamentBarcodeField extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Tivents\FilamentBarcodeField\FilamentBarcodeField::class;
    }
}
