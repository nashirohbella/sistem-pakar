<!DOCTYPE html>
<html>
<head>
    <title>Hasil Diagnosa - Health+</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        body {
            background: #f4f8fb;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #20c997);
            color: white;
            padding: 25px 20px;
        }

        .sidebar h4 {
            margin-bottom: 40px;
            font-weight: 700;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 18px;
            padding: 10px 12px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: rgba(255,255,255,0.2);
        }

        .sidebar .active {
            background: rgba(255,255,255,0.3);
            font-weight: bold;
        }

        .card-dashboard {
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.07);
            border: none;
            transition: 0.3s ease;
        }

        .card-dashboard:hover {
            transform: translateY(-6px);
        }

        .highlight {
            border-left: 6px solid #dc3545;
            background: #fff5f5;
        }

        .progress {
            background-color: #e9ecef;
            border-radius: 50px;
        }

        .progress-bar {
            border-radius: 50px;
            font-weight: 600;
        }

        .motivation {
            font-size: 14px;
            margin-top: 40px;
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4><i class="bi bi-heart-pulse-fill"></i> Health+</h4>

            <a href="{{ route('dashboard') }}" 
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="{{ route('diagnosa.index') }}" 
               class="{{ request()->routeIs('diagnosa.index') ? 'active' : '' }}">
                <i class="bi bi-clipboard-pulse"></i> Diagnosa
            </a>

            <a href="{{ route('edukasi.index') }}" 
               class="{{ request()->routeIs('edukasi.index') ? 'active' : '' }}">
                <i class="bi bi-book"></i> Edukasi
            </a>

            <div class="motivation">
                💙 <br>
                “Kesehatan bukan segalanya, tapi tanpa kesehatan, segalanya bukan apa apa”
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-4">

            <h3 class="mb-3 fw-bold animate__animated animate__fadeInDown">
                Hasil Analisis Kesehatan
            </h3>

            <div class="alert alert-secondary">
                ⚠️ Hasil ini merupakan prediksi awal berdasarkan gejala yang Anda pilih.
                Untuk diagnosis lebih akurat, silakan konsultasi dengan tenaga medis profesional.
            </div>

            @foreach($hasil as $index => $item)

                @php
                    $tingkat = $item['penyakit']->tingkat;
                    $warna = 'bg-success';

                    if($tingkat == 'Tinggi'){
                        $warna = 'bg-danger';
                    } elseif($tingkat == 'Sedang'){
                        $warna = 'bg-warning';
                    }
                @endphp

                <div class="card card-dashboard mb-4 p-4 animate__animated animate__fadeInUp {{ $index == 0 ? 'highlight' : '' }}">

                    @if($index == 0)
                        <span class="badge bg-danger mb-2">Kemungkinan Tertinggi</span>
                    @endif

                    <h5 class="fw-bold">
                        {{ $item['penyakit']->nama_penyakit }}
                    </h5>

                    <div class="progress my-3" style="height: 28px;">
                        <div class="progress-bar {{ $warna }} progress-animate"
                             data-width="{{ $item['persen'] }}%">
                            0%
                        </div>
                    </div>

                    <span class="badge {{ $warna }}">
                        Risiko {{ $tingkat }}
                    </span>

                    <p class="mt-3">
                        {{ $item['penyakit']->deskripsi }}
                    </p>

                    <div class="alert alert-info">
                        <strong>Saran Penanganan:</strong><br>
                        {{ $item['penyakit']->solusi }}
                    </div>

                </div>

            @endforeach

            <a href="{{ route('diagnosa.index') }}" class="btn btn-outline-secondary mt-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const bars = document.querySelectorAll(".progress-animate");

    bars.forEach(function(bar) {
        let width = bar.getAttribute("data-width");
        bar.style.width = "0%";

        setTimeout(() => {
            bar.style.transition = "width 1.5s ease";
            bar.style.width = width;
            bar.innerHTML = width;
        }, 300);
    });

});
</script>

</body>
</html>