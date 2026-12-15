<?php

use App\Modules\Auth\AuthServiceProvider;
use App\Modules\Commerce\CommerceServiceProvider;
use App\Modules\Dashboard\DashboardServiceProvider;
use App\Modules\Identity\IdentityServiceProvider;
use App\Modules\Livestock\LivestockServiceProvider;
use App\Modules\Management\ManagementServiceProvider;
use App\Modules\Operations\OperationsServiceProvider;
use App\Providers\AppServiceProvider;

return [
    AuthServiceProvider::class,
    CommerceServiceProvider::class,
    DashboardServiceProvider::class,
    IdentityServiceProvider::class,
    LivestockServiceProvider::class,
    ManagementServiceProvider::class,
    OperationsServiceProvider::class,
    AppServiceProvider::class,
];
