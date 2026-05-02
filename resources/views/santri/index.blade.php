<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Santri</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-100">

    <!-- NAVBAR -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-blue-600">📘 OCR Santri</h1>
            <span class="text-gray-600">Dashboard</span>
        </div>
    </nav>

    <!-- MAIN -->
    <div class="max-w-7xl mx-auto mt-10 px-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Data Santri</h2>
                <p class="text-gray-500">Kelola data santri dengan mudah</p>
            </div>

            <a href="/santri/create" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                + Tambah Data
            </a>
        </div>

        <!-- SEARCH -->
        <div class="mb-6">
            <input type="text" placeholder="🔍 Cari santri..." class="w-full px-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>

        <!-- CARD -->
        <div class="bg-white rounded-xl shadow p-6">

            <!-- TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100 text-gray-600 text-sm uppercase">
                            <th class="p-3">Nama</th>
                            <th class="p-3">NIUP</th>
                            <th class="p-3">Tempat Lahir</th>
                            <th class="p-3">Tanggal Lahir</th>
                            <th class="p-3">Alamat</th>
                            <th class="p-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">

                        @forelse ($santri as $s)
                        <tr class="border-b hover:bg-gray-50 transition">

                            <td class="p-3 font-medium">{{ $s->nama }}</td>
                            <td class="p-3">{{ $s->niup }}</td>
                            <td class="p-3">{{ $s->tempat_lahir }}</td>
                            <td class="p-3">{{ $s->tanggal_lahir }}</td>
                            <td class="p-3">{{ $s->alamat }}</td>

                            <td class="p-3 text-center space-x-2">

                                <!-- EDIT -->
                                <a href="/santri/{{ $s->id }}/edit"
                                   class="bg-yellow-400 text-white px-3 py-1 rounded-md hover:bg-yellow-500 text-sm">
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form action="/santri/{{ $s->id }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus data ini?')"
                                            class="bg-red-500 text-white px-3 py-1 rounded-md hover:bg-red-600 text-sm">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center p-6 text-gray-400">
                                Tidak ada data 😢
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        <!-- FOOTER -->
        <div class="mt-10 text-center text-gray-400 text-sm">
            © 2026 OCR Santri System | Selamat Datang🚀
        </div>

    </div>

</body>
</html>