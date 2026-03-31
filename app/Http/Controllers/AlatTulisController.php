<?php

namespace App\Http\Controllers;

use App\Models\AlatTulis;
use Illuminate\Http\Request;

class AlatTulisController extends Controller
{
    public function index()
    {
        $alatTulis = AlatTulis::all();
        return view('alat_tulis.index', compact('alatTulis'));
    }

    public function create()
    {
        return view('alat_tulis.form');
    }

    public function store(Request $request)
    {
        AlatTulis::create($request->all());
        return redirect()->route('alat_tulis.index');
    }

    public function edit($id)
    {
        $alatTulis = AlatTulis::findOrFail($id);
        return view('alat_tulis.form', compact('alatTulis'));
    }

    public function update(Request $request, $id)
    {
        $alatTulis = AlatTulis::findOrFail($id);
        $alatTulis->update($request->all());
        return redirect()->route('alat_tulis.index')->with('success', 'Data alat tulis berhasil diupdate!');
    }

    public function destroy($id)
    {
        AlatTulis::destroy($id);
        return redirect()->route('alat_tulis.index')->with('success', 'Data alat tulis berhasil dihapus!');
    }
}
