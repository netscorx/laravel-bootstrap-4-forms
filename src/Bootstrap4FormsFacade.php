<?php

namespace NetoJose\Bootstrap4Forms;

use Illuminate\Support\Facades\Facade;

/**
 * @mixin FormService
 */
class Bootstrap4FormsFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'bootstrap4-form';
    }
}
