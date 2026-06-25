@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md">
    <h2 class="text-xl font-bold mb-4">Data Mahasiswa</h2>

<form action="{{ route('mahasiswa.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" placeholder="Cari Nama/NIM/Jurusan..." class="border p-2 rounded w-1/3" value="{{ request('search') }}">
        <button type="submit" class="bg-gray-200 px-4 py-2 rounded border">Cari</button>
    </form>

    <div class="flex justify-between items-center mb-4">
        <div class="flex gap-2">
            <a href="{{ route('mahasiswa.pdf') }}" class="bg-red-500 text-white px-4 py-2 rounded">Cetak PDF</a>
            <a href="{{ route('mahasiswa.excel') }}" class="bg-green-500 text-white px-4 py-2 rounded">Export Excel</a>
        </div>

        <a href="{{ route('mahasiswa.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah Mahasiswa</a>
    </div>



    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="p-2 border">NIM</th>
                <th class="p-2 border">Nama</th>
                <th class="p-2 border">Jurusan</th>
                <th class="p-2 border">Status Resmi</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($mahasiswas as $m)
            <tr class="border-b">
                <td class="p-2 border">{{ $m->nim }}</td>
                <td class="p-2 border">{{ $m->nama }}</td>
                <td class="p-2 border">{{ $m->jurusan }}</td>
                <td class="p-2 border">
                    <span class="px-2 py-1 text-sm rounded {{ $m->terdaftar_resmi ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' }}">
                        {{ $m->terdaftar_resmi ? 'Resmi' : 'Belum' }}
                    </span>
                </td>
                <td class="p-2 border flex gap-2">
                    <a href="{{ route('mahasiswa.edit', $m->id) }}" class="bg-yellow-400 px-3 py-1 rounded text-white text-sm">Edit</a>
                    <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus data?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="bg-red-500 px-3 py-1 rounded text-white text-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
