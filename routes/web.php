<?php

use App\Http\Controllers\ProfileController;
use App\Http\Middleware\AuthAdmin;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::post('/task/status/{id}', [UserController::class, 'updateStatus'])->name('task.status');
});

Route::middleware(['auth', AuthAdmin::class])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/tasks', [AdminController::class, 'tasks'])->name('admin.tasks');
    Route::get('/admin/tasks/add', [AdminController::class, 'task_add'])->name('admin.task.add');
    Route::post('/admin/task/store', [AdminController::class, 'task_store'])->name('admin.task.store');
    Route::get('/admin/task/{id}/edit', [AdminController::class, 'task_edit'])->name('admin.task.edit');
    Route::put('/admin/task/{id}', [AdminController::class, 'task_update'])->name('admin.task.update');
    Route::delete('/admin/task/delete/{id}', [AdminController::class, 'task_delete'])->name('admin.task.delete');
});

require __DIR__.'/auth.php';
