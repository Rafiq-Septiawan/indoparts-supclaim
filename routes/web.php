<?php

use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\PlacementController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ControlWorkController;
use App\Http\Controllers\ErrorReportController;
use App\Http\Controllers\WorkLogController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');
Route::get('/tentang', fn () => view('about'))->name('about');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user instanceof User && ! $user->hasDashboard()) {
            return redirect()->route($user->homeRouteName());
        }

        return view('dashboard');
    })->name('dashboard');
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
            Route::get('/photos/{photo}', 'showPhoto')
                ->name('photos.show');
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
            Route::get('/mine', 'mine')
                ->name('mine');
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
            Route::post('/{workLog}/join', 'join')
                ->name('join');
            Route::delete('/{workLog}/leave', 'leave')
                ->name('leave');
        });

    Route::controller(ControlWorkController::class)
        ->prefix('kontrol-user')
        ->name('control.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/start-all', 'startAll')->name('start-all');
            Route::post('/hold-all', 'holdAll')->name('hold-all');
            Route::post('/resume-all', 'resumeAll')->name('resume-all');
            Route::post('/confirm-all', 'confirmAll')->name('confirm-all');
            Route::delete('/delete-all', 'deleteAll')->name('delete-all');
            Route::post('/users/{targetUser}/start', 'startUser')->name('users.start');
            Route::patch('/work-logs/{workLog}/hold', 'holdWorkLog')->name('work-logs.hold');
            Route::patch('/work-logs/{workLog}/resume', 'resumeWorkLog')->name('work-logs.resume');
            Route::patch('/work-logs/{workLog}/confirm', 'confirmWorkLog')->name('work-logs.confirm');
            Route::delete('/work-logs/{workLog}', 'deleteWorkLog')->name('work-logs.delete');
        });
});

Route::middleware(['auth', 'admin'])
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