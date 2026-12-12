<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\api\UserController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('page.home');
})->name('home');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

Route::get('/profile', [MahasiswaController::class, 'index']);
Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');
Route::get('/admin/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'showloginForm'])->name('login');
Route::post('/admin/login', [App\Http\Controllers\Auth\AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/logout', [App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('admin.logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('admin.home');
    })->name('admin.dashboard');

    Route::get('/projects/pdf', [AdminProjectController::class, 'cetak_pdf'])->name('projects.pdf');

    Route::resource('projects', AdminProjectController::class);

    Route::get('/users', [UserController::class, 'index'])->name('admin.users');
});
