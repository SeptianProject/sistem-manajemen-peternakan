<?php

namespace App\Modules\Livestock;

use App\Modules\Management\Http\Controllers\ResourceController;
use App\Modules\ModuleServiceProvider;
use Illuminate\Support\Facades\Route;

class LivestockServiceProvider extends ModuleServiceProvider
{
    public function boot(): void
    {
        Route::middleware(['web', 'auth'])->prefix('admin')->name('admin.')->group(function (): void {
            Route::get('jenis-ternak', [ResourceController::class, 'index'])->name('jenis-ternak.index')->defaults('resource', 'jenis-ternak');
            Route::get('jenis-ternak/create', [ResourceController::class, 'create'])->name('jenis-ternak.create')->defaults('resource', 'jenis-ternak');
            Route::post('jenis-ternak', [ResourceController::class, 'store'])->name('jenis-ternak.store')->defaults('resource', 'jenis-ternak');
            Route::get('jenis-ternak/{id}/edit', [ResourceController::class, 'edit'])->name('jenis-ternak.edit')->defaults('resource', 'jenis-ternak');
            Route::put('jenis-ternak/{id}', [ResourceController::class, 'update'])->name('jenis-ternak.update')->defaults('resource', 'jenis-ternak');
            Route::delete('jenis-ternak/{id}', [ResourceController::class, 'destroy'])->name('jenis-ternak.destroy')->defaults('resource', 'jenis-ternak');
        });

        $this->registerRoleResources('owner', ['ternak', 'kandang']);
        $this->registerRoleResources('staff', ['ternak']);
    }

    private function registerRoleResources(string $prefix, array $resources): void
    {
        Route::middleware(['web', 'auth'])->prefix($prefix)->name($prefix.'.')->group(function () use ($resources): void {
            foreach ($resources as $resource) {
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
