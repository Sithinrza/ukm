@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow-md">
    <h2 class="text-xl font-bold mb-4">Data UKM Poliban</h2>


 <form action="{{ route('ukm.index') }}" method="GET" class="mb-4 flex gap-2">
        <input type="text" name="search" placeholder="Cari Nama UKM..." class="border p-2 rounded w-1/3" value="{{ request('search') }}">
        <button type="submit" class="bg-gray-200 px-4 py-2 rounded border">Cari</button>
    </form>

    <div class="flex justify-between items-center mb-4">
        <div class="flex gap-2">
        <a href="{{ route('ukm.pdf') }}" class="bg-red-500 text-white px-4 py-2 rounded">Cetak PDF</a>
        <a href="{{ route('ukm.excel') }}" class="bg-green-500 text-white px-4 py-2 rounded">Export Excel</a>
        </div>

        <a href="{{ route('ukm.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah UKM</a>
    </div>



    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 border-b">
                <th class="p-2 border w-1/4">Nama UKM</th>
                <th class="p-2 border">Deskripsi</th>
                <th class="p-2 border w-1/4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ukms as $u)
            <tr class="border-b">
                <td class="p-2 border">{{ $u->nama_ukm }}</td>
                <td class="p-2 border">{{ $u->deskripsi }}</td>
                <td class="p-2 border flex gap-2">
                    <a href="{{ route('ukm.edit', $u->id) }}" class="bg-yellow-400 px-3 py-1 rounded text-white text-sm">Edit</a>
                    <form action="{{ route('ukm.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus UKM?');">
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
