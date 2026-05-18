<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotepadController;
use App\Livewire\NotepadEditor;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE YANG BISA DIAKSES PUBLIK / SPESIFIK
// ==========================================
// DAFTARKAN RUTE EDITOR LIVEWIRE DI SINI:
Route::get('/notepad/{token}', NotepadEditor::class)->name('notepad.edit');

// ==========================================
// RUTE YANG DIKUNCI (HARUS LOGIN DULU)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // 🌟 PERBAIKAN UTAMA: Arahkan halaman utama langsung ke NotepadController
    // Ini akan memanggil fungsi index() yang sudah kita buat untuk menampilkan notepad sendiri & share
    Route::get('/', [NotepadController::class, 'index'])->name('home');

    // Rute Dashboard bawaan Breeze dilempar ke halaman utama saja
    Route::get('/dashboard', function () {
        return redirect('/');
    })->name('dashboard');

    // Rute Pengelolaan Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rute Pengelolaan Notepad
    Route::get('/notepads/create', [NotepadController::class, 'create'])->name('notepads.create');
    Route::post('/notepads', [NotepadController::class, 'store'])->name('notepads.store');
    
    // Rute untuk bergabung ke kolaborasi menggunakan kode undangan
    Route::post('/notepads/join', [NotepadController::class, 'join'])->name('notepads.join');

    // Rute untuk hapus notepad
    Route::delete('/notepads/{notepad}', [NotepadController::class, 'destroy'])->name('notepads.destroy');
});

// ==========================================
// RUTE AUTENTIKASI BREEZE (LOGIN, REGISTER, DLL)
// ==========================================
require __DIR__.'/auth.php';