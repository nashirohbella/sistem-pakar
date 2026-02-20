<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Health+</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4><i class="bi bi-heart-pulse-fill"></i> Health+</h4>

            <a href="{{ route('dashboard') }}" class="active">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <a href="{{ route('diagnosa.index') }}">
                <i class="bi bi-clipboard-pulse"></i> Diagnosa
            </a>

            <a href="{{ route('edukasi.index') }}">
                <i class="bi bi-book"></i> Edukasi
            </a>
        </div>

        <!-- CONTENT -->
        <div class="col-md-10 p-4">

            <h3 class="fw-bold mb-4">Dashboard</h3>

            <div class="row">

                <div class="col-md-4">
                    <div class="card card-dashboard p-4">
                        <h6>Total Penyakit</h6>
                        <h2 class="fw-bold text-primary">
                            {{ $totalPenyakit }}
                        </h2>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card card-dashboard p-4">
                        <h6>Menu Diagnosa</h6>
                        <p>Lakukan analisis kesehatan berdasarkan gejala.</p>
                        <a href="{{ route('diagnosa.index') }}" class="btn btn-primary btn-sm">
                            Mulai Diagnosa
                        </a>
                    </div>
                </div>

            </div>

        </div>

    </div>
</div>

</body>
</html>