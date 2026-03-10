<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/PaginaUno/index.vue', function () {
    return Inertia::render('PaginaUno/index');
})->middleware(['auth', 'verified'])->name('pagina-uno.index');


Route::get('/Cursos/index.vue', function () {
    return Inertia::render('Cursos/index');
})->middleware(['auth', 'verified'])->name('cursos.index');



Route::get('/Cursos/create.vue', function () {
    return Inertia::render('Cursos/create');
})->middleware(['auth', 'verified'])->name('cursos.create');



require __DIR__.'/auth.php';
