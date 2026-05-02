<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem OCR Santri</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .active-menu {
            background: linear-gradient(to right, #6366f1, #8b5cf6);
        }
    </style>
</head>

<body class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white font-sans">

<div class="flex min-h-screen">

    <!-- ================= SIDEBAR ================= -->
    <aside id="sidebar"
        class="w-64 bg-gray-950 border-r border-gray-800 fixed md:static z-40 h-full md:h-auto transform -translate-x-full md:translate-x-0 transition duration-300 flex flex-col">

        <!-- LOGO -->
        <div class="flex items-center gap-3 px-6 py-6 border-b border-gray-800">
            <img src="/images/logo.png"
                 onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135755.png'"
                 class="w-12 h-12 rounded-full bg-white p-1 shadow-lg">

            <div>
                <h1 class="font-bold text-lg">OCR Santri</h1>
                <p class="text-xs text-gray-400">Al Hasyimiyah</p>
            </div>
        </div>

        <!-- MENU -->
        <nav class="flex-1 px-4 py-6 space-y-2 text-sm">

            <a href="/dashboard"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600 transition {{ request()->is('dashboard') ? 'active-menu' : '' }}">
               📊 Dashboard
            </a>

            <a href="/santri"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600 transition {{ request()->is('santri') ? 'active-menu' : '' }}">
               👤 Data Santri
            </a>

            <a href="/santri/create"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600 transition {{ request()->is('santri/create') ? 'active-menu' : '' }}">
               ➕ Input Data
            </a>

            <a href="/berkas"
               class="block px-4 py-2 rounded-lg hover:bg-indigo-600 transition {{ request()->is('berkas') ? 'active-menu' : '' }}">
               📂 Riwayat OCR
            </a>

        </nav>

        <!-- FOOTER -->
        <div class="p-4 text-xs text-gray-500 border-t border-gray-800">
            © {{ date('Y') }} OCR Santri System
        </div>

    </aside>

    <!-- ================= MAIN ================= -->
    <div class="flex-1 flex flex-col">

        <!-- ================= NAVBAR ================= -->
        <header class="bg-gray-950 border-b border-gray-800 px-6 py-4 flex justify-between items-center">

            <!-- LEFT -->
            <div class="flex items-center gap-3">

                <!-- TOGGLE MOBILE -->
                <button onclick="toggleSidebar()" class="md:hidden text-xl">
                    ☰
                </button>

                <img src="/images/logo.png"
                     onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135755.png'"
                     class="w-10 h-10 rounded-full bg-white p-1 shadow">

                <div>
                    <h1 class="font-bold text-sm">Sistem OCR Santri</h1>
                    <p class="text-xs text-gray-400">PPIQ Al Hasyimiyah</p>
                </div>

            </div>

            <!-- RIGHT -->
            <div class="flex items-center gap-4">

                <div class="text-xs text-green-400 flex items-center gap-1">
                    ● Online
                </div>

                <div class="text-xs text-gray-400">
                    {{ date('d M Y') }}
                </div>

            </div>

        </header>

        <!-- ================= CONTENT ================= -->
        <main class="flex-1 p-6">

            <!-- ALERT -->
            @if(session('success'))
                <div class="mb-4 p-4 rounded-xl bg-green-600 text-sm shadow-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- CONTENT -->
            <div class="animate-fade">
                @yield('content')
            </div>

        </main>

    </div>

</div>

<!-- ================= SCRIPT ================= -->
<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('-translate-x-full');
}
</script>

<!-- ================= ANIMATION ================= -->
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade {
    animation: fadeIn 0.4s ease;
}
</style>

</body>
</html>