@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-lg">
    <h2 class="text-xl font-bold mb-4">Halaman Edit Anggota UKM</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700">Mahasiswa Pendaftar</label>
            <select name="mahasiswa_id" class="w-full border p-2 rounded mt-1" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach($mahasiswas as $mhs)
                    <option value="{{ $mhs->id }}" {{ $anggota->mahasiswa_id == $mhs->id ? 'selected' : '' }}>
                        {{ $mhs->nim }} - {{ $mhs->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Pilih UKM</label>
            <select name="ukm_id" class="w-full border p-2 rounded mt-1" required>
                <option value="">-- Pilih UKM --</option>
                @foreach($ukms as $ukm)
                    <option value="{{ $ukm->id }}" {{ $anggota->ukm_id == $ukm->id ? 'selected' : '' }}>
                        {{ $ukm->nama_ukm }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Tanggal Daftar</label>
            <input type="date" name="tanggal_daftar" class="w-full border p-2 rounded mt-1" value="{{ $anggota->tanggal_daftar->format('Y-m-d') }}" required>
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">
            Update Anggota
        </button>
        <a href="{{ route('anggota.index') }}" class="ml-2 bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
            Batal
        </a>
    </form>
</div>
@endsection
