<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Notepads') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded shadow-sm">
                    <p class="font-medium">✔ {{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-100 border-l-4 border-l-red-500 text-red-700 rounded shadow-sm">
                    <p class="font-medium">❌ {{ session('error') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Buat Notepad Baru</h3>
                    <form action="{{ route('notepads.store') }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="text" name="title" placeholder="Masukkan judul notepad..." required class="form-input rounded-md shadow-sm mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit" style="background-color: #1f2937 !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;">Buat</button>
                    </form>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Gabung Kolaborasi Notepad</h3>
                    <form action="{{ route('notepads.join') }}" method="POST" class="flex gap-4">
                        @csrf
                        <input type="text" name="invitation_code" maxlength="6" placeholder="Masukkan 6 digit kode (Contoh: AX79W1)..." required class="form-input rounded-md shadow-sm mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 uppercase">
                        <button type="submit" style="background-color: #4f46e5 !important; color: white !important; padding: 10px 18px; border-radius: 6px; font-weight: 600; border: none; cursor: pointer;">Gabung</button>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Daftar Notepad Anda</h3>
                
                @if($notepads->isEmpty())
                    <p class="text-gray-500 text-sm italic">Belum ada notepad. Silakan buat baru atau gabung lewat kode undangan di atas!</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach($notepads as $notepad)
                            <div class="border border-gray-200 rounded-xl p-5 flex flex-col justify-between bg-gray-50 shadow-sm hover:shadow-md transition relative">
                                
                                <div class="mb-4">
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <h4 class="font-bold text-lg text-indigo-600 truncate max-w-[70%]" title="{{ $notepad->title }}">
                                            {{ $notepad->title }}
                                        </h4>
                                        
                                        @if($notepad->user_id !== auth()->id())
                                            <span class="text-[10px] bg-indigo-100 text-indigo-800 font-bold px-2 py-0.5 rounded-full shadow-sm">
                                                👥 Kolaborasi
                                            </span>
                                        @else
                                            <span class="text-[10px] bg-gray-200 text-gray-700 font-bold px-2 py-0.5 rounded-full shadow-sm">
                                                🔒 Milik Anda
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <p class="text-gray-400 text-xs">
                                        Dibuat pada: {{ $notepad->created_at->format('d M Y') }}
                                    </p>
                                </div>
                                
                                <div class="flex items-center justify-between border-t border-gray-200 pt-3 mt-2">
                                    <a href="{{ route('notepad.edit', ['token' => $notepad->share_token]) }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline font-semibold flex items-center">
                                        Buka Editor →
                                    </a>

                                    @if($notepad->user_id === auth()->id())
                                        <form action="{{ route('notepads.destroy', $notepad->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus notepad ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background-color: #ef4444 !important; color: white !important; padding: 5px 10px; border-radius: 5px; display: inline-block; font-size: 12px; font-weight: 600; border: none; cursor: pointer;">
                                                Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 italic">Read & Write</span>
                                    @endif
                                </div>

                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>