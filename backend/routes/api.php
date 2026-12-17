
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MerchantInvoiceController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CustomerMenuController;
use App\Http\Controllers\Api\CustomerOrderController;
use App\Http\Controllers\Api\CustomerInvoiceController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AuthController::class, 'logout']);

    // CRUD Menu Merchant
    Route::get('/merchant/menus', [MenuController::class, 'index']);
    Route::post('/merchant/menus', [MenuController::class, 'store']);
    Route::get('/merchant/menus/{id}', [MenuController::class, 'show']);
    Route::post('/merchant/menus/{id}', [MenuController::class, 'update']);
    Route::delete('/merchant/menus/{id}', [MenuController::class, 'destroy']);

    // Pesanan Merchant
    Route::get('/merchant/orders', [OrderController::class, 'merchantOrders']);
    Route::get('/merchant/orders/{id}', [OrderController::class, 'showMerchantOrder']);
    Route::put('/merchant/orders/{id}/status', [OrderController::class, 'updateStatus']);

    // Invoice Merchant
    Route::get('/merchant/invoices', [MerchantInvoiceController::class, 'index']);
    Route::get('/merchant/invoices/{id}', [MerchantInvoiceController::class, 'show']);

    // Menu untuk Customer (browse)
    Route::get('/menus', [CustomerMenuController::class, 'index']);
    Route::get('/menus/{id}', [CustomerMenuController::class, 'show']);

    // Pesanan Customer
    Route::get('/customer/orders', [CustomerOrderController::class, 'index']);
    Route::post('/customer/orders', [CustomerOrderController::class, 'store']);
    Route::get('/customer/orders/{id}', [CustomerOrderController::class, 'show']);

    // Invoice Customer
    Route::get('/customer/invoices', [CustomerInvoiceController::class, 'index']);
    Route::get('/customer/invoices/{id}', [CustomerInvoiceController::class, 'show']);
});
