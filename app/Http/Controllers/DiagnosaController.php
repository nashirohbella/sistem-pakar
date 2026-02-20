<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gejala;
use App\Models\Penyakit;
use App\Models\Aturan;

class DiagnosaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::all();
        return view('diagnosa.index', compact('gejalas'));
    }

    public function proses(Request $request)
    {
        if (!$request->has('gejala')) {
            return back()->with('error', 'Pilih minimal satu gejala.');
        }

        $inputGejala = $request->gejala; // id => bobot
        $hasil = [];
        $totalBobotUser = 0; // total bobot yg dipilih (selain 0)

        foreach ($inputGejala as $gejalaId => $bobotUser) {

            // ❌ Lewati jika "Tidak Ada" (nilai 0)
            if ($bobotUser == 0) {
                continue;
            }

            $totalBobotUser += $bobotUser;

            // Ambil aturan berdasarkan gejala
            $aturan = Aturan::where('gejala_id', $gejalaId)->get();

            foreach ($aturan as $rule) {

                if (!isset($hasil[$rule->penyakit_id])) {
                    $hasil[$rule->penyakit_id] = 0;
                }

                // Tambahkan bobot user
                $hasil[$rule->penyakit_id] += $bobotUser;
            }
        }

        if (empty($hasil)) {
            return back()->with('error', 'Tidak ditemukan penyakit yang cocok.');
        }

        arsort($hasil);

        $final = [];

        foreach ($hasil as $penyakitId => $nilai) {

            $penyakit = Penyakit::find($penyakitId);

            // ✅ Hitung persen berdasarkan total bobot yang dipilih
            $persen = ($totalBobotUser > 0)
                ? ($nilai / $totalBobotUser) * 100
                : 0;

            $final[] = [
                'penyakit' => $penyakit,
                'persen' => round($persen)
            ];
        }

        return view('diagnosa.hasil', ['hasil' => $final]);
    }
}