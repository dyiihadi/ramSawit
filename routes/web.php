<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- IMPORT CONTROLLER LAMA (BISNIS LOGIC) ---
use App\Http\Controllers\AuthController; // Tidak dipakai untuk login, tapi mungkin dipakai method lain
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DailyPriceController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\SalaryController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\EmployeePortalController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\MySalaryController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResignationController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\ReceivableController;
use App\Http\Controllers\CapitalController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// --- 1. HALAMAN DEPAN (GUEST) ---
Route::get('/', function () {
    // Arahkan ke login jika belum login, atau ke welcome page
    return view('welcome');
});

// --- 2. DASHBOARD STANDAR BREEZE ---
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// --- 3. GROUP ROUTE YANG BUTUH LOGIN (AUTH) ---
Route::middleware('auth')->group(function () {

    // A. PROFILE USER (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // B. LOGIC REDIRECT (PENGATUR ARAH SETELAH LOGIN)
    Route::get('/home', function () {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAdministrator()) {
            return redirect()->route('dashboard');
        }
        if ($user->isOwner()) return redirect()->route('owner.dashboard');
        if ($user->isAdministrasi()) return redirect()->route('dashboard');
        if ($user->isPemasok()) return redirect()->route('supplier.dashboard');
        if ($user->isKaryawan()) return redirect()->route('driver.dashboard');

        return redirect()->route('dashboard');
    })->name('home');

    // C. AKSES FILE PRIVATE (Gambar Bukti, dsb)
    Route::get('/private-file/{path}', [FileController::class, 'show'])
        ->where('path', '.*')
        ->name('private.file');

    // D. MENU "GAJI SAYA" (Role 1, 2, 5)
    Route::middleware(['role:1,2,5'])->group(function () {
        Route::get('/my-salary', [MySalaryController::class, 'index'])->name('my.salary');
    });

    // E. STRUK PRINT (UMUM UNTUK MEMBER)
    Route::get('/transaction/{id}/print', [TransactionController::class, 'printStruk'])->name('transaction.print');

    // ====================================================
    // 3. PORTAL PASIF (SUPPLIER & DRIVER)
    // ====================================================
    Route::middleware(['role:4'])->prefix('portal-petani')->group(function () {
        Route::get('/', [SupplierController::class, 'dashboard'])->name('supplier.dashboard');
    });

    Route::middleware(['role:5'])->prefix('portal-karyawan')->group(function () {
        Route::get('/', [EmployeePortalController::class, 'dashboard'])->name('driver.dashboard');
    });

    // ====================================================
    // 4. AREA BERSAMA: ARSIP & PENCARIAN
    // ====================================================
    Route::prefix('archive')->group(function () {
        Route::get('/inbound', [ReportController::class, 'inbound'])->name('report.inbound');
        Route::get('/outbound', [ReportController::class, 'outbound'])->name('report.outbound');
        Route::get('/salary', [ReportController::class, 'salary'])->name('report.salary');
        Route::get('/users', [ReportController::class, 'users'])->name('report.users');
        Route::get('/cashflow', [ReportController::class, 'cashflow'])->name('report.cashflow');
        Route::get('/approvals', [ReportController::class, 'approvalHistory'])->name('report.approvals');
        Route::get('/transaction/{id}/history', [TransactionController::class, 'history'])->name('transaction.history');
    });

    // FITUR PIUTANG
    Route::get('/receivables', [ReceivableController::class, 'index'])->name('receivable.index');
    Route::post('/receivables/{id}', [ReceivableController::class, 'store'])->name('receivable.store');

    // ====================================================
    // 5. AREA ADMINISTRASI (KASIR / OPS) - Role 1
    // ====================================================
    Route::middleware(['role:1'])->prefix('admin-ops')->group(function () {

        Route::post('/price/store', [DailyPriceController::class, 'store'])->middleware('check.margin')->name('price.store');
        Route::get('/transactions', [TransactionController::class, 'index'])->name('sawit-masuk.index');
        Route::get('/buy', [TransactionController::class, 'create'])->name('buy.create');
        Route::post('/buy', [TransactionController::class, 'store'])->name('buy.store');

        // Transaksi Direct Action
        Route::get('/transaction/{id}/edit', [TransactionController::class, 'edit'])->name('transaction.edit');
        Route::put('/transaction/{id}', [TransactionController::class, 'update'])->name('transaction.update');
        Route::delete('/transaction/{id}', [TransactionController::class, 'destroy'])->name('transaction.destroy');

        // Logistik
        Route::get('/delivery', [DeliveryController::class, 'index'])->name('delivery.index');
        Route::get('/delivery/create', [DeliveryController::class, 'create'])->name('delivery.create');
        Route::post('/delivery', [DeliveryController::class, 'store'])->name('delivery.store');
        Route::get('/delivery/{id}/print', [DeliveryController::class, 'printDO'])->name('delivery.print');
        Route::get('/delivery/{delivery}/finalize', [DeliveryController::class, 'edit'])->name('delivery.edit');
        Route::put('/delivery/{delivery}', [DeliveryController::class, 'update'])->name('delivery.update');

        // Keuangan
        Route::get('/expenses/list', [ExpenseController::class, 'index'])->name('expense.index');
        Route::get('/expenses', [ExpenseController::class, 'create'])->name('expense.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expense.store');
        Route::get('/expenses/{id}/edit', [ExpenseController::class, 'edit'])->name('expense.edit');
        Route::put('/expenses/{id}', [ExpenseController::class, 'update'])->name('expense.update');
        Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy'])->name('expense.destroy');

        // Gaji & User
        Route::get('/salary', [SalaryController::class, 'index'])->name('salary.index');
        Route::get('/salary/calc', [SalaryController::class, 'create'])->name('salary.create');
        Route::post('/salary', [SalaryController::class, 'store'])->name('salary.store');

        Route::get('/users/register', [RegistrationController::class, 'create'])->name('users.register');
        Route::post('/users/register', [RegistrationController::class, 'store'])->name('users.store');
        Route::get('/resign/{id}', [ResignationController::class, 'create'])->name('resign.create');
        Route::post('/resign/{id}', [ResignationController::class, 'store'])->name('resign.store');

        // FITUR TAMBAH MODAL
        Route::get('/capital', [CapitalController::class, 'create'])->name('capital.create');
        Route::post('/capital', [CapitalController::class, 'store'])->name('capital.store');

        Route::get('/my-logs', [ReportController::class, 'cashflow'])->name('ops.my_log');
    });

    // ====================================================
    // 6. AREA ADMINISTRATOR (IT / SUPER ADMIN) - Role 2
    // ====================================================
    Route::middleware(['role:2'])->prefix('super-admin')->group(function () {

        // User Management
        Route::post('/users/{id}/restore', [AdminUserController::class, 'restore'])->name('super.users.restore');
        Route::resource('users', AdminUserController::class)->names([
            'index' => 'super.users.index',
            'create' => 'super.users.create',
            'store' => 'super.users.store',
            'edit' => 'super.users.edit',
            'update' => 'super.users.update',
            'destroy' => 'super.users.destroy',
        ]);

        // Fitur Direct Edit untuk Transaksi
        Route::get('/transaction/{id}/direct-edit', [TransactionController::class, 'directEditForm'])->name('transaction.direct_edit');
        Route::put('/transaction/{id}/direct-update', [TransactionController::class, 'directUpdate'])->name('transaction.direct_update');
    });

    // ====================================================
    // 7. AREA OWNER (PEMILIK) - Role 3
    // ====================================================
    Route::middleware(['role:3'])->prefix('owner')->group(function () {
        Route::get('/dashboard', [OwnerController::class, 'dashboard'])->name('owner.dashboard');
        Route::post('/settings', [OwnerController::class, 'updateSettings'])->name('owner.updateSettings');

        // Shortcut ke Laporan
        Route::get('/audit-log', [ReportController::class, 'approvalHistory'])->name('owner.audit_log');
        Route::get('/audit-cashflow', [ReportController::class, 'cashflow'])->name('owner.audit_cashflow');
    });
}); // END AUTH MIDDLEWARE GROUP

// --- ROUTE UNTUK FITUR CHATBOT AI DI LAYOUT BARU ---
Route::post('/ai/ask', function (\Illuminate\Http\Request $request) {
    // Simulasi jawaban AI (Mock Response)
    // Di masa depan bisa dihubungkan ke OpenAI / ChatGPT API
    $q = strtolower($request->input('question'));
    $answer = "Maaf, saat ini saya hanya simulasi. Tapi data sistem Anda aman terkendali! 🚀";

    if (str_contains($q, 'laba')) $answer = "Estimasi laba bersih bulan ini adalah Rp " . number_format(\App\Models\Transaction::sum('total_price') * 0.1);
    if (str_contains($q, 'harga')) $answer = "Harga sawit hari ini diset pada Rp " . number_format(\App\Models\DailyPrice::latest()->value('buying_price') ?? 0);

    return response()->json(['answer' => $answer]);
})->name('ai.ask');

// --- PENTING: LOAD ROUTES BAWAAN BREEZE (LOGIN, REGISTER, DLL) ---
require __DIR__ . '/auth.php';
