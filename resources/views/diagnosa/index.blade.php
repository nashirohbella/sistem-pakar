@extends('layouts.app')

@section('content')

<h3 class="mb-4 text-primary">
    Pilih Tingkat Gejala yang Anda Rasakan
</h3>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form action="{{ route('diagnosa.proses') }}" method="POST">
    @csrf

    <div class="row">
        @foreach($gejalas as $gejala)
        <div class="col-md-6">
            <div class="gejala-card">
                <strong>
                    {{ $gejala->kode_gejala }} - {{ $gejala->nama_gejala }}
                </strong>

                <div class="mt-3 radio-group">
                    <label>
                        <input type="radio"
                               name="gejala[{{ $gejala->id }}]"
                               value="0"
                               checked>
                        Tidak Ada
                    </label>

                    <label>
                        <input type="radio"
                               name="gejala[{{ $gejala->id }}]"
                               value="0.3">
                        Ringan
                    </label>

                    <label>
                        <input type="radio"
                               name="gejala[{{ $gejala->id }}]"
                               value="0.6">
                        Sedang
                    </label>

                    <label>
                        <input type="radio"
                               name="gejala[{{ $gejala->id }}]"
                               value="0.9">
                        Berat
                    </label>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <button class="btn btn-primary mt-3">
        🔍 Diagnosa Sekarang
    </button>
</form>

@endsection