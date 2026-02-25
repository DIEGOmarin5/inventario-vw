<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\CategoriaController;  
use App\Http\Controllers\ActivoController;
use App\Http\Controllers\ResponsivaController; 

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

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
}); 
 
Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
}); 

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::resource('categorias', CategoriaController::class)->except(['show']);
}); 

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    Route::resource('activos', ActivoController::class);
});

Route::middleware(['auth', 'verified', 'admin'])->group(function () {
    // Desde un activo → crear responsiva
    Route::get('/activos/{activo}/responsivas/create', [ResponsivaController::class, 'createFromActivo'])
        ->name('activos.responsivas.create');

    Route::post('/activos/{activo}/responsivas', [ResponsivaController::class, 'storeFromActivo'])
        ->name('activos.responsivas.store');

    // Ver y descargar
    Route::get('/responsivas/{responsiva}', [ResponsivaController::class, 'show'])
        ->name('responsivas.show');

    Route::get('/responsivas/{responsiva}/download', [ResponsivaController::class, 'download'])
        ->name('responsivas.download');
});

require __DIR__.'/auth.php';
