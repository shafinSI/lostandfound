<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LostItemController;
use App\Http\Controllers\FoundItemController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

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

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('found-items', [HomeController::class, 'getFoundItems'])->name('found.get');
Route::get('lost-items', [HomeController::class, 'getLostItems'])->name('lost.get');

Route::get('login', [LoginController::class, 'loginForm'])->name('login.form');
Route::get('register', [RegisterController::class, 'registerForm'])->name('register.form');

Route::post('login', [LoginController::class, 'login'])->name('login');
Route::post('register', [RegisterController::class, 'register'])->name('register');

Route::get('logout', function() {
    auth()->logout();
    return redirect()->route('home');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    Route::prefix('user')->group(function () {
        // Lost Items
        Route::get('/report-lost', [LostItemController::class, 'create'])->name('lost.create');
        Route::get('/report-lost/{id}', [LostItemController::class, 'show'])->name('lost.show');
        Route::post('/report-lost', [LostItemController::class, 'store'])->name('lost.store');
        Route::get('/edit-lost/{id}', [LostItemController::class, 'edit'])->name('lost.edit');
        Route::post('/update-lost/{id}', [LostItemController::class, 'update'])->name('lost.update');
        Route::get('/delete-lost/{id}', [LostItemController::class, 'destroy'])->name('lost.delete');



        // Found Items
        Route::get('/report-found', [FoundItemController::class, 'create'])->name('found.create');
        Route::get('/report-found/{id}', [FoundItemController::class, 'show'])->name('found.show');
        Route::post('/report-found', [FoundItemController::class, 'store'])->name('found.store');
        Route::get('/edit-found/{id}', [FoundItemController::class, 'edit'])->name('found.edit');
        Route::post('/update-found/{id}', [FoundItemController::class, 'update'])->name('found.update');
        Route::get('/delete-found/{id}', [FoundItemController::class, 'destroy'])->name('found.delete');

        Route::get('/match-confirm/{id}', [UserController::class, 'confirmMatch'])->name('match.confirm');
        Route::get('/match-ignore/{id}', [UserController::class, 'ignoreMatch'])->name('match.ignore');

        Route::get('matched-reports', [UserController::class, 'getMatchedItems'])->name('matches');

        Route::get('reported-reports', [UserController::class, 'getReportedItems'])->name('reports');
    });

});

