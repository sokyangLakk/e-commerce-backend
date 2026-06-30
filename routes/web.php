<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;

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

Route::get('/', function () {
    return view('welcome');
});

// Admin login routes
Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function (Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');
    
    if (auth()->attempt($credentials)) {
        $user = auth()->user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }
        auth()->logout();
        return back()->withErrors(['email' => 'Access denied. Admin only.']);
    }
    
    return back()->withErrors(['email' => 'Invalid credentials']);
})->name('admin.login.submit');

Route::post('/admin/logout', function () {
    auth()->logout();
    return redirect()->route('admin.login');
})->name('admin.logout');

// Admin routes (temporarily without auth middleware for easier access)
Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Category CRUD
    Route::resource('categories', CategoryController::class);

    // Product CRUD
    Route::resource('products', ProductController::class);

    // Order management
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::resource('users', UserController::class)->only(['index', 'update', 'destroy']);
});
