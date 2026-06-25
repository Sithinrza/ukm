<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen UKM Poliban</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex">
    <aside class="w-64 bg-blue-900 min-h-screen text-white p-5 flex flex-col">

        <div>
            <h2 class="text-2xl font-bold mb-8">UKM Poliban</h2>
            <nav class="space-y-4">
                <a href="{{ route('dashboard') }}" class="block hover:bg-blue-700 p-2 rounded">Dashboard</a>

                <a href="{{ route('mahasiswa.index') }}" class="block hover:bg-blue-700 p-2 rounded">Data Mahasiswa</a>
                <a href="{{ route('ukm.index') }}" class="block hover:bg-blue-700 p-2 rounded">Data UKM</a>
                <a href="{{ route('anggota.index') }}" class="block hover:bg-blue-700 p-2 rounded">Anggota UKM</a>
            </nav>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto border-t border-blue-700 pt-4" onsubmit="return confirm('Apakah Anda yakin ingin logout dari aplikasi?');">
            @csrf
            <button type="submit" class="w-full text-left bg-red-500 hover:bg-red-600 text-white hover:text-white p-2 rounded transition">
                Logout
            </button>
        </form>

    </aside>

    <main class="flex-1 p-8">
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <strong class="font-bold">Oops! Ada yang salah:</strong>
                <ul class="mt-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
