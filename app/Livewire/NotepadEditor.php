<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Notepad;
use App\Models\NotepadHistory;
use Illuminate\Support\Facades\Auth;

class NotepadEditor extends Component
{
    public $notepadId;
    public $title;
    public $content;
    public $shareToken;
    public $invitationCode; // 🌟 1. Deklarasikan variabel kode undangan di sini

    public function mount($token)
    {
        $notepad = Notepad::where('share_token', $token)->firstOrFail();
        
        $this->notepadId = $notepad->id;
        $this->title = $notepad->title;
        $this->content = $notepad->content;
        $this->shareToken = $token;
        $this->invitationCode = $notepad->invitation_code; // 🌟 2. Isi variabel dengan data dari database
    }

    public function updatedContent()
    {
        // 1. Update teks utama dokumen
        Notepad::where('id', $this->notepadId)->update([
            'content' => $this->content
        ]);

        // 2. Logika History (Menggunakan content_snapshot dan editor)
        $lastLog = NotepadHistory::where('notepad_id', $this->notepadId)->latest()->first();

        if ($lastLog && $lastLog->user_id === Auth::id() && $lastLog->created_at->diffInMinutes(now()) < 1) {
            $lastLog->update([
                'content_snapshot' => $this->content,
                'created_at' => now()
            ]);
        } else {
            NotepadHistory::create([
                'notepad_id' => $this->notepadId,
                'user_id' => Auth::check() ? Auth::id() : null, // Aman untuk user anonim
                'content_snapshot' => $this->content
            ]);
        }
    }

    public function refreshNotepad()
    {
        $notepad = Notepad::find($this->notepadId);
        if ($this->content !== $notepad->content) {
            $this->content = $notepad->content;
        }
    }

    public function restoreVersion($historyId)
    {
        $history = NotepadHistory::findOrFail($historyId);
        $this->content = $history->content_snapshot;

        Notepad::where('id', $this->notepadId)->update([
            'content' => $this->content
        ]);

        NotepadHistory::create([
            'notepad_id' => $this->notepadId,
            'user_id' => Auth::check() ? Auth::id() : null,
            'content_snapshot' => "[Mereset Dokumen ke Versi Lampau]"
        ]);
    }

    public function render()
    {
        $histories = NotepadHistory::with('editor')
            ->where('notepad_id', $this->notepadId)
            ->latest()
            ->take(10)
            ->get();

        return view('livewire.notepad-editor', [
            'histories' => $histories
        ])->layout('layouts.app');
    }
}