<?php

namespace App\Providers;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('delete-records', fn (User $user): bool => $user->isAdmin());

        // A branch ID must never resolve as a supplier.
        Route::bind('supplier', fn (string $id) => Organization::suppliers()->findOrFail($id));
    }
}
