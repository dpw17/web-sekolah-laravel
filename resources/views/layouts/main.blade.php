<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SDN Cendekia Nusantara</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    {{-- 🔹 Header/Navbar --}}
    <header class="bg-blue-700 text-white shadow">
        <div class="container mx-auto flex justify-between items-center p-4">
            <h1 class="text-2xl font-bold tracking-wide">SDN Cendekia Nusantara</h1>
            <nav class="space-x-4 text-sm font-medium">
                <a href="/" class="hover:text-yellow-300">Beranda</a>
                <a href="/profil" class="hover:text-yellow-300">Profil</a>
                <a href="/visi-misi" class="hover:text-yellow-300">Visi & Misi</a>
                <a href="/berita" class="hover:text-yellow-300">Berita</a>
                <a href="/kontak" class="hover:text-yellow-300">Kontak</a>
            </nav>
        </div>
    </header>

    {{-- 🔹 Konten --}}
    <main class="flex-grow container mx-auto p-6">
        @yield('content')
    </main>

    {{-- 🔹 Footer --}}
    <footer class="bg-blue-700 text-white text-center p-4 mt-8">
        <p class="text-sm">&copy; {{ date('Y') }} SDN Cendekia Nusantara. Semua Hak Dilindungi.</p>
    </footer>

</body>

</html>