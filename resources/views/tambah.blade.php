<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            {{ isset($buku) ? 'Edit Buku' : 'Tambah Buku' }}
        </h2>
    </x-slot>

    <div>
        <form action="{{ isset($buku) ? route('update', $buku->id) : route('simpan') }}" method="POST">
            @csrf
            
            @if(isset($buku))
                @method('PUT')
            @endif

            <label>Judul:</label>
            <input type="text" name="judul" value="{{ $buku->judul ?? '' }}">

            <label>Pengarang:</label>
            <input type="text" name="pengarang" value="{{ $buku->pengarang ?? '' }}">

            <label>Penerbit:</label>
            <input type="text" name="penerbit" value="{{ $buku->penerbit ?? '' }}">

            <label>Tanggal Pinjam:</label>
            <input type="date" name="tanggal_pinjam" value="{{ $buku->tanggal_pinjam ?? '' }}">

            <label>Tanggal Kembali:</label>
            <input type="date" name="tanggal_kembali" value="{{ $buku->tanggal_kembali ?? '' }}">

            <button type="submit">
                {{ isset($buku) ? 'Update Data' : 'Simpan Data' }}
            </button>
        </form>
    </div>
</x-app-layout>