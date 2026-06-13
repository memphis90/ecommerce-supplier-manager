<?php

namespace App\Facades;

use App\Models\Supplier;
use Illuminate\Support\Facades\Facade;

/**
 * Gateway statico al model Supplier (stessa logica della ProductFacade).

 */
class SupplierFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return Supplier::class;
    }
}
