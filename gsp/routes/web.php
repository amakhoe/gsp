<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'index_login'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::get('/register', [AuthController::class, 'index_register'])->name('register');

Route::group(['middleware' => ['admin']], function () {

    Route::get('/dashboard', [\App\Http\Controllers\Dashboard::class, 'index_dashboard'])->name('dashboard');
    Route::get('/parties', [\App\Http\Controllers\Partiestroller::class, 'index_parties'])->name('parties');
    Route::get('/parties/create', [\App\Http\Controllers\Partiestroller::class, 'create_party'])->name('create
_party');
    Route::post('/parties', [\App\Http\Controllers\Partiestroller::class, 'store_party'])->name('store_party');
    Route::get('/parties/{id}', [\App\Http\Controllers\Partiestroller::class, 'show_party'])->name('show_party');
    Route::get('/parties/edit/{id}', [\App\Http\Controllers\Partiestroller::class, 'edit_party'])->name('edit_party');
    Route::post('/parties/{id}', [\App\Http\Controllers\Partiestroller::class, 'update_party'])->name('update_party');
    Route::delete('/parties/{id}', [\App\Http\Controllers\Partiestroller::class, 'delete_party'])->name('delete_party');
    Route::get('/parties/search', [\App\Http\Controllers\Partiestroller::class, 'search_parties'])->name('search_parties');
    Route::get('/parties/export', [\App\Http\Controllers\Partiestroller::class, 'export_parties'])->name('export_parties');
    Route::get('/partie-holders', [\App\Http\Controllers\PartieHolderController::class, 'index'])->name('partie_holders.index');
    Route::post('/partie-holders', [\App\Http\Controllers\PartieHolderController::class, 'store'])->name('partie_holders.store');
    Route::get('/partie-holders/{id}', [\App\Http\Controllers\PartieHolderController::class, 'show'])->name('partie_holders.show');
    Route::get('/partie-holders/{id}/edit', [\App\Http\Controllers\PartieHolderController::class, 'edit'])->name('partie_holders.edit');
    Route::put('/partie-holders/{id}', [\App\Http\Controllers\PartieHolderController::class, 'update'])->name('partie_holders.update');
    Route::delete('/partie-holders/{id}', [\App\Http\Controllers\PartieHolderController::class, 'destroy'])->name('partie_holders.destroy');

    Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'index_admin'])->name('admin');
    Route::get('/admin/users', [\App\Http\Controllers\AdminController::class, 'index_users'])->name('admin_users');
    Route::get('/admin/users/{id}/edit', [\App\Http\Controllers\AdminController::class, 'edit_user'])->name('edit_user');
    Route::put('/admin/users/{id}', [\App\Http\Controllers\AdminController::class, 'update_user'])->name('update_user');
    Route::delete('/admin/users/{id}', [\App\Http\Controllers\AdminController::class, 'delete_user'])->name('delete_user');
});
