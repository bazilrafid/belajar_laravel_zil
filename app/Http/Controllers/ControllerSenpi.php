<?php

namespace App\Http\Controllers;

use App\Models\SenjataApi;
use Illuminate\Http\Request;

class ControllerSenpi extends Controller
{
    public function index()
    {
        $senpi = SenjataApi::all();

        return view('senpi.index', compact('senpi'));
    }

    public function create()
    {
        return view('senpi.form');
    }

    public function store(Request $request)
    {
        SenjataApi::create($request->all());
        return redirect()->route('senpi.index');
    }

    public function edit($id)
    {
        $senpi = SenjataApi::findOrFail($id);
        return view('senpi.form', compact('senpi'));
    }

    public function update(Request $request, $id)
    {
        $senpi = SenjataApi::findOrFail($id);
        $senpi->update($request->all());
        return redirect()->route('senpi.index');
    }

    public function destroy($id){
        SenjataApi::destroy($id);
        return redirect()->route('senpi.index');
    }
}
