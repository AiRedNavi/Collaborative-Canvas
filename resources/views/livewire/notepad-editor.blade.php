<div class="py-12" wire:poll.2s="refreshNotepad">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            
            <div class="mb-4">
                <h2 class="text-2xl font-bold text-gray-800">{{ $title }}</h2>
                <p class="text-sm text-gray-500">Otomatis menyimpan setiap kali Anda mengetik...</p>
            </div>

            <div class="mb-4">
                <textarea 
                    wire:model.live.debounce.500ms="content"
                    class="w-full h-96 p-4 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 font-mono text-base"
                    placeholder="Mulai ketik dokumen bersama di sini..."></textarea>
            </div>

        </div>
    </div>
</div>