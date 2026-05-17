<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ $notepad->title }}
            </h2>
            <div id="active-users" class="flex gap-2 items-center">
                <span class="text-xs text-gray-500">Aktif:</span>
                </div>
        </div>
    </x-slot>

    <div class="py-12 relative" id="editor-container">
        
        <div id="cursor-wrapper" class="absolute inset-0 pointer-events-none overflow-hidden"></div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex gap-6">
            
            <div class="w-3/4 bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="mb-4 flex justify-between items-center">
                    <span class="text-xs text-gray-400">Otomatis menyimpan dokumen...</span>
                    <button onclick="copyShareLink()" class="bg-green-500 hover:bg-green-600 text-white text-xs px-3 py-1 rounded">
                        Bagikan Tautan
                    </button>
                </div>

                <textarea 
                    id="notepad-textarea" 
                    class="w-full h-96 border-gray-200 rounded-lg p-4 focus:ring-indigo-500 focus:border-indigo-500"
                    placeholder="Mulai mengetik di sini..."
                >{{ $notepad->content }}</textarea>
            </div>

            <div class="w-1/4 bg-white overflow-hidden shadow-sm sm:rounded-lg p-4">
                <h3 class="font-bold text-gray-700 border-b pb-2 mb-3">Riwayat Versi</h3>
                <div class="space-y-3 max-h-[400px] overflow-y-auto" id="history-list">
                    @forelse($histories as $history)
                        <div class="p-2 hover:bg-gray-50 rounded border border-gray-100 transition cursor-pointer">
                            <p class="text-xs font-semibold text-indigo-600">{{ $history->editor->name }}</p>
                            <p class="text-[11px] text-gray-500">{{ $history->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic">Belum ada riwayat perubahan.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <script>
        // Data dasar dokumen dan user yang sedang login
        const notepadId = "{{ $notepad->id }}";
        const shareToken = "{{ $notepad->share_token }}";
        const currentUser = {
            id: "{{ auth()->user()->id }}",
            name: "{{ auth()->user()->name }}"
        };

        // Fungsi menyalin tautan kolaborasi
        function copyShareLink() {
            const url = window.location.href;
            navigator.clipboard.writeText(url);
            alert("Tautan kolaborasi berhasil disalin ke clipboard!");
        }

       // Memastikan Laravel Echo sudah siap semenjak dijalankannya `npm run build`
document.addEventListener('DOMContentLoaded', () => {
    if (typeof Echo === 'undefined') {
        console.error('Laravel Echo belum termuat. Pastikan asset sudah di-build.');
        return;
    }

    const textarea = document.getElementById('notepad-textarea');
    const cursorWrapper = document.getElementById('cursor-wrapper');
    const activeUsersContainer = document.getElementById('active-users');

    // 1. MASUK KE PRESENCE CHANNEL BERDASARKAN TOKEN NOTEPAD
    const channel = Echo.join(`notepad.${shareToken}`);

    // Mendeteksi siapa saja yang sudah ada di dalam dokumen saat kita baru bergabung
    channel.here((users) => {
        users.forEach(user => {
            if (user.id !== currentUser.id) {
                renderActiveUser(user);
            }
        });
    })
    // Mendeteksi jika ada user baru yang baru saja membuka link dokumen ini
    .joining((user) => {
        renderActiveUser(user);
    })
    // Mendeteksi jika ada user yang menutup tab atau keluar dari halaman dokumen
    .leaving((user) => {
        removeActiveUser(user);
        removeCursor(user.id);
    })
    // LISTEN 2: MENERIMA EVENT KETIKAN DARI USER LAIN (REAL-TIME EDITING)
    .listen('.text-updated', (e) => {
        if (e.userId !== currentUser.id) {
            // Simpan posisi kursor ketikan kita saat ini agar tidak melompat saat teks diperbarui
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            
            textarea.value = e.content;
            
            // Kembalikan posisi kursor ketikan kita
            textarea.setSelectionRange(start, end);
        }
    })
    // LISTEN 3: MENERIMA GERAKAN KURSOR MOUSE USER LAIN (LIVE CURSOR)
    .listenForWhisper('typing-cursor', (e) => {
        updateOrCreateCursor(e);
    });

    // ==========================================
    // LOGIC EVENT TRIGGER (PENGIRIM DATA)
    // ==========================================

    // A. KIRIM PERUBAHAN TEKS KETIKA USER MENGETIK
    textarea.addEventListener('input', () => {
        // Kita kirim data konten terbaru ke server untuk disiarkan ke user lain
        axios.post(`/api/notepad/${shareToken}/sync`, {
            content: textarea.value
        }).catch(err => console.error(err));
    });

    // B. KIRIM POSISI KURSOR MOUSE KETIKA BERGERAK (WHISPERING)
    document.addEventListener('mousemove', (e) => {
        // Optimasi agar tidak terlalu padat: kirim data kursor menggunakan teknik Whisper
        channel.whisper('typing-cursor', {
            userId: currentUser.id,
            userName: currentUser.name,
            x: e.pageX,
            y: e.pageY
        });
    });

    // ==========================================
    // HELPER FUNCTIONS (FUNGSI PEMBANTU UI)
    // ==========================================

    function renderActiveUser(user) {
        if (document.getElementById(`active-user-${user.id}`)) return;
        const badge = `<span id="active-user-${user.id}" class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded shadow-sm">${user.name}</span>`;
        activeUsersContainer.insertAdjacentHTML('beforeend', badge);
    }

    function removeActiveUser(user) {
        const el = document.getElementById(`active-user-${user.id}`);
        if (el) el.remove();
    }

    function updateOrCreateCursor(data) {
        let cursor = document.getElementById(`cursor-${data.userId}`);
        if (!cursor) {
            cursor = document.createElement('div');
            cursor.id = `cursor-${data.userId}`;
            cursor.className = 'absolute transition-all duration-75 ease-out pointer-events-none z-50';
            cursor.innerHTML = `
                <div class="relative">
                    <svg class="w-5 h-5 text-indigo-500 fill-current" viewBox="0 0 24 24">
                        <path d="M7 2l12 11.2-5.8.8 3.5 6.5-2.2 1.2-3.5-6.6-4 3.9V2z"/>
                    </svg>
                    <span class="absolute left-3 top-3 bg-indigo-500 text-white text-[10px] px-1 rounded whitespace-nowrap shadow-md">${data.userName}</span>
                </div>
            `;
            cursorWrapper.appendChild(cursor);
        }
        // Atur posisi kursor berdasarkan koordinat mouse user lain
        cursor.style.left = `${data.x}px`;
        cursor.style.top = `${data.y}px`;
    }

    function removeCursor(userId) {
        const cursor = document.getElementById(`cursor-${userId}`);
        if (cursor) cursor.remove();
    }
});
    </script>
</x-app-layout>