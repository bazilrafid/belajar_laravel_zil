<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\buku;


class crud_buku extends Controller
{
    public function index()
    {
        $buku = buku::all();
        // dd($buku->toArray());
        return view('dashboard', compact('buku'));
    }

    public function create()
    {
        return view('tambah'); // Nama file view kamu tadi
    }

    public function store(Request $request)
    {
        buku::create($request->all());
        return redirect()->route('dashboard')->with('success', 'Data buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $buku = buku::findOrFail($id); // Cari data buku berdasarkan ID
        return view('tambah', compact('buku')); // Kirim data ke view yang sama
    }

    public function update(Request $request, $id)
    {
        $buku = buku::findOrFail($id);
        $buku->update($request->all()); // Update data
        return redirect()->route('dashboard')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id){
        buku::destroy($id);
        return redirect()->route('dashboard')->with('success', 'Data berhasil diupdate!');
    }
}
