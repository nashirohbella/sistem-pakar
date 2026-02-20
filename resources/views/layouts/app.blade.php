<!DOCTYPE html>
<html>
<head>
    <title>Health Diagnosis System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background: #f4f8fb; 
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background: linear-gradient(180deg, #0d6efd, #20c997);
            color: white;
            padding: 25px 20px;
        }

        .sidebar h4 {
            margin-bottom: 40px;
            font-weight: bold;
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
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
            border: none;
        }

        .gejala-card {
            border: none;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .gejala-card:hover {
            transform: translateY(-3px);
        }

        .radio-group label {
            display: block;
            margin-bottom: 6px;
            cursor: pointer;
        }

        .motivation {
            font-size: 14px;
            margin-top: 50px;
            opacity: 0.9;
        }

        .btn-primary {
            border-radius: 10px;
            padding: 10px 20px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">
            <h4>Health+</h4>

            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">
                🏠 Dashboard
            </a>

            <a href="{{ route('diagnosa.index') }}"
               class="{{ request()->is('diagnosa*') ? 'active' : '' }}">
                🩺 Diagnosa
            </a>

            <div class="motivation">
                💙 <br>
                “Kesehatan bukan segalanya,  
                tapi tanpa kesehatan, segalanya bukan apa-apa.”
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <div class="col-md-10 p-5">
            <div class="card card-dashboard p-4">
                @yield('content')
            </div>

            <div class="text-center mt-5 text-muted">
                © 2026 Health Diagnosis System | Powered by Laravel
            </div>
        </div>

    </div>
</div>

@yield('extra-script')

</body>
</html>