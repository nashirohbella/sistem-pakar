<?php

namespace App\Http\Controllers;

use App\Models\Penyakit;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPenyakit = Penyakit::count();

        return view('dashboard', compact('totalPenyakit'));
    }
}