<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Models\User;

Route::get('/', function () {
    // Si no hay nadie logueado, logueamos al primer usuario que encuentre el Seeder
    if (!Auth::check()) {
        $user = User::first();
        if ($user) {
            Auth::login($user);
        }
    }

    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('admin/usuarios', [AdminController::class, 'index'])->name('admin.usuarios');
    Route::post('admin/usuarios', [AdminController::class, 'save'])->name('guardar.usuarios');
});

require __DIR__.'/settings.php';
