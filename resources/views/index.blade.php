<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Notepads') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- FORM BUAT NOTEPAD BARU -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Buat Notepad Baru</h3>
                <form action="{{ route('notepads.store') }}" method="POST" class="flex gap-4">
                    @csrf
                    <input 
                        type="text" 
                        name="title" 
                        placeholder="Masukkan judul notepad..." 
                        required 
                        class="form-input rounded-md shadow-sm mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    >
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 data-[theme=dark]:bg-white">
                        Buat
                    </button>
                </form>
            </div>

            <!-- DAFTAR NOTEPAD YANG SUDAH ADA -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Notepad Anda</h3>
                
                @if($notepads->isEmpty())
                    <p class="text-gray-500 text-sm">Belum ada notepad. Silakan buat satu di atas!</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach($notepads as $notepad)
                            <div class="border rounded-lg p-4 flex flex-col justify-between shadow-sm hover:shadow-md transition">
                                <div>
                                    <h4 class="font-bold text-lg text-indigo-600 mb-2">{{ $notepad->title }}</h4>
                                    <p class="text-gray-400 text-xs mb-4">Dibuat pada: {{ $notepad->created_at->format('d M Y') }}</p>
                                </div>
                                <a href="{{ route('notepads.show', $notepad->share_token) }}" class="text-center bg-indigo-500 hover:bg-indigo-600 text-white text-sm font-medium py-2 px-4 rounded transition">
                                    Buka Editor
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>