@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
    <p class="text-gray-600 mb-6">Ini adalah halaman dashboard Sistem Manajemen Anggota UKM (Unit Kegiatan Mahasiswa) Poliban.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Card Panduan 1 -->
        <div class="bg-blue-50 border border-blue-200 p-5 rounded-lg">
            <h3 class="font-bold text-blue-800 text-lg mb-2">1. Kelola Mahasiswa</h3>
            <p class="text-sm text-gray-700">Pastikan data mahasiswa terdaftar resmi (dicentang) sebelum mendaftar ke UKM.</p>
        </div>

        <!-- Card Panduan 2 -->
        <div class="bg-green-50 border border-green-200 p-5 rounded-lg">
            <h3 class="font-bold text-green-800 text-lg mb-2">2. Data UKM</h3>
            <p class="text-sm text-gray-700">Tambahkan daftar Unit Kegiatan Mahasiswa yang aktif beserta deskripsinya.</p>
        </div>

        <!-- Card Panduan 3 -->
        <div class="bg-purple-50 border border-purple-200 p-5 rounded-lg">
            <h3 class="font-bold text-purple-800 text-lg mb-2">3. Pendaftaran</h3>
            <p class="text-sm text-gray-700">Gunakan menu pendaftaran untuk mendaftarkan mahasiswa ke dalam satu UKM.</p>
        </div>
    </div>
</div>
@endsection
