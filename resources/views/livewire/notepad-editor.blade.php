<div class="py-12" wire:poll.3s="refreshNotepad">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white p-4 mb-6 shadow-sm sm:rounded-lg flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $title }}</h2>
                <p class="text-sm text-gray-500">Sistem otomatis menyimpan setiap kali Anda mengetik...</p>
            </div>
            
            <div x-data="{ copied: false, code: '{{ $invitationCode }}' }" class="flex flex-col items-end gap-1">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Kode Undangan Kolaborasi</span>
                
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
                    class="flex items-center gap-2 border border-indigo-200 px-4 py-2 rounded-lg shadow-sm transition duration-200 cursor-pointer"
                    :style="copied ? 'background-color: #10b981 !important; color: white !important; border-color: #10b981;' : 'background-color: #f5f3ff !important; color: #4338ca !important;'"
                >
                    <span x-show="!copied" class="text-base">🔑</span>
                    <span x-show="copied" class="text-base">✔</span>
                    
                    <span class="font-mono text-lg font-bold tracking-widest uppercase" x-text="code"></span>
                    
                    <span class="text-xs border-l pl-2 font-medium opacity-80" x-text="copied ? 'Tersalin!' : 'Salin'"></span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            
            <div class="lg:col-span-3 bg-white shadow-sm sm:rounded-lg p-6">
                <textarea 
                    wire:model.live.debounce.500ms="content"
                    class="w-full h-96 p-4 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 font-mono text-base shadow-inner"
                    placeholder="Mulai ketik dokumen bersama di sini..."></textarea>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                    📜 Riwayat Perubahan
                </h3>
                
                <div class="space-y-3 h-96 overflow-y-auto pr-1">
                    @if($histories->isEmpty())
                        <p class="text-sm text-gray-400 italic">Belum ada catatan aktivitas.</p>
                    @else
                        @foreach($histories as $log)
                            <div class="p-3 bg-gray-50 border border-gray-200 rounded-lg flex flex-col justify-between gap-2 shadow-sm">
                                <div class="text-xs">
                                    <p class="font-bold text-indigo-700">
                                        👤 {{ $log->editor ? $log->editor->name : 'Anonim' }}
                                    </p>
                                    <p class="text-gray-500 mt-0.5">
                                        ⏰ {{ $log->created_at->format('d M, H:i:s') }} WIB
                                    </p>
                                </div>
                                
                                <button 
                                    wire:click="restoreVersion({{ $log->id }})"
                                    wire:confirm="Apakah Anda yakin ingin mengembalikan isi dokumen ke versi waktu ini?"
                                    type="button"
                                    style="background-color: #e0e7ff !important; color: #4338ca !important; padding: 4px 6px; border-radius: 4px; font-weight: 600; font-size: 11px; border: none; cursor: pointer; text-align: center;"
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