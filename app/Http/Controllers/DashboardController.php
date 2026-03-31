<?php

namespace App\Http\Controllers;

use App\Models\AlatTulis;
use App\Models\buku;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalalatTulis = AlatTulis::count();
        $totalbuku = buku::count();

        return view('dashboard', compact('totalalatTulis', 'totalbuku'));
    }
}
