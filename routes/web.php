<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;

// Test route
Route::get('/test', function () {
    return view('dashboard', [
        'totalSales' => 6619.86,
        'averageSaleValue' => 48.68,
        'averageItemsPerSale' => 2.8,
        'totalOutlets' => 10000,
        'salesTarget' => 800.80,
        'avgSalesTarget' => 61.34,
        'avgItemsPerSale' => 8,
        'pendingTransfers' => 1,
        'dispatchedOrders' => 6,
        'recentProducts' => collect([])
    ]);
});

// Dashboard - Temporary fix
Route::get('/', function () {
    return app(App\Http\Controllers\DashboardController::class)->index();
})->name('dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');

// POS System
Route::prefix('pos')->name('pos.')->group(function () {
    Route::get('/', [POSController::class, 'index'])->name('index');
    Route::get('/get-cart', [POSController::class, 'getCart'])->name('get-cart');
    Route::post('/add-item', [POSController::class, 'addItem'])->name('add-item');
    Route::post('/remove-item', [POSController::class, 'removeItem'])->name('remove-item');
    Route::post('/checkout', [POSController::class, 'checkout'])->name('checkout');
    Route::get('/receipt/{sale}', [POSController::class, 'receipt'])->name('receipt');
});

// Products & Catalog
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update');
    Route::post('/{product}/toggle-active', [ProductController::class, 'toggleActive'])->name('toggle-active');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
});

// Inventory Management
Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::post('/restock', [InventoryController::class, 'restock'])->name('restock');
    Route::get('/low-stock', [InventoryController::class, 'lowStock'])->name('low-stock');
    Route::get('/ai-suggestions', [InventoryController::class, 'aiSuggestions'])->name('ai-suggestions');
    Route::get('/{product}/edit', [InventoryController::class, 'edit'])->name('edit');
    Route::put('/{product}', [InventoryController::class, 'update'])->name('update');
});

// Customers
Route::prefix('customers')->name('customers.')->group(function () {
    Route::get('/', [CustomerController::class, 'index'])->name('index');
    Route::get('/create', [CustomerController::class, 'create'])->name('create');
    Route::post('/', [CustomerController::class, 'store'])->name('store');
    Route::get('/{customer}', [CustomerController::class, 'show'])->name('show');
    Route::get('/{customer}/edit', [CustomerController::class, 'edit'])->name('edit');
    Route::put('/{customer}', [CustomerController::class, 'update'])->name('update');
    Route::delete('/{customer}', [CustomerController::class, 'destroy'])->name('destroy');
});

// Reports & Analytics
Route::prefix('reports')->name('reports.')->group(function () {
    Route::get('/', [ReportController::class, 'index'])->name('index');
    Route::get('/export', [ReportController::class, 'export'])->name('export');
    Route::get('/sales', [ReportController::class, 'sales'])->name('sales');
    Route::get('/sales/export', [ReportController::class, 'exportSales'])->name('sales.export');
    Route::get('/inventory', [ReportController::class, 'inventory'])->name('inventory');
    Route::get('/inventory/export', [ReportController::class, 'exportInventory'])->name('inventory.export');
    Route::get('/customers', [ReportController::class, 'customers'])->name('customers');
    Route::get('/products', [ReportController::class, 'products'])->name('products');
    Route::get('/financial', [ReportController::class, 'financial'])->name('financial');
    Route::get('/ai-insights', [ReportController::class, 'aiInsights'])->name('ai-insights');
});

// Settings
Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::post('/update', [SettingsController::class, 'update'])->name('update');
});

// Sales Records
Route::get('/sales/records', [App\Http\Controllers\SalesController::class, 'records'])->name('sales.records');

// AI Insights & Predictions
Route::get('/ai/insights', [App\Http\Controllers\AIInsightsController::class, 'index'])->name('ai.insights');

// AI Chat API
Route::post('/api/ai-chat', [App\Http\Controllers\AIChatController::class, 'chat'])->name('ai.chat');

// Notifications API
Route::get('/api/low-stock-notifications', [App\Http\Controllers\InventoryController::class, 'getLowStockNotifications'])->name('api.low-stock-notifications');

// Debug route to check sales
Route::get('/debug/sales-today', function() {
    $today = \Carbon\Carbon::now()->toDateString();
    $sales = \App\Models\Sale::whereDate('created_at', $today)->get();
    
    return response()->json([
        'today_date' => $today,
        'server_time' => \Carbon\Carbon::now()->toDateTimeString(),
        'server_timezone' => config('app.timezone'),
        'sales_count' => $sales->count(),
        'sales' => $sales->map(function($sale) {
            return [
                'id' => $sale->id,
                'created_at' => $sale->created_at->toDateTimeString(),
                'status' => $sale->status,
                'total_amount' => $sale->total_amount,
            ];
        }),
        'total_amount' => $sales->sum('total_amount'),
    ]);
});
