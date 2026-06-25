@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md">
    <h2 class="text-xl font-bold mb-4">Daftar Anggota UKM Poliban</h2>

    <form action="{{ route('anggota.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" placeholder="Cari Nama/NIM..." class="border p-2 rounded w-1/3" value="{{ request('search') }}">
        <button type="submit" class="bg-gray-200 px-4 py-2 rounded">Cari</button>
    </form>

   <div class="flex justify-between items-center mb-4">
        <div class="flex gap-2">
            <a href="{{ route('anggota.pdf') }}" class="bg-red-500 text-white px-4 py-2 rounded">Cetak PDF</a>
            <a href="{{ route('anggota.excel') }}" class="bg-green-500 text-white px-4 py-2 rounded">Export Excel</a>
        </div>

        <a href="{{ route('anggota.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Anggota</a>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="p-2 border">No</th>
                <th class="p-2 border">NIM</th>
                <th class="p-2 border">Nama Mahasiswa</th>
                <th class="p-2 border">UKM</th>
                <th class="p-2 border">Tgl Daftar</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($anggota as $item)
            <tr class="border-b">
                <td class="p-2 border">{{ $loop->iteration }}</td>
                <td class="p-2 border">{{ $item->mahasiswa->nim }}</td>
                <td class="p-2 border">{{ $item->mahasiswa->nama }}</td>
                <td class="p-2 border">{{ $item->ukm->nama_ukm }}</td>
                <td class="p-2 border">{{ \Carbon\Carbon::parse($item->tanggal_daftar)->format('d-m-Y') }}</td>                <td class="p-2 border flex gap-2">
                   <td class="p-2 border flex gap-2">
                        <a href="{{ route('anggota.edit', $item->id) }}" class="bg-yellow-400 px-3 py-1 rounded text-white text-sm">Edit</a>
                        <form action="{{ route('anggota.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus Anggota UKM?');">
                            @csrf @method('DELETE')
                            <button type="submit" class="bg-red-500 px-3 py-1 rounded text-white text-sm">Hapus</button>
                        </form>
                    </td>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
