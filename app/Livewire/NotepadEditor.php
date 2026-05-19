<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Notepad;
use App\Models\NotepadHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Response; 
use Barryvdh\DomPDF\Facade\Pdf;

class NotepadEditor extends Component
{
    public $notepadId;
    public $title;
    public $content;
    public $shareToken;
    public $invitationCode;

    public function mount($token)
    {
        $notepad = Notepad::where('share_token', $token)->firstOrFail();
        
        $this->notepadId = $notepad->id;
        $this->title = $notepad->title;
        $this->content = $notepad->content;
        $this->shareToken = $token;
        $this->invitationCode = $notepad->invitation_code;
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
        // 1. Sinkronisasi konten antar user
        $notepad = Notepad::find($this->notepadId);
        if ($this->content !== $notepad->content) {
            $this->content = $notepad->content;
        }

        // 2. 🟢 Registrasi status online pengguna aktif ke dalam Cache
        if (Auth::check()) {
            $userId = Auth::id();
            $userName = Auth::user()->name;

            // Simpan detail user di cache dengan masa kedaluwarsa 10 detik
            Cache::put("notepad-online-user-{$this->notepadId}-{$userId}", [
                'id' => $userId,
                'name' => $userName,
                'avatar_color' => '#' . substr(md5($userName), 0, 6) // Membuat warna hex unik otomatis dari string nama
            ], now()->addSeconds(10));

            // Ambil daftar indeks ID user yang sedang aktif di notepad ini
            $activeList = Cache::get("notepad-active-list-{$this->notepadId}", []);
            if (!in_array($userId, $activeList)) {
                $activeList[] = $userId;
                Cache::put("notepad-active-list-{$this->notepadId}", $activeList, now()->addMinutes(5));
            }
        }
    }

    // 🟢 Fungsi pembantu untuk mem-filter dan mengambil data user yang benar-benar sedang online
    public function getOnlineUsers()
    {
        $onlineUsers = [];
        $activeList = Cache::get("notepad-active-list-{$this->notepadId}", []);
        $updatedList = [];

        foreach ($activeList as $id) {
            $userData = Cache::get("notepad-online-user-{$this->notepadId}-{$id}");
            
            // Jika data cache user masih ada (belum lewat 10 detik), berarti dia online
            if ($userData) {
                $onlineUsers[] = $userData;
                $updatedList[] = $id;
            }
        }

        // Perbarui list indeks di cache agar bersih dari user yang sudah menutup tab/browser
        if (count($activeList) !== count($updatedList)) {
            Cache::put("notepad-active-list-{$this->notepadId}", $updatedList, now()->addMinutes(5));
        }

        return $onlineUsers;
    }

    // 🌟 FITUR BARU: Ekspor ke file teks (.txt)
    public function exportTxt()
    {
        $fileName = \Str::slug($this->title) . '-' . date('YmdHis') . '.txt';
        $txtContent = $this->content;

        return Response::streamDownload(function () use ($txtContent) {
            echo $txtContent;
        }, $fileName, [
            'Content-Type' => 'text/plain',
        ]);
    }

    // 🌟 FITUR BARU: Ekspor ke PDF (.pdf)
    public function exportPdf()
    {
        $fileName = \Str::slug($this->title) . '-' . date('YmdHis') . '.pdf';
        
        // Memformat konten teks agar baris baru (\n) terbaca sebagai <br> di HTML PDF
        $formattedContent = nl2br(e($this->content));

        // Membuat HTML sederhana khusus untuk tampilan cetak PDF
        $pdfHtml = "
            <html>
            <head>
                <style>
                    body { font-family: sans-serif; color: #333; line-height: 1.6; padding: 20px; }
                    h1 { font-size: 24px; color: #111; margin-bottom: 5px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
                    .meta { font-size: 11px; color: #666; margin-bottom: 30px; }
                    .content { font-size: 14px; white-space: normal; word-wrap: break-word; }
                </style>
            </head>
            <body>
                <h1>{$this->title}</h1>
                <div class='meta'>Diekspor pada: " . now()->format('d M Y, H:i') . " WIB</div>
                <div class='content'>{$formattedContent}</div>
            </body>
            </html>
        ";

        $pdf = Pdf::loadHTML($pdfHtml);
        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $fileName);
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
        // Jalankan tracking status online setiap kali render atau di-poll
        $this->refreshNotepad();

        $histories = NotepadHistory::with('editor')
            ->where('notepad_id', $this->notepadId)
            ->latest()
            ->take(10)
            ->get();

        return view('livewire.notepad-editor', [
            'histories' => $histories,
            'onlineUsers' => $this->getOnlineUsers() // 🌟 Kirim daftar user online ke file Blade
        ])->layout('layouts.app');
    }
}