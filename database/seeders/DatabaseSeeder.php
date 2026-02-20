<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penyakit;
use App\Models\Gejala;
use App\Models\Aturan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // DATA PENYAKIT
        // ======================

        $flu = Penyakit::create([
            'kode_penyakit' => 'P01',
            'nama_penyakit' => 'Flu',
            'solusi' => 'Istirahat cukup, minum air hangat, konsumsi vitamin C.'
        ]);

        $dbd = Penyakit::create([
            'kode_penyakit' => 'P02',
            'nama_penyakit' => 'Demam Berdarah',
            'solusi' => 'Segera ke rumah sakit, perbanyak cairan dan cek trombosit.'
        ]);

        $ispa = Penyakit::create([
            'kode_penyakit' => 'P03',
            'nama_penyakit' => 'ISPA',
            'solusi' => 'Hindari asap, istirahat cukup, dan konsultasi dokter.'
        ]);

        $maag = Penyakit::create([
            'kode_penyakit' => 'P04',
            'nama_penyakit' => 'Maag',
            'solusi' => 'Hindari makanan pedas/asam, makan teratur.'
        ]);

        // ======================
        // DATA GEJALA
        // ======================

        $demam = Gejala::create([
            'kode_gejala' => 'G01',
            'nama_gejala' => 'Demam'
        ]);

        $batuk = Gejala::create([
            'kode_gejala' => 'G02',
            'nama_gejala' => 'Batuk'
        ]);

        $pilek = Gejala::create([
            'kode_gejala' => 'G03',
            'nama_gejala' => 'Pilek'
        ]);

        $sakit_kepala = Gejala::create([
            'kode_gejala' => 'G04',
            'nama_gejala' => 'Sakit Kepala'
        ]);

        $nyeri_otot = Gejala::create([
            'kode_gejala' => 'G05',
            'nama_gejala' => 'Nyeri Otot'
        ]);

        $mual = Gejala::create([
            'kode_gejala' => 'G06',
            'nama_gejala' => 'Mual'
        ]);

        $nyeri_lambung = Gejala::create([
            'kode_gejala' => 'G07',
            'nama_gejala' => 'Nyeri Lambung'
        ]);

        $sesak = Gejala::create([
            'kode_gejala' => 'G08',
            'nama_gejala' => 'Sesak Nafas'
        ]);

        // ======================
        // DATA ATURAN
        // ======================

        // FLU
        Aturan::create(['penyakit_id' => $flu->id, 'gejala_id' => $demam->id]);
        Aturan::create(['penyakit_id' => $flu->id, 'gejala_id' => $batuk->id]);
        Aturan::create(['penyakit_id' => $flu->id, 'gejala_id' => $pilek->id]);
        Aturan::create(['penyakit_id' => $flu->id, 'gejala_id' => $sakit_kepala->id]);

        // DEMAM BERDARAH
        Aturan::create(['penyakit_id' => $dbd->id, 'gejala_id' => $demam->id]);
        Aturan::create(['penyakit_id' => $dbd->id, 'gejala_id' => $nyeri_otot->id]);
        Aturan::create(['penyakit_id' => $dbd->id, 'gejala_id' => $mual->id]);
        Aturan::create(['penyakit_id' => $dbd->id, 'gejala_id' => $sakit_kepala->id]);

        // ISPA
        Aturan::create(['penyakit_id' => $ispa->id, 'gejala_id' => $batuk->id]);
        Aturan::create(['penyakit_id' => $ispa->id, 'gejala_id' => $sesak->id]);
        Aturan::create(['penyakit_id' => $ispa->id, 'gejala_id' => $demam->id]);

        // MAAG
        Aturan::create(['penyakit_id' => $maag->id, 'gejala_id' => $mual->id]);
        Aturan::create(['penyakit_id' => $maag->id, 'gejala_id' => $nyeri_lambung->id]);
    }
}