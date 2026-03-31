<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($alatTulis) ? 'Edit Alat Tulis' : 'Tambah Alat Tulis' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ isset($alatTulis) ? route('alat_tulis.update', $alatTulis->id) : route('alat_tulis.store') }}" method="POST" class="space-y-5">
                        @csrf

                        @if (isset($alatTulis))
                            @method('PUT')
                        @endif

                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Alat Tulis :</label>
                            <input type="text" name="nama"
                                value="{{ old('nama', $alatTulis->nama ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('nama')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Merk -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk / Brand :</label>
                            <input type="text" name="merk"
                                value="{{ old('merk', $alatTulis->merk ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('merk')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga (Rp) :</label>
                            <input type="number" name="harga"
                                value="{{ old('harga', $alatTulis->harga ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('harga')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stok :</label>
                            <input type="number" name="stock"
                                value="{{ old('stock', $alatTulis->stock ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('stock')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Action -->
                        <div class="flex justify-end gap-3 pt-4">
                            <a href="{{ url()->previous() }}"
                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">
                                Batal
                            </a>

                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                                {{ isset($alatTulis) ? 'Update' : 'Simpan' }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
