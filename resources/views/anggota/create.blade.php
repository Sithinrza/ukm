@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md">
    <h2 class="text-xl font-bold mb-4">Form Pendaftaran Anggota UKM</h2>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700">Mahasiswa Pendaftar (Hanya yang Resmi)</label>
            <select name="mahasiswa_id" class="w-full border p-2 rounded mt-1" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach($mahasiswas as $mhs)
                    <option value="{{ $mhs->id }}">{{ $mhs->nim }} - {{ $mhs->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Pilih UKM</label>
            <select name="ukm_id" class="w-full border p-2 rounded mt-1" required>
                <option value="">-- Pilih UKM --</option>
                @foreach($ukms as $ukm)
                    <option value="{{ $ukm->id }}">{{ $ukm->nama_ukm }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700">Tanggal Daftar</label>
            <input type="date" name="tanggal_daftar" class="w-full border p-2 rounded mt-1" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Daftarkan Anggota
        </button>
    </form>
</div>
@endsection
