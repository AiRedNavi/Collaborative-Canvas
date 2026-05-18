<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notepad;
use Illuminate\Support\Facades\Auth; // 🌟 SUDAH DIAMANKAN: Import Auth Facade agar Auth::id() bekerja
use Illuminate\Support\Str;

class NotepadController extends Controller
{
    // Halaman utama: Menampilkan dokumen sendiri DAN dokumen hasil kolaborasi
    public function index()
    {
        $user = auth()->user();

        // Ambil notepad buatan sendiri ATAU notepad yang di-share lewat kode undangan
        $notepads = Notepad::where('user_id', $user->id)
            ->orWhereHas('users', function ($query) use ($user) {
                // 🌟 PERBAIKAN DI SINI: Gunakan 'users.id' (karena ini mencari di tabel users)
                $query->where('users.id', $user->id);
            })
            ->latest() // Tambahan: Agar diurutkan dari yang terbaru
            ->get();

        return view('dashboard', compact('notepads')); // Sesuaikan dengan nama view-mu
    }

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

        // Menyimpan data notepad baru (invitation_code otomatis dibuat oleh boot method di Model)
        $notepad = Notepad::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'content' => '',
            'share_token' => Str::random(32),
        ]);

        // Dialihkan langsung ke rute Livewire (notepad.edit)
        return redirect()->route('notepad.edit', ['token' => $notepad->share_token]);
    }

    // Gabung kolaborasi menggunakan kode undangan 6 digit
    public function join(Request $request)
    {
        // 🌟 PERBAIKAN TYPO: Menggunakan tanda titik dua (:) untuk mendefinisikan panjang karakter
        $request->validate([
            'invitation_code' => 'required|string|size:6',
        ]);

        // 1. Cari notepad berdasarkan kode undangan (Ubah ke huruf kapital semua agar cocok)
        $notepad = Notepad::where('invitation_code', strtoupper($request->invitation_code))->first();

        if (!$notepad) {
            return redirect()->back()->with('error', 'Kode undangan tidak ditemukan!');
        }

        // 2. Proteksi: Cegah pemilik dokumen memasukkan kodenya sendiri
        if ($notepad->user_id === Auth::id()) {
            return redirect()->back()->with('error', 'Ini adalah notepad buatan Anda sendiri.');
        }

        // 3. Daftarkan akun ke-2 ke tabel pivot (syncWithoutDetaching agar tidak duplikat jika diinput ulang)
        $notepad->users()->syncWithoutDetaching([Auth::id()]);

        return redirect()->back()->with('success', 'Berhasil bergabung! Notepad sekarang ada di daftar Anda.');
    }

    // Fungsi menghapus dokumen notepad
    public function destroy(Notepad $notepad)
    {
        // Validasi keamanan: Pastikan hanya pemilik asli yang bisa menghapus notepad ini
        if ($notepad->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus dokumen ini.');
        }

        // Jalankan perintah hapus
        $notepad->delete();

        // Kembalikan ke halaman utama dengan pesan sukses
        return redirect('/')->with('success', 'Notepad berhasil dihapus!');
    }
}