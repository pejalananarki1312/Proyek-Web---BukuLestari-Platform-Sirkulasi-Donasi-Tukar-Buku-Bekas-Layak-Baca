<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BookRequestController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\ProfileController;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\Handover;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman depan publik (tarik buku & dampak asli dari database)
Route::get('/', function () {
    $latestBooks = Book::with('category')
        ->where('stock', '>', 0)
        ->latest()
        ->take(8)
        ->get();

    $availableBooks = Book::where('stock', '>', 0)->sum('stock');
    $distributedBooks = Handover::with('bookRequest')
        ->get()
        ->sum(fn ($handover) => $handover->bookRequest?->quantity ?? 0);
    $costSaved = Handover::sum('cost_saved');
    $paperSavedKg = Handover::sum('paper_saved_grams') / 1000;

    return view('welcome', compact(
        'latestBooks',
        'availableBooks',
        'distributedBooks',
        'costSaved',
        'paperSavedKg'
    ));
})->name('home');

Route::get('/dashboard', function () {
    $availableBooks = Book::where('stock', '>', 0)->sum('stock');
    $myRequests = BookRequest::where('requester_id', Auth::id())->count();
    $distributedBooks = Handover::with('bookRequest')
        ->get()
        ->sum(fn ($handover) => $handover->bookRequest?->quantity ?? 0);
    $paperSavedKg = Handover::sum('paper_saved_grams') / 1000;
    $costSaved = Handover::sum('cost_saved');

    return view('dashboard', compact(
        'availableBooks',
        'myRequests',
        'distributedBooks',
        'paperSavedKg',
        'costSaved'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('books', BookController::class)->except(['show']);

    Route::get('/permintaan', [BookRequestController::class, 'index'])->name('requests.index');
    Route::post('/books/{book}/request', [BookRequestController::class, 'store'])->name('requests.store');
    Route::patch('/permintaan/{bookRequest}/approve', [BookRequestController::class, 'approve'])->name('requests.approve');
    Route::patch('/permintaan/{bookRequest}/reject', [BookRequestController::class, 'reject'])->name('requests.reject');
    Route::post('/permintaan/{bookRequest}/complete', [BookRequestController::class, 'complete'])->name('requests.complete');

    Route::get('/dampak-literasi', [ImpactController::class, 'index'])->name('impact.index');
});

require __DIR__.'/auth.php';