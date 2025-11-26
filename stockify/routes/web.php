<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// Admin Controllers
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;

// Manager Controllers
use App\Http\Controllers\Manager\DashboardController as ManagerDashboardController;
use App\Http\Controllers\Manager\ProductController as ManagerProductController;
use App\Http\Controllers\Manager\StockController as ManagerStockController;
use App\Http\Controllers\Manager\SupplierController as ManagerSupplierController;
use App\Http\Controllers\Manager\ReportController as ManagerReportController;

// Staff Controllers
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\StockController as StaffStockController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke login
Route::get('/', fn() => redirect()->route('login'));

// === AUTH (Login & Logout) ===
Route::get('/login', fn() => view('auth.login'))->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    // Ambil user
    $user = \App\Models\User::where('email', $credentials['email'])->first();

    if (!$user) {
        return back()->withErrors(['email' => 'Email tidak ditemukan.']);
    }

    // Tentukan guard sesuai role
    $guard = match ($user->role) {
        'admin' => 'admin',
        'manager' => 'manager',
        'staff' => 'staff',
        default => 'web',
    };

    // Login pakai guard sesuai role
    if (Auth::guard($guard)->attempt($credentials)) {
        $request->session()->regenerate();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'manager' => redirect()->route('manager.dashboard'),
            'staff' => redirect()->route('staff.dashboard'),
            default => redirect()->route('login'),
        };
    }

    return back()->withErrors(['password' => 'Password salah.']);
})->name('login.post');

Route::post('/logout', function (Request $request) {
    if (Auth::guard('admin')->check()) {
        Auth::guard('admin')->logout();
    }
    if (Auth::guard('manager')->check()) {
        Auth::guard('manager')->logout();
    }
    if (Auth::guard('staff')->check()) {
        Auth::guard('staff')->logout();
    }

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', ProductController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('users', UserController::class);
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/data', [ReportController::class, 'data'])->name('reports.data');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::resource('stock', StockController::class)->except(['show']);
        Route::get('stock/opname', [StockController::class, 'opname'])->name('stock.opname');
        Route::post('stock/opname', [StockController::class, 'storeOpname'])->name('stock.opname.store');
    });

/*
|--------------------------------------------------------------------------
| MANAGER AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {
        Route::get('dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', ManagerProductController::class)->only(['index','show']);
        Route::resource('stock', ManagerStockController::class)->only(['index','create','store']);
        Route::get('stock/opname', [ManagerStockController::class, 'opname'])->name('stock.opname');
        Route::post('stock/opname', [ManagerStockController::class, 'storeOpname'])->name('stock.opname.store');
        Route::resource('suppliers', ManagerSupplierController::class)->only(['index']);
        Route::get('reports', [ManagerReportController::class, 'index'])->name('reports.index');
        Route::get('reports/stock', [ManagerReportController::class, 'stock'])->name('reports.stock');
        Route::get('reports/transactions', [ManagerReportController::class, 'transactions'])->name('reports.transactions');
    });

/*
|--------------------------------------------------------------------------
| STAFF AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {
        // Dashboard utama staff
        Route::get('dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
        Route::post('dashboard/check/{id}', [StaffDashboardController::class, 'markChecked'])->name('dashboard.check');

        // Halaman stok & konfirmasi akhir
        Route::get('stock', [StaffStockController::class, 'index'])->name('stock.index');
        Route::post('stock/confirm/{id}', [StaffStockController::class, 'confirm'])->name('stock.confirm');
    });

    
