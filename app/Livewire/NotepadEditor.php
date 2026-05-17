<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Notepad;

class NotepadEditor extends Component
{
    // Kita pisah: ID notepad, Judul, dan Isinya (semuanya tipe data dasar PHP)
    public $notepadId;
    public $title;
    public $content;

    public function mount($token)
    {
        // Cari notepad berdasarkan token saat pertama halaman dibuka
        $notepad = Notepad::where('share_token', $token)->firstOrFail();
        
        // Simpan nilainya ke properti masing-masing
        $this->notepadId = $notepad->id;
        $this->title = $notepad->title;
        $this->content = $notepad->content;
    }

    // Fungsi ini otomatis jalan begitu ketikan di textarea berubah
    public function updatedContent()
    {
        Notepad::where('id', $this->notepadId)->update([
            'content' => $this->content
        ]);
    }

    // Fungsi ini dipanggil setiap 2 detik oleh wire:poll untuk menarik ketikan terbaru orang lain
    public function refreshNotepad()
    {
        $notepad = Notepad::find($this->notepadId);
        
        // Agar ketikan kita tidak tertimpa saat sedang mengetik, 
        // kita hanya update jika ada perubahan dari database luar
        if ($this->content !== $notepad->content) {
            $this->content = $notepad->content;
        }
    }

    public function render()
    {
        return view('livewire.notepad-editor')->layout('layouts.app');
    }
}