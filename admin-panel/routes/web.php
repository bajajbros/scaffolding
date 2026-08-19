<?php

use App\Http\Controllers\AppContentController;
use App\Http\Controllers\ChallanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\GstReportController;
use App\Http\Controllers\LedgerController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleInvoiceController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TransporterController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// App CMS & Content Management
Route::get('/app-cms/legal', [AppContentController::class, 'legalIndex'])->name('app_cms.legal');
Route::post('/app-cms/legal', [AppContentController::class, 'updateLegal'])->name('app_cms.legal.update');

Route::get('/app-cms/banners', [AppContentController::class, 'bannersIndex'])->name('app_cms.banners');
Route::post('/app-cms/banners', [AppContentController::class, 'storeBanner'])->name('app_cms.banners.store');
Route::post('/app-cms/banners/{banner}/toggle', [AppContentController::class, 'toggleBanner'])->name('app_cms.banners.toggle');
Route::delete('/app-cms/banners/{banner}', [AppContentController::class, 'destroyBanner'])->name('app_cms.banners.destroy');

Route::get('/app-cms/content', [AppContentController::class, 'contentIndex'])->name('app_cms.content');
Route::post('/app-cms/content', [AppContentController::class, 'updateContent'])->name('app_cms.content.update');

// API Endpoints for Mobile App & Web Frontends
Route::get('/api/app-content', [AppContentController::class, 'getApiContent'])->name('api.app_content');
Route::get('/api/app-banners', [AppContentController::class, 'getApiBanners'])->name('api.app_banners');


// Users / Vendors Directory & 360 Profile
Route::get('/users', [VendorController::class, 'index'])->name('users.index');
Route::post('/users', [VendorController::class, 'store'])->name('users.store');
Route::get('/users/{vendor}', [VendorController::class, 'show'])->name('users.show');
Route::put('/users/{vendor}', [VendorController::class, 'update'])->name('users.update');
Route::post('/users/{vendor}/toggle-block', [VendorController::class, 'toggleBlock'])->name('users.toggle_block');
Route::post('/users/{vendor}/verify-kyc', [VendorController::class, 'verifyKyc'])->name('users.verify_kyc');

// Transporters & Fleet
Route::get('/transporters', [TransporterController::class, 'index'])->name('transporters.index');
Route::post('/transporters', [TransporterController::class, 'storeTransporter'])->name('transporters.store');
Route::post('/transporters/vehicle', [TransporterController::class, 'storeVehicle'])->name('transporters.vehicle.store');
Route::post('/transporters/driver', [TransporterController::class, 'storeDriver'])->name('transporters.driver.store');

// Purchases & Procurement POs
Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');

// Stock / Inventory Master
Route::get('/inventory', [StockController::class, 'index'])->name('inventory.index');
Route::post('/inventory', [StockController::class, 'store'])->name('inventory.store');
Route::put('/inventory/{stockItem}', [StockController::class, 'update'])->name('inventory.update');
Route::delete('/inventory/{stockItem}', [StockController::class, 'destroy'])->name('inventory.destroy');

// Rental Sites & Gate Passes
Route::get('/rentals', [RentalController::class, 'index'])->name('rentals.index');
Route::post('/rentals/site', [RentalController::class, 'storeSite'])->name('rentals.site.store');
Route::post('/rentals/gatepass', [RentalController::class, 'storeGatePass'])->name('rentals.gatepass.store');

// Delivery & Return Challans
Route::get('/challans', [ChallanController::class, 'index'])->name('challans.index');
Route::post('/challans', [ChallanController::class, 'store'])->name('challans.store');

// Sale Invoices & PI
Route::get('/sales', [SaleInvoiceController::class, 'index'])->name('sales.index');
Route::post('/sales', [SaleInvoiceController::class, 'store'])->name('sales.store');
Route::post('/sales/{saleInvoice}/other-charge', [SaleInvoiceController::class, 'addOtherCharge'])->name('sales.other_charge');
Route::post('/sales/{saleInvoice}/convert', [SaleInvoiceController::class, 'convertToTax'])->name('sales.convert');
Route::post('/sales/{saleInvoice}/cancel', [SaleInvoiceController::class, 'cancel'])->name('sales.cancel');
Route::get('/sales/{saleInvoice}/pdf', [SaleInvoiceController::class, 'showPdf'])->name('sales.pdf');
Route::delete('/sales/{saleInvoice}', [SaleInvoiceController::class, 'destroy'])->name('sales.destroy');

// Ledger & Payments
Route::get('/ledger', [LedgerController::class, 'index'])->name('ledger.index');
Route::post('/ledger/payment', [LedgerController::class, 'storePayment'])->name('ledger.payment.store');

// Staff, Attendance & Payroll
Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
Route::post('/staff', [StaffController::class, 'storeStaff'])->name('staff.store');
Route::post('/staff/attendance', [StaffController::class, 'storeAttendance'])->name('staff.attendance.store');
Route::post('/staff/salary', [StaffController::class, 'storeSalaryPayment'])->name('staff.salary.store');
Route::post('/staff/daily-entry', [StaffController::class, 'storeDailyEntry'])->name('staff.daily_entry');

// Expenses & Bank Accounts
Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
Route::post('/expenses', [ExpenseController::class, 'storeExpense'])->name('expenses.store');
Route::post('/expenses/bank', [ExpenseController::class, 'storeBankAccount'])->name('expenses.bank.store');

// GST Reports & Taxation
Route::get('/gst-reports', [GstReportController::class, 'index'])->name('gst.index');

// Reminders & Alerts
Route::get('/reminders', [ReminderController::class, 'index'])->name('reminders.index');
Route::post('/reminders', [ReminderController::class, 'store'])->name('reminders.store');

// Reports & Audit Logs
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

// System Settings
Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
