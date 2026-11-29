<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', function () {
    return view('auth.login');
});
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:client'])->prefix('client')->group(function () {
    Route::get('/home', [ClientController::class, 'home']);
    Route::get('/accounts', [ClientController::class, 'accounts']);
    Route::get('/transfer', [ClientController::class, 'transfer'])->name('client.transfer');
    Route::post('/transfer', [ClientController::class, 'storeTransfer'])
        ->name('client.transfer.store');
    Route::get('/transfer/details', [ClientController::class, 'transferDetails']);
    Route::get('/statements', [ClientController::class, 'statements'])
        ->name('client.statements');
    Route::get('/feedback', [ClientController::class, 'feedback'])->name('client.feedback');
    Route::post('/feedback', [ClientController::class, 'storeFeedback'])
        ->name('client.feedback.store');
    Route::get('/notice', [ClientController::class, 'notice'])->name('client.notice');
    Route::post('/notice/{notice}/read', [ClientController::class, 'markNoticeRead'])
        ->whereNumber('notice')
        ->name('client.notices.read');
});
// Controller for Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/home', [AdminController::class, 'home'])->name('admin.home');
    Route::get('/accounts', [AdminController::class, 'accounts'])
        ->name('admin.accounts.index');
    Route::post('/accounts/store', [AdminController::class, 'storeCashier'])
        ->name('admin.accounts.store');
    Route::get('/cashiers/{cashier}/edit', [AdminController::class, 'editCashier'])
        ->whereNumber('cashier')
        ->name('admin.cashiers.edit');
    Route::put('/cashiers/{cashier}', [AdminController::class, 'updateCashier'])
        ->whereNumber('cashier')
        ->name('admin.cashiers.update');
    Route::delete('/cashiers/{cashier}', [AdminController::class, 'destroyCashier'])
        ->whereNumber('cashier')
        ->name('admin.cashiers.destroy');
    Route::get('/feedback', [AdminController::class, 'feedback'])
        ->name('admin.feedback.index');
    Route::delete('/feedback/{feedback}', [AdminController::class, 'destroyFeedback'])
        ->whereNumber('feedback')
        ->name('admin.feedback.destroy');
    Route::get('/accounts/create', [AdminController::class, 'createAccount'])
        ->name('admin.client-accounts.create');
    Route::post('/accounts', [AdminController::class, 'storeClientAccount'])
        ->name('admin.client-accounts.store');
    Route::get('/accounts/{bankAccount}/edit', [AdminController::class, 'editAccount'])
        ->whereNumber('bankAccount')
        ->name('admin.client-accounts.edit');
    Route::put('/accounts/{bankAccount}', [AdminController::class, 'updateClientAccount'])
        ->whereNumber('bankAccount')
        ->name('admin.client-accounts.update');
    Route::delete('/accounts/{bankAccount}', [AdminController::class, 'destroyClientAccount'])
        ->whereNumber('bankAccount')
        ->name('admin.client-accounts.destroy');
    Route::get('/accounts/{bankAccount}', [AdminController::class, 'showAccount'])
        ->whereNumber('bankAccount')
        ->name('admin.client-accounts.show');
    Route::get('/clients/{client}/notice/create', [AdminController::class, 'createNotice'])
        ->whereNumber('client')
        ->name('admin.notices.create');
    Route::post('/clients/{client}/notice', [AdminController::class, 'storeNotice'])
        ->whereNumber('client')
        ->name('admin.notices.store');
});

// Controller for Cashier
Route::middleware(['auth', 'role:cashier'])->prefix('cashier')->group(function () {
    Route::get('/home', [CashierController::class, 'home'])->name('cashier.home');
    Route::get('/account-info', [CashierController::class, 'accountInfo'])
        ->name('cashier.account-info');
});
