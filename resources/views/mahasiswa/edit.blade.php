@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-lg">
    <h2 class="text-xl font-bold mb-4">Halaman Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700">NIM</label>
            <input type="text" name="nim" class="w-full border p-2 rounded mt-1" value="{{ $mahasiswa->nim }}" required>
        @error('nim')
                <p class="text-red-500 text-sm mt-1">NIM ini sudah terdaftar!</p>
            @enderror
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Nama</label>
            <input type="text" name="nama" class="w-full border p-2 rounded mt-1" value="{{ $mahasiswa->nama }}" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Jurusan</label>
            <input type="text" name="jurusan" class="w-full border p-2 rounded mt-1" value="{{ $mahasiswa->jurusan }}" required>
        </div>
        <div class="mb-4 flex items-center">
            <input type="checkbox" name="terdaftar_resmi" id="resmi" value="1" class="mr-2 h-4 w-4" {{ $mahasiswa->terdaftar_resmi ? 'checked' : '' }}>
            <label for="resmi" class="text-gray-700">Terdaftar Resmi</label>
        </div>
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update Data</button>
        <a href="{{ route('mahasiswa.index') }}" class="ml-2 bg-gray-400 text-white px-4 py-2 rounded">Batal</a>
    </form>
</div>
@endsection
