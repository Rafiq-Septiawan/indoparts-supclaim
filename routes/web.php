<?php

use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\PlacementController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ForcePasswordController;
use App\Http\Controllers\ErrorReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/tentang', fn () => view('about'))->name('about');

Route::middleware(['auth', 'password.changed'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))
        ->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    Route::controller(ErrorReportController::class)
        ->prefix('error-reports')
        ->name('error-reports.')
        ->group(function () {
            Route::get('/', 'index')
                ->name('index');
            Route::get('/export', 'export')
                ->name('export');
            Route::get('/create', 'create')
                ->name('create');
            Route::get('/{report}/edit', 'edit')
                ->name('edit');
            Route::put('/{report}', 'update')
                ->name('update');
            Route::post('/', 'store')
                ->name('store');
        });

    Route::controller(WorkLogController::class)
        ->prefix('work-logs')
        ->name('work-logs.')
        ->group(function () {
            Route::get('/', 'index')
                ->name('index');
            Route::get('/picking/create', 'createPicking')
                ->name('picking.create');
            Route::post('/picking', 'storePicking')
                ->name('picking.store');
            Route::get('/set/create', 'createSet')
                ->name('set.create');
            Route::post('/set', 'storeSet')
                ->name('set.store');
            Route::patch('/{workLog}/hold', 'hold')
                ->name('hold');
            Route::patch('/{workLog}/resume', 'resume')
                ->name('resume');
            Route::patch('/{workLog}/confirm', 'confirm')
                ->name('confirm');
        });
});

Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [ForcePasswordController::class, 'edit'])
        ->name('password.force.edit');
    Route::put('/ganti-password', [ForcePasswordController::class, 'update'])
        ->name('password.force.update');
});

Route::middleware(['auth', 'password.changed', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::controller(UserController::class)
            ->prefix('users')
            ->name('users.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{user}/edit', 'edit')->name('edit');
                Route::put('/{user}', 'update')->name('update');
                Route::patch('/{user}/toggle', 'toggle')->name('toggle');
                Route::patch('/{user}/reset-password', 'resetPassword')
                    ->name('reset-password');
                Route::get('/{user}/reset-password', 'resetPasswordForm')
                    ->name('reset-password.edit');
            });

        Route::get('/users/{user}/placements', [PlacementController::class, 'index'])
            ->name('users.placements.index');
        Route::post('/users/{user}/placements', [PlacementController::class, 'store'])
            ->name('users.placements.store');
        Route::controller(DivisionController::class)
            ->prefix('divisions')
            ->name('divisions.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{division}/edit', 'edit')->name('edit');
                Route::put('/{division}', 'update')->name('update');
                Route::patch('/{division}/toggle', 'toggle')->name('toggle');
            });

        Route::controller(GroupController::class)
            ->prefix('groups')
            ->name('groups.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{group}/edit', 'edit')->name('edit');
                Route::put('/{group}', 'update')->name('update');
                Route::patch('/{group}/toggle', 'toggle')->name('toggle');
            });

        Route::controller(SupplierController::class)
            ->prefix('suppliers')
            ->name('suppliers.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{supplier}/edit', 'edit')->name('edit');
                Route::put('/{supplier}', 'update')->name('update');
                Route::patch('/{supplier}/toggle', 'toggle')->name('toggle');
            });
    });

require __DIR__.'/auth.php';