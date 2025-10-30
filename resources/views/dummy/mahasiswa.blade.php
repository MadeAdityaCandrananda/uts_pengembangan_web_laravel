@extends('layout.app')

@section('content')
    <div class="container mt-4">
        <h2>Data Mahasiswa (Dummy)</h2>
        <p class="text-muted">Data ini dihasilkan otomatis menggunakan Faker, tidak disimpan di database.</p>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Prodi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $index => $mhs)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $mhs['nim'] }}</td>
                        <td>{{ $mhs['nama'] }}</td>
                        <td>{{ $mhs['email'] }}</td>
                        <td>{{ $mhs['alamat'] }}</td>
                        <td>{{ $mhs['prodi'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection