<div class="py-12" wire:poll.3s="refreshNotepad">
    <style>
        .editor-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            font-family: 'Figtree', sans-serif;
            box-sizing: border-box;
        }

        /* Header Dokumen */
        .editor-header {
            background-color: #18181b !important;
            border: 1px solid #27272a;
            border-radius: 0.75rem;
            padding: 1.25rem 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }
        @media (min-width: 640px) {
            .editor-header {
                flex-direction: row;
                align-items: center;
            }
        }
        .editor-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffffff !important;
            margin: 0 0 0.25rem 0;
        }
        .editor-header p {
            color: #71717a;
            font-size: 0.875rem;
            margin: 0;
        }

        /* 🟢 Style Baru: Pembungkus Sisi Kanan Header & Indikator Online */
        .header-right-wrapper {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .online-users-container {
            display: flex;
            align-items: center;
            padding-top: 0.25rem;
        }
        .user-avatar-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 2px solid #18181b;
            margin-left: -8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            color: #ffffff;
            position: relative;
            cursor: pointer;
            transition: transform 0.2s;
        }
        .user-avatar-circle:first-child {
            margin-left: 0;
        }
        .user-avatar-circle:hover {
            transform: translateY(-4px);
            z-index: 50;
        }
        .user-avatar-circle::after {
            content: attr(data-name);
            position: absolute;
            bottom: -28px;
            left: 50%;
            transform: translateX(-50%);
            background-color: #27272a;
            color: #ffffff;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 10px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s;
            border: 1px solid #3f3f46;
            z-index: 100;
        }
        .user-avatar-circle:hover::after {
            opacity: 1;
        }
        .online-dot-pulse {
            width: 8px;
            height: 8px;
            background-color: #10b981;
            border-radius: 50%;
            margin-right: 6px;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse-green 2s infinite;
        }
        @keyframes pulse-green {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 6px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        /* Sisi Kanan Header (Tombol Copy) */
        .invitation-wrapper {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.25rem;
        }
        @media (min-width: 640px) {
            .invitation-wrapper {
                align-items: flex-end;
            }
        }
        .invitation-label {
            font-size: 11px;
            font-weight: 600;
            color: #a1a1aa;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        /* Layout Utama Editor (Split 2 Kolom) */
        .editor-workspace {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        @media (min-width: 1024px) {
            .editor-workspace {
                grid-template-columns: 3fr 1fr; /* Kolom Teks lebih besar */
            }
        }

        /* Area Ketik Lembar Kerja */
        .workspace-main {
            background-color: #18181b !important;
            border: 1px solid #27272a;
            border-radius: 0.75rem;
            padding: 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }
        .textarea-editor {
            width: 100%;
            height: 450px;
            padding: 1rem;
            background-color: #27272a !important;
            border: 1px solid #3f3f46;
            border-radius: 0.5rem;
            color: #e4e4e7 !important;
            font-family: 'Courier New', Courier, monospace;
            font-size: 1rem;
            line-height: 1.6;
            resize: vertical;
            box-sizing: border-box;
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.5);
        }
        .textarea-editor:focus {
            outline: none;
            border-color: #6366f1;
        }

        /* Panel Samping Riwayat */
        .workspace-sidebar {
            background-color: #18181b !important;
            border: 1px solid #27272a;
            border-radius: 0.75rem;
            padding: 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }
        .workspace-sidebar h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffffff;
            margin-top: 0;
            margin-bottom: 1rem;
        }
        .history-scroll {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            height: 420px;
            overflow-y: auto;
            padding-right: 0.25rem;
        }

        /* Desain Item List Riwayat Log */
        .history-card {
            background-color: #27272a !important;
            border: 1px solid #3f3f46;
            border-radius: 0.5rem;
            padding: 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            box-shadow: 0 2px 4px 0 rgba(0, 0, 0, 0.2);
        }
        .history-user {
            font-weight: 700;
            color: #818cf8 !important;
            margin: 0;
            font-size: 0.8rem;
        }
        .history-time {
            color: #a1a1aa;
            margin: 0.15rem 0 0 0;
            font-size: 0.75rem;
        }

        /* Kustomisasi Scrollbar Mini */
        .history-scroll::-webkit-scrollbar {
            width: 5px;
        }
        .history-scroll::-webkit-scrollbar-track {
            background: #18181b;
        }
        .history-scroll::-webkit-scrollbar-thumb {
            background: #3f3f46;
            border-radius: 999px;
        }
    </style>

    <div class="editor-container">
        
        <div class="editor-header">
        <div>
            <h2>{{ $title }}</h2>
            <p style="margin-bottom: 0.75rem;">Sistem otomatis menyimpan setiap kali Anda mengetik...</p>
            
            <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                <button wire:click="exportTxt" type="button" 
                    style="background-color: #27272a !important; color: #e4e4e7 !important; border: 1px solid #3f3f46; padding: 4px 10px; border-radius: 0.375rem; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.25rem; transition: background 0.2s;"
                    onmouseover="this.style.backgroundColor='#3f3f46'" 
                    onmouseout="this.style.backgroundColor='#27272a'">
                    📄 Ekspor TXT
                </button>

                <button wire:click="exportPdf" type="button" 
                    style="background-color: #991b1b !important; color: #fef2f2 !important; border: 1px solid #b91c1c; padding: 4px 10px; border-radius: 0.375rem; font-size: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 0.25rem; transition: opacity 0.2s;"
                    onmouseover="this.style.opacity='0.9'" 
                    onmouseout="this.style.opacity='1'">
                    📕 Ekspor PDF
                </button>
            </div>
        </div>
            
            <div class="header-right-wrapper">
                
                <div style="display: flex; flex-direction: column; align-items: flex-start; gap: 0.25rem;">
                    <span class="invitation-label" style="display: flex; align-items: center; justify-content: flex-start;">
                        <span class="online-dot-pulse"></span> Kolaborator Aktif
                    </span>
                    <div class="online-users-container">
                        @foreach($onlineUsers as $user)
                            <div class="user-avatar-circle" 
                                 style="background-color: {{ $user['avatar_color'] }};" 
                                 data-name="{{ $user['name'] }}">
                                {{ strtoupper(substr($user['name'], 0, 1)) }}
                            </div>
                        @endforeach
                    </div>
                </div>

                <div x-data="{ copied: false, code: '{{ $invitationCode }}' }" class="invitation-wrapper">
                    <span class="invitation-label">Kode Undangan Kolaborasi</span>
                    
                    <input type="text" id="hiddenCodeInput" value="{{ $invitationCode }}" class="hidden" style="display:none;">

                    <button 
                        @click="
                            const inputEl = document.getElementById('hiddenCodeInput');
                            inputEl.style.display = 'block';
                            inputEl.select();
                            inputEl.setSelectionRange(0, 99999);
                            document.execCommand('copy');
                            inputEl.style.display = 'none';
                            copied = true; 
                            setTimeout(() => copied = false, 2000)
                        "
                        type="button"
                        style="display: flex; align-items: center; gap: 0.5rem; border: 1px solid #3f3f46; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; cursor: pointer; transition: all 0.2s;"
                        :style="copied ? 'background-color: #10b981 !important; color: white !important; border-color: #10b981;' : 'background-color: #27272a !important; color: #818cf8 !important;'"
                    >
                        <span x-show="!copied">🔑</span>
                        <span x-show="copied">✔</span>
                        
                        <span style="font-family: monospace; font-size: 1.1rem; letter-spacing: 0.1em; text-transform: uppercase;" x-text="code"></span>
                        
                        <span style="font-size: 0.75rem; border-left: 1px solid #3f3f46; padding-left: 0.5rem; font-weight: 500; opacity: 0.8;" x-text="copied ? 'Tersalin!' : 'Salin'"></span>
                    </button>
                </div>

            </div>
        </div>

        <div class="editor-workspace">
            
            <div class="workspace-main">
                <textarea 
                    wire:model.live.debounce.500ms="content"
                    class="textarea-editor"
                    placeholder="Mulai ketik dokumen bersama di sini..."></textarea>
            </div>

            <div class="workspace-sidebar">
                <h3>📜 Riwayat Perubahan</h3>
                
                <div class="history-scroll">
                    @if($histories->isEmpty())
                        <p style="color: #71717a; font-size: 0.875rem; font-style: italic; margin: 0; text-align: center; padding-top: 2rem;">Belum ada catatan aktivitas.</p>
                    @else
                        @foreach($histories as $log)
                            <div class="history-card">
                                <div>
                                    <p class="history-user">
                                        👤 {{ $log->editor ? $log->editor->name : 'Anonim' }}
                                    </p>
                                    <p class="history-time">
                                        ⏰ {{ $log->created_at->format('d M, H:i:s') }} WIB
                                    </p>
                                </div>
                                
                                <button 
                                    wire:click="restoreVersion({{ $log->id }})"
                                    wire:confirm="Apakah Anda yakin ingin mengembalikan isi dokumen ke versi waktu ini?"
                                    type="button"
                                    style="background-color: #312e81 !important; color: #c7d2fe !important; padding: 6px; border-radius: 4px; font-weight: 600; font-size: 11px; border: none; cursor: pointer; text-align: center; transition: opacity 0.2s;"
                                    onmouseover="this.style.opacity='0.9'"
                                    onmouseout="this.style.opacity='1'"
                                >
                                    Restore Versi Ini
                                </button>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>

    </div>
</div>