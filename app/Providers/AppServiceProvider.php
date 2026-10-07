<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Builder;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Builder::macro('paginateOrAll', function (bool $paginate,int|string $perPage) {
            if (!$paginate) {
                 return $this->get();
            }
            if($perPage === 'all'){
                $perPage = $this->count();
            }
            return $this->paginate($perPage);
        });
    }
}
