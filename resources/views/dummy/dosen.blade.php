@extends('layout.app')

@section('content')
    <div class="container mt-4">
        <h2>Data Dosen (Dummy)</h2>
        <p class="text-muted">Data ini dihasilkan otomatis menggunakan Faker, tidak disimpan di database.</p>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>NIDN</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Jabatan</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $index => $dsn)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $dsn['nidn'] }}</td>
                        <td>{{ $dsn['nama'] }}</td>
                        <td>{{ $dsn['email'] }}</td>
                        <td>{{ $dsn['jabatan'] }}</td>
                        <td>{{ $dsn['alamat'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection