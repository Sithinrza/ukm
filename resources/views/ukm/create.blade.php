@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-lg">
    <h2 class="text-xl font-bold mb-4">Halaman Tambah UKM</h2>

    <form action="{{ route('ukm.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700">Nama UKM</label>
            <input type="text" name="nama_ukm" class="w-full border p-2 rounded mt-1" required>
            @error('nama_ukm')
                <p class="text-red-500 text-sm mt-1">Nama UKM ini sudah terdaftar!</p>
            @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full border p-2 rounded mt-1"></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan UKM</button>
        <a href="{{ route('ukm.index') }}" class="ml-2 bg-gray-400 text-white px-4 py-2 rounded">Batal</a>
    </form>
</div>
@endsection
