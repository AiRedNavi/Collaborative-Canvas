<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notepad;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NotepadController extends Controller
{
    // Halaman untuk membuat dokumen baru (jika diperlukan)
    public function create()
    {
        return view('notepad.create');
    }

    // Fungsi menyimpan data notepad baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        // Menyimpan data notepad baru
        $notepad = Notepad::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => '',
            'share_token' => Str::random(32), // Generate token 32 karakter unik
        ]);

        // Dialihkan langsung ke rute Livewire (notepad.edit) tanpa huruf 's'
        return redirect()->route('notepad.edit', ['token' => $notepad->share_token]);
    }
}