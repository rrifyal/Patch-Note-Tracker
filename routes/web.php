<?php

use App\Http\Controllers\GameChangeController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\PatchNoteController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama = daftar game (publik)
Route::get('/', [GameController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    // CRUD game (tanpa index & show karena sudah publik)
    Route::resource('games', GameController::class)->except(['index', 'show']);

    // CRUD patch note di bawah game: /games/{game}/patch-notes
    Route::resource('games.patch-notes', PatchNoteController::class)
        ->except(['index', 'show'])
        ->parameters(['patch-notes' => 'patchNote']);

    // CRUD perubahan di bawah patch note: /patch-notes/{patchNote}/changes
    Route::resource('patch-notes.changes', GameChangeController::class)
        ->except(['index', 'show'])
        ->parameters(['patch-notes' => 'patchNote', 'changes' => 'change']);

    // Dashboard Breeze diarahkan ke daftar game
    Route::get('/dashboard', fn () => redirect()->route('games.index'))->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Publik (read-only, tanpa login)
Route::get('/games', [GameController::class, 'index'])->name('games.index');
Route::get('/games/{game}', [GameController::class, 'show'])->name('games.show');
Route::get('/patch-notes/{patchNote}', [PatchNoteController::class, 'show'])->name('patch-notes.show');

require __DIR__.'/auth.php';
