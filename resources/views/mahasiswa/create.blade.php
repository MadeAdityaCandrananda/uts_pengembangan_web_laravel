@extends('layout.app')

@section('content')
    <div class="max-w-2xl mx-auto mt-8">
        <div class="bg-white shadow-lg rounded-2xl p-6 border border-gray-200">
            <h3 class="text-2xl font-semibold text-gray-700 mb-5 text-center">Tambah Mahasiswa</h3>

            <form method="POST" action="{{ route('mahasiswa.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" name="nama"
                        class="form-control border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 w-full"
                        placeholder="Masukkan nama mahasiswa" required>
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">NIM</label>
                    <input type="text" name="nim"
                        class="form-control border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 w-full"
                        placeholder="Masukkan NIM mahasiswa" required>
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Program Studi</label>
                    <input type="text" name="prodi"
                        class="form-control border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 w-full"
                        placeholder="Masukkan Program Studi" required>
                </div>

                <div>
                    <label class="block font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email"
                        class="form-control border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 w-full"
                        placeholder="Masukkan email mahasiswa" required>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <a href="{{ route('mahasiswa.index') }}"
                        class="btn btn-secondary bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-4 py-2 rounded-md transition">Kembali</a>
                    <button type="submit"
                        class="btn btn-success bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md transition">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection