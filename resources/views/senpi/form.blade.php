<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ isset($senpi) ? 'Edit Senjata Api' : 'Tambah Senjata Api' }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <form action="{{ isset($senpi) ? route('senpi.update', $senpi->id) : route('senpi.store') }}"
                        method="POST" class="space-y-5">
                        @csrf

                        @if (isset($senpi))
                            @method('PUT')
                        @endif

                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Senjata Api :</label>
                            <input type="text" name="nama" value="{{ old('nama', $senpi->nama ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('nama')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Merk -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk / Brand :</label>
                            <input type="text" name="merk" value="{{ old('merk', $senpi->merk ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('merk')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga (Rp) :</label>
                            <input type="number" name="harga" value="{{ old('harga', $senpi->harga ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('harga')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Stock -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Stock :</label>
                            <input type="number" name="stock" value="{{ old('stock', $senpi->stock ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('stock')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kaliber -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kaliber :</label>
                            <input type="text" name="kaliber" value="{{ old('kaliber', $senpi->kaliber ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('kaliber')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jenis -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis :</label>

                            <select name="jenis"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                                <option value="">Pilih Jenis</option>

                                <option value="Pistol"
                                    {{ old('jenis', $senpi->jenis ?? '') == 'Pistol' ? 'selected' : '' }}>
                                    Pistol
                                </option>

                                <option value="Senapan"
                                    {{ old('jenis', $senpi->jenis ?? '') == 'Senapan' ? 'selected' : '' }}>
                                    Senapan
                                </option>

                                <option value="Shotgun"
                                    {{ old('jenis', $senpi->jenis ?? '') == 'Shotgun' ? 'selected' : '' }}>
                                    Shotgun
                                </option>

                            </select>

                            @error('jenis')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Asal -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Asal :</label>
                            <input type="text" name="asal" value="{{ old('asal', $senpi->asal ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('asal')
                                <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Peluru -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah Peluru :</label>
                            <input type="number" name="jumlahPeluru"
                                value="{{ old('jumlahPeluru', $senpi->jumlahPeluru ?? '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>

                            @error('jumlahPeluru')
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
                                {{ isset($senpi) ? 'Update' : 'Simpan' }}
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
