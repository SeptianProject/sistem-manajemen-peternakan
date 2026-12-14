<?php

namespace App\Modules\Identity;

use App\Modules\Management\Http\Controllers\ResourceController;
use App\Modules\ModuleServiceProvider;
use Illuminate\Support\Facades\Route;

class IdentityServiceProvider extends ModuleServiceProvider
{
    public function boot(): void
    {
        Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function (): void {
            foreach (['clients', 'users'] as $resource) {
                Route::get($resource, [ResourceController::class, 'index'])->name($resource.'.index')->defaults('resource', $resource);
                Route::get($resource.'/create', [ResourceController::class, 'create'])->name($resource.'.create')->defaults('resource', $resource);
                Route::post($resource, [ResourceController::class, 'store'])->name($resource.'.store')->defaults('resource', $resource);
                Route::get($resource.'/{id}/edit', [ResourceController::class, 'edit'])->name($resource.'.edit')->defaults('resource', $resource);
                Route::put($resource.'/{id}', [ResourceController::class, 'update'])->name($resource.'.update')->defaults('resource', $resource);
                Route::delete($resource.'/{id}', [ResourceController::class, 'destroy'])->name($resource.'.destroy')->defaults('resource', $resource);
            }
        });
    }
}
