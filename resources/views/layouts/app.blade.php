<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts - Menggunakan Inter agar lebih modern -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            body { font-family: 'Inter', sans-serif; }
            .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        </style>
    </head>
    <body class="bg-gray-50 antialiased">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- SCRIPT GLOBAL UNTUK SIDEBAR (Diletakkan di sini agar bisa dipakai semua halaman) -->
        <script>
            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar');
                if (sidebar) {
                    // Membuka/Menutup sidebar di tampilan Mobile
                    sidebar.classList.toggle('-translate-x-full');
                }
            }

            // Opsional: Fungsi untuk mengecilkan sidebar di tampilan Desktop
            function toggleCollapse() {
                const sidebar = document.getElementById('sidebar');
                const content = document.getElementById('mainContent');
                const texts = document.querySelectorAll('.menu-text');

                if (sidebar && sidebar.classList.contains('md:w-64')) {
                    sidebar.classList.replace('md:w-64', 'md:w-20');
                    if(content) content.classList.replace('md:ml-64', 'md:ml-20');
                    texts.forEach(el => el.classList.add('hidden'));
                } else if(sidebar) {
                    sidebar.classList.replace('md:w-20', 'md:w-64');
                    if(content) content.classList.replace('md:ml-20', 'md:ml-64');
                    texts.forEach(el => el.classList.remove('hidden'));
                }
            }
        </script>
    </body>
</html>
