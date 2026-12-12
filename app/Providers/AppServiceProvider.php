<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        Paginator::defaultView('pagination::semantic-ui');
        Paginator::defaultSimpleView('pagination::semantic-ui');
    }
}
