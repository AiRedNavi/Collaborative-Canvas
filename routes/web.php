<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotepadController;
use App\Livewire\NotepadEditor;
use App\Models\Notepad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==========================================
// RUTE YANG DIKUNCI (HARUS LOGIN DULU)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Pindahkan halaman utama ke sini agar langsung melempar user ke halaman login jika belum autentikasi
   Route::get('/', function () {
        // 1. Ambil data dari database dan simpan ke variabel $notepads
        $notepads = \App\Models\Notepad::where('user_id', auth()->id())->latest()->get();
        
        // 2. Lempar variabel tersebut ke view index
        return view('index', compact('notepads'));
    });

    // Rute Dashboard bawaan Breeze (Bisa dipertahankan atau dihapus jika halaman utamanya sudah menjadi index)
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

    // DAFTARKAN RUTE EDITOR LIVEWIRE DI SINI:
    Route::get('/notepad/{token}', NotepadEditor::class)->name('notepad.edit');

    // Rute profil & notepad create lainnya...
    Route::get('/notepads/create', [NotepadController::class, 'create'])->name('notepads.create');
    Route::post('/notepads', [NotepadController::class, 'store'])->name('notepads.store');
});

// ==========================================
// RUTE AUTENTIKASI BREEZE (LOGIN, REGISTER, DLL)
// ==========================================
require __DIR__.'/auth.php';