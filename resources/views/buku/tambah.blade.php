<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($buku) ? 'Edit Buku' : 'Tambah Buku' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ isset($buku) ? route('update', $buku->id) : route('simpan') }}" method="POST" class="space-y-5">
                        @csrf

                        @if (isset($buku))
                            @method('PUT')
                        @endif

                        <!-- Judul -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Judul Buku :</label>
                            <input type="text" name="judul"
                                value="{{ old('judul', $buku->judul ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('judul')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pengarang -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pengarang :</label>
                            <input type="text" name="pengarang"
                                value="{{ old('pengarang', $buku->pengarang ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('pengarang')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Penerbit -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Penerbit :</label>
                            <input type="text" name="penerbit"
                                value="{{ old('penerbit', $buku->penerbit ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('penerbit')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tanggal -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Pinjam :</label>
                                <input type="date" name="tanggal_pinjam"
                                    value="{{ old('tanggal_pinjam', $buku->tanggal_pinjam ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">

                                @error('tanggal_pinjam')
                                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal Kembali :</label>
                                <input type="date" name="tanggal_kembali"
                                    value="{{ old('tanggal_kembali', $buku->tanggal_kembali ?? '') }}"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">

                                @error('tanggal_kembali')
                                    <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Action -->
                        <div class="flex justify-end gap-3 pt-4">
                            <a href="{{ url()->previous() }}"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">
                                Batal
                            </a>

                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                                {{ isset($buku) ? 'Update' : 'Simpan' }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
