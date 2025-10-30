@extends('layout.app')

@section('content')
    <div class="container mx-auto p-6">
        <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-2xl border border-gray-200 p-6">

            {{-- Judul --}}
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-1">📚 Detail Dosen</h2>
                <p class="text-gray-500 text-sm">Informasi lengkap tentang dosen terdaftar.</p>
            </div>

            {{-- Foto Profil --}}
            <div class="flex justify-center mb-4">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($dosen->nama) }}&background=random&color=fff&size=180"
                    alt="Foto Profil {{ $dosen->nama }}" class="rounded-full shadow-md border-4 border-gray-100">
            </div>

            {{-- Nama --}}
            <h3 class="text-center text-xl font-semibold text-gray-800 mb-4">{{ $dosen->nama }}</h3>

            {{-- Detail --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-gray-700">
                <div class="flex flex-col">
                    <span class="font-semibold">NIP</span>
                    <span class="bg-gray-50 p-2 rounded-lg border">{{ $dosen->nip }}</span>
                </div>

                <div class="flex flex-col">
                    <span class="font-semibold">Bidang Keahlian</span>
                    <span class="bg-gray-50 p-2 rounded-lg border">{{ $dosen->bidang_keahlian }}</span>
                </div>

                <div class="flex flex-col sm:col-span-2">
                    <span class="font-semibold">Email</span>
                    <span class="bg-gray-50 p-2 rounded-lg border">{{ $dosen->email }}</span>
                </div>

                <div class="flex flex-col sm:col-span-2">
                    <span class="font-semibold">Tanggal Dibuat</span>
                    <span class="bg-gray-50 p-2 rounded-lg border">
                        {{ $dosen->created_at->format('d M Y, H:i') }}
                    </span>
                </div>
            </div>

            {{-- Tombol Kembali --}}
            <div class="text-center mt-6">
                <a href="{{ route('dosen.index') }}"
                    class="px-5 py-2.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    ← Kembali ke Data Dosen
                </a>
            </div>
        </div>
    </div>
@endsection