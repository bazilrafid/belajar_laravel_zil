<x-app-layout>
    <x-slot name="header">
    <div>    
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
        <a href="{{ route('simpan') }}">Tambah</a>
    </div>
    </x-slot>

    <div>
    <table align="center">
        <thead></thead>
            <tr>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $b)
            <tr>
                <td>{{ $b->judul }}</td>
                <td>{{ $b->pengarang }}</td>
                <td>{{ $b->penerbit }}</td>
                <td>{{ $b->tanggal_pinjam }}</td>
                <td>{{ $b->tanggal_kembali }}</td>
                <td><a href="{{ route('edit', $b->id) }}">Edit</a>
                    <a href="{{ route('delete', $b->id) }}">Delete</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</x-app-layout>
