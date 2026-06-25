@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-lg">
    <h2 class="text-xl font-bold mb-4">Halaman Edit UKM</h2>

    <form action="{{ route('ukm.update', $ukm->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label class="block text-gray-700">Nama UKM</label>
            <input type="text" name="nama_ukm" class="w-full border p-2 rounded mt-1" value="{{ $ukm->nama_ukm }}" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full border p-2 rounded mt-1">{{ $ukm->deskripsi }}</textarea>
        </div>
        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update UKM</button>
        <a href="{{ route('ukm.index') }}" class="ml-2 bg-gray-400 text-white px-4 py-2 rounded">Batal</a>
    </form>
</div>
@endsection
