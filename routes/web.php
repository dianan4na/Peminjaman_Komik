<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ComicController;

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->is_admin ? redirect('/admin') : redirect('/home');
    }

    return redirect('/login');
});


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', function () {
    return view('home');
})->middleware('auth');

Route::get('/admin', function () {
    $comics = \App\Models\Comic::orderBy('created_at', 'desc')->get();
    return view('admin.dashboard', compact('comics'));
})->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->name('admin');

// Public comic routes (user)
Route::get('/comics', [ComicController::class, 'index'])->name('comics.index');
Route::get('/comics/{slug}', [ComicController::class, 'show'])->name('comics.show');

// Borrow routes for single comic
use App\Http\Controllers\LoanController;
Route::get('/comics/{comic}/borrow', [LoanController::class, 'create'])->name('comics.borrow.create')->middleware('auth');
Route::post('/comics/{comic}/borrow', [LoanController::class, 'store'])->name('comics.borrow.store')->middleware('auth');

// User loans: show loans for the authenticated user
Route::get('/my-loans', [LoanController::class, 'index'])->name('loans.index')->middleware('auth');

// Admin loans: show all loans (admin only)
Route::get('/admin/loans', [LoanController::class, 'adminIndex'])->name('admin.loans.index')->middleware(['auth', \App\Http\Middleware\IsAdmin::class]);

// Admin comic routes (CRUD) - guarded by auth + IsAdmin middleware
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('/comics', [ComicController::class, 'adminIndex'])->name('comics.admin.index');
    Route::get('/comics/create', [ComicController::class, 'create'])->name('comics.admin.create');
    Route::post('/comics', [ComicController::class, 'store'])->name('comics.admin.store');
    Route::get('/comics/{comic}/edit', [ComicController::class, 'edit'])->name('comics.admin.edit');
    Route::put('/comics/{comic}', [ComicController::class, 'update'])->name('comics.admin.update');
    Route::delete('/comics/{comic}', [ComicController::class, 'destroy'])->name('comics.admin.destroy');
});
