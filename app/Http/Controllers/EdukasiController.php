<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;

class EdukasiController extends Controller
{
    public function index()
    {
        $penyakits = Penyakit::all();
        return view('edukasi.index', compact('penyakits'));
    }
}