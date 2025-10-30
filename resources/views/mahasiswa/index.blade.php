@extends('layout.app')

@section('content')
    <div class="container mx-auto p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">📚 Data Mahasiswa</h2>
            <a href="{{ route('mahasiswa.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                + Tambah Mahasiswa
            </a>
        </div>

        {{-- Form Pencarian --}}
        <form method="GET" action="{{ route('mahasiswa.index') }}" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}"
                class="form-control flex-grow rounded-lg border-gray-300 focus:ring-2 focus:ring-blue-400"
                placeholder="🔍 Cari Mahasiswa...">
            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                Cari
            </button>
        </form>

        {{-- Tabel Data --}}
        <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
            <table class="table table-hover w-full">
                <thead class="bg-gray-800 text-white text-center">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Prodi</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    @foreach ($mahasiswas as $m)
                        <tr class="hover:bg-gray-50">
                            <td class="text-center p-3 font-medium">{{ $mahasiswas->firstItem() + $loop->index }}</td>

                            {{-- Nama + ikon hapus nempel --}}
                            <td class="p-3">
                                <div class="flex items-center justify-between">
                                    <span>{{ $m->nama }}</span>
                                    <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus {{ $m->nama }}?')" class="inline ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700" title="Hapus">
                                            <i class="bi bi-trash3-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                            <td class="p-3 text-center">{{ $m->nim }}</td>
                            <td class="p-3 text-center">{{ $m->prodi }}</td>
                            <td class="p-3 text-center">{{ $m->email }}</td>
                            <td class="text-center p-3">
                                <a href="{{ route('mahasiswa.show', $m->id) }}"
                                    class="text-blue-600 hover:text-blue-800 font-medium">
                                    Detail
                                </a> |
                                <a href="{{ route('mahasiswa.edit', $m->id) }}"
                                    class="text-yellow-600 hover:text-yellow-800 font-medium">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination Sederhana (satu kotak saja) --}}
        <div class="mt-6 flex justify-center">
            <div class="inline-flex items-center bg-gray-100 border rounded-lg px-4 py-2 shadow-sm text-gray-700">
                <span class="mr-3">
                    Halaman {{ $mahasiswas->currentPage() }} dari {{ $mahasiswas->lastPage() }}
                </span>

                {{-- Tombol navigasi kecil --}}
                @if ($mahasiswas->onFirstPage())
                    <span class="text-gray-400 mx-1"><i class="bi bi-chevron-left"></i></span>
                @else
                    <a href="{{ $mahasiswas->previousPageUrl() }}" class="text-blue-500 hover:text-blue-700 mx-1">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                @endif

                @if ($mahasiswas->hasMorePages())
                    <a href="{{ $mahasiswas->nextPageUrl() }}" class="text-blue-500 hover:text-blue-700 mx-1">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @else
                    <span class="text-gray-400 mx-1"><i class="bi bi-chevron-right"></i></span>
                @endif
            </div>
        </div>
    </div>
@endsection