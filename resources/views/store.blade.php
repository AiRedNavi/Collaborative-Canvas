<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Buat Dokumen Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('notepads.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                            Judul Notepad / Dokumen
                        </label>
                        <input 
                            type="text" 
                            name="title" 
                            id="title" 
                            value="{{ old('title') }}"
                            class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            placeholder="Contoh: Catatan Tugas Basis Data, Notulensi Rapat VCT, dll."
                            required
                            autofocus
                        >
                        @error('title')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-indigo-50 border-l-4 border-indigo-400 p-4 rounded-r-md">
                        <div class="flex">
                            <div class="ml-3">
                                <p class="text-xs text-indigo-700">
                                    Setelah menekan tombol buat, sistem akan otomatis menghasilkan <strong>Tautan Unik (Share Token)</strong>. Anda bisa membagikan tautan tersebut ke teman Anda agar bisa mengetik bersama secara real-time!
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 border-t pt-4">
                        <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
                            Batal
                        </a>
                        <button 
                            type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        >
                            Buat Notepad
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>