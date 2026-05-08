<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowTransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/search', [BookController::class, 'search'])->name('books.search');
});

Route::middleware(['auth', 'role:admin,librarian'])->group(function () {
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::resource('members', MemberController::class)->except(['show']);

    Route::get('/transactions', [BorrowTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [BorrowTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [BorrowTransactionController::class, 'store'])->name('transactions.store');
    Route::patch('/transactions/{transaction}/return', [BorrowTransactionController::class, 'markReturned'])->name('transactions.return');
});

Route::middleware(['auth', 'role:member'])->group(function () {
    Route::get('/my-borrowing', [BorrowTransactionController::class, 'history'])->name('transactions.history');
});
