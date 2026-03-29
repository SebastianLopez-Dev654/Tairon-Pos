<?php

require_once __DIR__ . '/app/Repositories/MockRepository.php';
require_once __DIR__ . '/app/Services/ProductService.php';
require_once __DIR__ . '/app/Services/CustomerService.php';
require_once __DIR__ . '/app/Services/SaleService.php';
require_once __DIR__ . '/app/Services/InventoryService.php';
require_once __DIR__ . '/app/Services/CashService.php';
require_once __DIR__ . '/app/Services/CreditService.php';
require_once __DIR__ . '/app/Services/PurchaseService.php';
require_once __DIR__ . '/app/Services/SettingsService.php';
require_once __DIR__ . '/app/Services/HistoryService.php';
require_once __DIR__ . '/app/Services/PosEngineService.php';
require_once __DIR__ . '/app/Http/Controllers/Api/HealthController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/DashboardController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/ProductController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/CustomerController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/SaleController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/InventoryController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/CashController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/CreditController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/PurchaseController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/SettingsController.php';
require_once __DIR__ . '/app/Http/Controllers/Api/HistoryController.php';

use App\Repositories\MockRepository;
use App\Services\ProductService;
use App\Services\CustomerService;
use App\Services\SaleService;
use App\Services\InventoryService;
use App\Services\CashService;
use App\Services\CreditService;
use App\Services\PurchaseService;
use App\Services\SettingsService;
use App\Services\HistoryService;
use App\Services\PosEngineService;
use App\Http\Controllers\Api\HealthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\InventoryController;
use App\Http\Controllers\Api\CashController;
use App\Http\Controllers\Api\CreditController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\HistoryController;

$repository = new MockRepository(__DIR__ . '/storage/app/mock');
$engine = new PosEngineService($repository);

return [
    'health' => new HealthController(),
    'dashboard' => new DashboardController($engine),
    'products' => new ProductController(new ProductService($repository)),
    'customers' => new CustomerController(new CustomerService($repository)),
    'sales' => new SaleController(new SaleService($repository)),
    'inventories' => new InventoryController(new InventoryService($repository)),
    'cash' => new CashController(new CashService($repository)),
    'credits' => new CreditController(new CreditService($repository)),
    'purchases' => new PurchaseController(new PurchaseService($repository)),
    'settings' => new SettingsController(new SettingsService($repository)),
    'history' => new HistoryController(new HistoryService($repository)),
];
