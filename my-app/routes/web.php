<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\InvoiceViewController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin
Route::get('/admin-dashboard', [AdminDashboardController::class, 'dashboard'])->name('admin.dashboard');

Route::get('/admin-create-staff', [StaffController::class, 'create'])->name('admin.createStaff');
Route::post('/staff/save', [StaffController::class, 'saveStaff'])->name('saveStaff');

Route::get('/admin-search-staff', [StaffController::class, 'viewStaff'])->name('admin.viewStaff');
Route::get('/admin-search-staff/search', [StaffController::class, 'searchStaff'])->name('admin.searchStaff');

Route::patch('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

Route::get('/admin-inventory-data', [ProductController::class, 'viewProduct'])->name('admin.viewInventory');
Route::get('/admin-inventory-data/search', [ProductController::class, 'searchProduct'])->name('admin.searchProduct');

Route::get('/admin-invoice-details', [OrderController::class, 'viewInvoices'])->name('admin.viewInvoices');

// Inventory Manager
Route::get('/inv-add-item', function () {
    return view('inv-add-item');
})->name('inv.add');

Route::get('/inv-view-inventory', [ProductController::class, 'invManagerViewProduct'])->name('inv.view');
Route::get('/inv-view-inventory/search', [ProductController::class, 'invSearchProduct'])->name('inv.searchProduct');
Route::post('/inv-add/store', [ProductController::class, 'store'])->name('inv.store');

Route::get('/inv/edit/{id}', [ProductController::class, 'editProduct'])->name('inv.branchStock');
Route::patch('/inv-view-inventory', [ProductController::class, 'updateBranchStock'])->name('inv.updateBranchStock');
Route::delete('/inv-view-inventory/{productId}', [ProductController::class, 'deleteProduct'])->name('inv.deleteProduct');

// Customer
Route::get('/customer-home', [CustomerController::class, 'displayProduct'])->name('customer.home');
Route::get('/customer-console-listings', [CustomerController::class, 'customerViewConsole'])->name('customer-console');
Route::get('/customer-games-listings', [CustomerController::class, 'customerViewGame'])->name('customer-games');
Route::get('/customer-accessories-listings', [CustomerController::class, 'customerViewAccessories'])->name('customer-accessories');
Route::get('/customer-view-product/{id}', [CustomerController::class, 'customerViewProduct'])->name('customer.view');
Route::get('/customer/search', [CustomerController::class, 'searchProduct'])->name('customer.searchProduct');

Route::get('/customer-cart', function () {
    return view('customer-cart');
})->name('cart');

// Cashier
Route::get('/cashier', [CashierController::class, 'showCashierPage'])->name('cashier.page');
Route::get('/cashier/search', [CashierController::class, 'searchProduct'])->name('cashier.searchProduct');

Route::get('/add-to-basket/{productId}', [CashierController::class, 'addToBasket'])->name('add.to.basket');
Route::get('/remove-from-basket/{productId}', [CashierController::class, 'removeFromBasket'])->name('remove.from.basket');

Route::post('/order/create', [OrderController::class, 'addToOrder'])->name('order.create');

// Invoices
Route::get('/invoice/{orderId}/download', [InvoiceViewController::class, 'download'])->name('invoice.download');
Route::get('/send-invoice/{orderId}', [OrderController::class, 'sendInvoice'])->name('send-invoice');

// Reports
Route::get('/report', [ReportController::class, 'showForm'])->name('report.form');
Route::get('/generate-report', [ReportController::class, 'generateReport'])->name('generate.report');