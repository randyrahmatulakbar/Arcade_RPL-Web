<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\GameController as AdminGameController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

Route::get('/', [GameController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [GameController::class, 'katalog'])->name('katalog');
Route::get('/game/{game}', [GameController::class, 'show'])->name('game.show');


Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // /admin langsung ke Kelola Gim
    Route::redirect('/', '/admin/gim')->name('dashboard');

    Route::resource('gim', AdminGameController::class)
        ->parameters(['gim' => 'game'])
        ->except('show')
        ->names('games');

    Route::resource('kategori', AdminCategoryController::class)
        ->parameters(['kategori' => 'category'])
        ->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->names('categories');

    Route::get('laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::get('laporan/{report}', [AdminReportController::class, 'show'])->name('reports.show');
    Route::patch('laporan/{report}/status', [AdminReportController::class, 'updateStatus'])->name('reports.status');
});

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

Route::get('/laporan', [ReportController::class, 'create'])->name('laporan'); 
Route::post('/laporan', [ReportController::class, 'store'])->name('laporan.store');