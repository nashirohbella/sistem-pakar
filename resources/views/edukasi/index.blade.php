<!DOCTYPE html>
<html>
<head>
    <title>Edukasi Penyakit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f8fb;">

<div class="container mt-4">

    <h3 class="mb-4 fw-bold">Edukasi Penyakit</h3>

    @foreach($penyakits as $penyakit)
        <div class="card shadow mb-4 p-4" style="border-radius:15px;">
            <h5 class="fw-bold">{{ $penyakit->nama_penyakit }}</h5>

            <span class="badge 
                @if($penyakit->tingkat == 'Tinggi') bg-danger
                @elseif($penyakit->tingkat == 'Sedang') bg-warning
                @else bg-success
                @endif">
                Risiko {{ $penyakit->tingkat }}
            </span>

            <p class="mt-3">{{ $penyakit->deskripsi }}</p>

            <div class="alert alert-info">
                <strong>Pencegahan / Solusi:</strong><br>
                {{ $penyakit->solusi }}
            </div>
        </div>
    @endforeach

</div>

</body>
</html>