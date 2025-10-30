@extends('layout.app')

@section('content')
    <div class="container mt-5">
        <div class="text-center mb-4">
            <h2>Selamat Datang di Dashboard</h2>
            <p>Pilih menu di atas untuk melihat data Mahasiswa atau Dosen.</p>
        </div>

        <div class="row justify-content-center">
            <!-- Kartu Mahasiswa -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <h5 class="card-title text-primary">Total Mahasiswa</h5>
                        <h3 class="display-5 fw-bold">{{ $totalMahasiswa }}</h3>
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-primary mt-3">Lihat Data
                            Mahasiswa</a>
                    </div>
                </div>
            </div>

            <!-- Kartu Dosen -->
            <div class="col-md-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <h5 class="card-title text-success">Total Dosen</h5>
                        <h3 class="display-5 fw-bold">{{ $totalDosen }}</h3>
                        <a href="{{ route('dosen.index') }}" class="btn btn-outline-success mt-3">Lihat Data Dosen</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection