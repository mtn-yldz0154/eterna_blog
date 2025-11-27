<?php

namespace App\Providers;

use App\DDD\Domain\IAuthRepository;
use App\DDD\Domain\IBlogRepository;
use App\DDD\Domain\IAdminRepository;
use Illuminate\Support\ServiceProvider;
use App\DDD\Insfrastructure\AuthRepository;
use App\DDD\Insfrastructure\BlogRepository;
use App\DDD\Insfrastructure\AdminRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IBlogRepository::class, BlogRepository::class);
        $this->app->bind(IAuthRepository::class, AuthRepository::class);
        $this->app->bind(IAdminRepository::class, AdminRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // PHP 8.5+ deprecation uyarılarını önlemek için database options'ı override et
        if (version_compare(PHP_VERSION, '8.5', '>=')) {
            config([
                'database.connections.mysql.options' => [],
                'database.connections.mariadb.options' => [],
            ]);
        }
    }
}
