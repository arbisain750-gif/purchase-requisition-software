<?php
use App\Http\Controllers\{AdminController,ApprovalController,AuthController,BudgetController,DashboardController,NotificationController,PurchaseOrderController,ReportController,RequisitionController,VendorController};
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login']);
    Route::get('/register', [AuthController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthController::class,'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class,'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class,'index'])->name('dashboard');
    Route::get('/notifications', [NotificationController::class,'index'])->name('notifications.index');

    Route::get('/requisitions', [RequisitionController::class,'index'])->name('requisitions.index');
    Route::get('/requisitions/create', [RequisitionController::class,'create'])->name('requisitions.create');
    Route::post('/requisitions', [RequisitionController::class,'store'])->name('requisitions.store');
    Route::get('/requisitions/{requisition}', [RequisitionController::class,'show'])->name('requisitions.show');
    Route::get('/requisitions/{requisition}/edit', [RequisitionController::class,'edit'])->name('requisitions.edit');
    Route::put('/requisitions/{requisition}', [RequisitionController::class,'update'])->name('requisitions.update');
    Route::post('/requisitions/{requisition}/submit', [RequisitionController::class,'submit'])->name('requisitions.submit');
    Route::post('/requisitions/{requisition}/cancel', [RequisitionController::class,'cancel'])->name('requisitions.cancel');

    Route::middleware('role:department_head,finance_officer,procurement_officer')->group(function () {
        Route::get('/approvals', [ApprovalController::class,'index'])->name('approvals.index');
        Route::post('/approvals/{requisition}', [ApprovalController::class,'act'])->name('approvals.act');
    });
    Route::middleware('role:finance_officer,administrator')->group(function () {
        Route::get('/budgets', [BudgetController::class,'index'])->name('budgets.index');
        Route::post('/budgets', [BudgetController::class,'store'])->name('budgets.store');
        Route::put('/budgets/{budget}', [BudgetController::class,'update'])->name('budgets.update');
    });
    Route::middleware('role:procurement_officer,administrator')->group(function () {
        Route::get('/vendors', [VendorController::class,'index'])->name('vendors.index');
        Route::post('/vendors', [VendorController::class,'store'])->name('vendors.store');
        Route::post('/vendors/{vendor}/toggle', [VendorController::class,'toggle'])->name('vendors.toggle');
        Route::get('/purchase-orders', [PurchaseOrderController::class,'index'])->name('purchase-orders.index');
        Route::get('/requisitions/{requisition}/purchase-order/create', [PurchaseOrderController::class,'create'])->name('purchase-orders.create');
        Route::post('/requisitions/{requisition}/purchase-order', [PurchaseOrderController::class,'store'])->name('purchase-orders.store');
        Route::get('/purchase-orders/{purchaseOrder}', [PurchaseOrderController::class,'show'])->name('purchase-orders.show');
        Route::post('/purchase-orders/{purchaseOrder}/complete', [PurchaseOrderController::class,'complete'])->name('purchase-orders.complete');
    });
    Route::middleware('role:department_head,finance_officer,procurement_officer,administrator')->group(function () {
        Route::get('/reports', [ReportController::class,'index'])->name('reports.index');
    });
    Route::middleware('role:administrator')->prefix('admin')->group(function () {
        Route::get('/users', [AdminController::class,'users'])->name('admin.users');
        Route::post('/users', [AdminController::class,'storeUser'])->name('admin.users.store');
        Route::post('/users/{user}/toggle', [AdminController::class,'toggleUser'])->name('admin.users.toggle');
        Route::get('/departments', [AdminController::class,'departments'])->name('admin.departments');
        Route::post('/departments', [AdminController::class,'storeDepartment'])->name('admin.departments.store');
        Route::get('/audit', [AdminController::class,'audit'])->name('admin.audit');
    });
});
