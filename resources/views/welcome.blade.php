@extends('layouts.main')

@section('title', 'Beranda')

@section('content')

{{-- 🔹 Hero Section --}}
<section class="relative bg-blue-700 text-white py-20 rounded-2xl shadow-lg overflow-hidden">
    <img src="images/sekolah.jpg"
        alt="Sekolah"
        class="absolute inset-0 w-full h-full object-cover opacity-40">

    <div class="relative z-10 text-center max-w-3xl mx-auto">
        <h2 class="text-4xl md:text-5xl font-extrabold mb-4 drop-shadow-lg leading-tight">
            Selamat Datang di Website SDN Cendekia Nusantara
        </h2>
        <p class="text-white/90 text-lg mb-6">
            Tempat di mana pendidikan dan karakter dibangun untuk menciptakan generasi penerus bangsa
            yang unggul, cerdas, dan berakhlak mulia.
        </p>
        <a href="/profil"
            class="inline-block bg-yellow-400 text-blue-900 px-8 py-3 rounded-lg font-semibold shadow-lg hover:bg-yellow-300 hover:shadow-xl transition duration-300">
            Lihat Profil Sekolah
        </a>
    </div>
</section>

{{-- 🔹 Informasi Utama --}}
<section class="mt-20">
    <h3 class="text-3xl font-bold text-center text-blue-700 mb-10">Informasi Sekolah</h3>
    <div class="grid md:grid-cols-3 gap-8">
        {{-- Visi & Misi --}}
        <div class="bg-white rounded-xl overflow-hidden shadow hover:shadow-xl transition duration-300">
            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=600&q=80"
                alt="Visi dan Misi" class="h-44 w-full object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-blue-700 mb-2">Visi & Misi</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Menumbuhkan semangat belajar, berprestasi, dan berakhlak mulia dalam lingkungan yang harmonis.
                </p>
                <a href="/visi-misi" class="inline-block mt-3 text-blue-700 font-semibold hover:text-blue-900 transition">
                    Pelajari Visi & Misi →
                </a>
            </div>
        </div>

        {{-- Berita Sekolah --}}
        <div class="bg-white rounded-xl overflow-hidden shadow hover:shadow-xl transition duration-300">
            <img src="images/beritasekolah.jpg"
                alt="Berita Sekolah" class="h-44 w-full object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-blue-700 mb-2">Berita Sekolah</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Informasi kegiatan terbaru, prestasi siswa, dan pengumuman penting tersedia di halaman berita.
                </p>
                <a href="/berita" class="inline-block mt-3 text-blue-700 font-semibold hover:text-blue-900 transition">
                    Lihat Berita →
                </a>
            </div>
        </div>

        {{-- Kontak Kami --}}
        <div class="bg-white rounded-xl overflow-hidden shadow hover:shadow-xl transition duration-300">
            <img src="images/kontakkami.jpg"
                alt="Kontak Kami" class="h-44 w-full object-cover">
            <div class="p-6">
                <h3 class="text-xl font-bold text-blue-700 mb-2">Kontak Kami</h3>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Hubungi kami untuk informasi pendaftaran, program unggulan, dan kegiatan sekolah lainnya.
                </p>
                <a href="/kontak" class="inline-block mt-3 text-blue-700 font-semibold hover:text-blue-900 transition">
                    Hubungi Kami →
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 🔹 Galeri Sekolah --}}
<section class="mt-20 mb-10">
    <h3 class="text-3xl font-bold text-center text-blue-700 mb-10">Galeri Kegiatan Sekolah</h3>
    <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
        <img src="images/futsal.jpg"
            alt="Kegiatan 1"
            class="rounded-xl shadow-lg hover:scale-105 hover:shadow-xl transition duration-300 object-cover h-64 w-full">
        <img src="images/pramuka.jpg"
            alt="Kegiatan 2"
            class="rounded-xl shadow-lg hover:scale-105 hover:shadow-xl transition duration-300 object-cover h-64 w-full">
        <img src="images/paskibra.jpg"
            alt="Kegiatan 3"
            class="rounded-xl shadow-lg hover:scale-105 hover:shadow-xl transition duration-300 object-cover h-64 w-full">
    </div>
</section>

@endsection