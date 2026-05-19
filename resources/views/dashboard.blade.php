<x-app-layout>
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
            font-family: 'Figtree', sans-serif;
        }
        
        /* Alert/Notifikasi */
        .alert-box {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        .alert-success {
            background-color: #064e3b !important;
            color: #34d399 !important;
            border: 1px solid #047857;
        }
        .alert-error {
            background-color: #7f1d1d !important;
            color: #f87171 !important;
            border: 1px solid #b91c1c;
        }

        /* Tata Letak Atas (2 Kolom Input) */
        .top-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        @media (min-width: 768px) {
            .top-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        /* Desain Card Utama */
        .card-panel {
            background-color: #18181b !important;
            border: 1px solid #27272a;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
        }
        .card-panel h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #ffffff;
            margin-top: 0;
            margin-bottom: 1rem;
        }

        /* Desain Kolom Form Input */
        .flex-form {
            display: flex;
            gap: 0.75rem;
        }
        .input-custom {
            flex: 1;
            padding: 0.625rem 0.875rem;
            background-color: #27272a !important;
            border: 1px solid #3f3f46;
            border-radius: 0.5rem;
            color: #ffffff !important;
            font-size: 0.9rem;
        }
        .input-custom:focus {
            outline: none;
            border-color: #6366f1;
        }
        .input-custom.uppercase {
            text-transform: uppercase;
        }

        /* Tombol-tombol Aksi */
        .btn-custom {
            padding: 0.625rem 1.25rem;
            border: none;
            border-radius: 0.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: opacity 0.2s;
            color: #white !important;
        }
        .btn-custom:hover {
            opacity: 0.9;
        }
        .btn-dark { background-color: #3f3f46 !important; color: white !important; }
        .btn-indigo { background-color: #4f46e5 !important; color: white !important; }
        .btn-danger { background-color: #ef4444 !important; color: white !important; border: none; padding: 4px 10px; border-radius: 4px; font-size: 12px; cursor: pointer;}

        /* Tata Letak Daftar Notepad (Grid Kartu Konten) */
        .notepad-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            margin-top: 1rem;
        }
        @media (min-width: 768px) {
            .notepad-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Desain Item Box Notepad Individual */
        .notepad-item {
            background-color: #27272a !important;
            border: 1px solid #3f3f46;
            border-radius: 0.75rem;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 120px;
        }
        .notepad-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #818cf8 !important;
            margin: 0 0 0.25rem 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            text-decoration: none;
        }
        .notepad-date {
            color: #71717a;
            font-size: 0.75rem;
            margin: 0;
        }

        /* Bagian Label Badge */
        .badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 9999px;
        }
        .badge-collab { background-color: #312e81 !important; color: #a5b4fc !important; }
        .badge-owner { background-color: #3f3f46 !important; color: #d4d4d8 !important; }

        /* Footer Item Box */
        .notepad-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #3f3f46;
            padding-top: 0.75rem;
            margin-top: 1rem;
        }
        .link-editor {
            color: #3b82f6 !important;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
        }
        .link-editor:hover {
            text-decoration: underline;
        }
        .text-muted-italic {
            color: #a1a1aa;
            font-size: 0.75rem;
            font-style: italic;
        }
    </style>

    <x-slot name="header">
        <div style="display: flex; justify-content: space-between; align-items: center; position: relative; min-height: 40px;">
            
            <h2 style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); margin: 0; font-weight: 600; font-size: 1.25rem; color: #ffffff !important; white-space: nowrap;">
                {{ __('Dashboard') }}
            </h2>

            <div></div>

            <form method="POST" action="{{ route('logout') }}" style="z-index: 10;">
                @csrf
                <button type="submit" style="background-color: #27272a !important; color: #f87171 !important; padding: 8px 16px; border-radius: 8px; font-size: 14px; font-weight: 600; border: 1px solid #3f3f46; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#3f3f46'" onmouseout="this.style.backgroundColor='#27272a'">
                    🚪 Keluar Akun
                </button>
            </form>
        </div>
    </x-slot>

    <div class="dashboard-container">
        
        @if(session('success'))
            <div class="alert-box alert-success">
                ✔ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-box alert-error">
                ❌ {{ session('error') }}
            </div>
        @endif

        <div class="top-grid">
            <div class="card-panel">
                <h3>Buat Notepad Baru</h3>
                <form action="{{ route('notepads.store') }}" method="POST" class="flex-form">
                    @csrf
                    <input type="text" name="title" placeholder="Masukkan judul notepad..." required class="input-custom">
                    <button type="submit" class="btn-custom btn-dark">Buat</button>
                </form>
            </div>

            <div class="card-panel">
                <h3>Gabung Kolaborasi Notepad</h3>
                <form action="{{ route('notepads.join') }}" method="POST" class="flex-form">
                    @csrf
                    <input type="text" name="invitation_code" maxlength="6" placeholder="Masukkan 6 digit kode..." required class="input-custom uppercase">
                    <button type="submit" class="btn-custom btn-indigo">Gabung</button>
                </form>
            </div>
        </div>

        <div class="card-panel">
            <h3>Daftar Notepad Anda</h3>
            
            @if($notepads->isEmpty())
                <p style="color: #a1a1aa; font-size: 0.875rem; font-style: italic; margin: 0;">Belum ada notepad. Silakan buat baru atau gabung lewat kode undangan!</p>
            @else
                <div class="notepad-grid">
                    @foreach($notepads as $notepad)
                        <div class="notepad-item">
                            
                            <div>
                                <div style="display: flex; justify-content: space-between; align-items: start; gap: 0.5rem; margin-bottom: 0.25rem;">
                                    <h4 class="notepad-title" title="{{ $notepad->title }}">
                                        {{ $notepad->title }}
                                    </h4>
                                    
                                    @if($notepad->user_id !== auth()->id())
                                        <span class="badge badge-collab">👥 Kolaborasi</span>
                                    @else
                                        <span class="badge badge-owner">🔒 Milik Anda</span>
                                    @endif
                                </div>
                                <p class="notepad-date">Dibuat pada: {{ $notepad->created_at->format('d M Y') }}</p>
                            </div>
                            
                            <div class="notepad-footer">
                                <a href="{{ route('notepad.edit', ['token' => $notepad->share_token]) }}" class="link-editor">
                                    Buka Editor →
                                </a>

                                @if($notepad->user_id === auth()->id())
                                    <form action="{{ route('notepads.destroy', $notepad->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-muted-italic">Read & Write</span>
                                @endif
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</x-app-layout>