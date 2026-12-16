<?php

namespace NetoJose\Bootstrap4Forms;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;

class Bootstrap4FormsServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->app->singleton('bootstrap4-form', fn () => new FormService());
    }

    public function provides(): array
    {
        return ['bootstrap4-form'];
    }
}
