
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\ForcePasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DivisionController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'password.changed'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

Route::middleware('auth')->group(function () {

    Route::get('/ganti-password', [ForcePasswordController::class, 'edit'])
        ->name('password.force.edit');

    Route::put('/ganti-password', [ForcePasswordController::class, 'update'])
        ->name('password.force.update');

});

Route::middleware(['auth', 'password.changed', 'admin'])->group(function () {

    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users.index');

    Route::get('/admin/users/create', [UserController::class, 'create'])
        ->name('admin.users.create'); 

    Route::post('/admin/users', [UserController::class, 'store'])
        ->name('admin.users.store'); 

    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])
        ->name('admin.users.edit');

    Route::put('/admin/users/{user}', [UserController::class, 'update'])
        ->name('admin.users.update');

    Route::patch('/admin/users/{user}/toggle', [UserController::class, 'toggle'])
        ->name('admin.users.toggle');

    Route::patch('/admin/users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->name('admin.users.reset-password');

    Route::get('/admin/divisions', [DivisionController::class, 'index'])
        ->name('admin.divisions.index');     

    Route::get('/admin/divisions/create', [DivisionController::class, 'create'])
        ->name('admin.divisions.create');     

    Route::post('/admin/divisions', [DivisionController::class, 'store'])
        ->name('admin.divisions.store');      

    Route::get('/admin/divisions/{division}/edit', [DivisionController::class, 'edit'])
        ->name('admin.divisions.edit');            

    Route::put('/admin/divisions/{division}', [DivisionController::class, 'update'])
        ->name('admin.divisions.update');          

    Route::patch('/admin/divisions/{division}/toggle', [DivisionController::class, 'toggle'])
        ->name('admin.divisions.toggle');         

});

require __DIR__.'/auth.php';
