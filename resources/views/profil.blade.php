@extends('layouts.main')

@section('title', 'Profil Sekolah')

@section('content')
<div class="py-12 bg-gray-50">
    {{-- 🔹 Header Profil Sekolah --}}
    <div class="text-center mb-12">
        <h2 class="text-4xl font-extrabold text-blue-700 mb-3">Profil Sekolah</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Mengenal lebih dekat tentang sejarah, tujuan, dan identitas sekolah kami sebagai lembaga pendidikan unggulan.
        </p>
    </div>

    {{-- 🔹 Seksi Tentang Sekolah --}}
    <section class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center mb-16">
        <img src="images/sekolah.jpg"
            alt="Gedung Sekolah"
            class="rounded-2xl shadow-lg w-full h-80 object-cover">

        <div>
            <h3 class="text-2xl font-bold text-blue-700 mb-4">Tentang Sekolah Kami</h3>
            <p class="text-gray-700 leading-relaxed">
                Sekolah kami berdiri sejak tahun <span class="font-semibold">1995</span> dengan komitmen untuk memberikan pendidikan yang berkualitas
                dan berkarakter. Kami berfokus pada pengembangan intelektual, moral, spiritual, serta keterampilan abad ke-21 agar peserta didik
                mampu bersaing secara global tanpa kehilangan nilai-nilai luhur bangsa.
            </p>
            <p class="text-gray-700 leading-relaxed mt-4">
                Dengan tenaga pendidik profesional, fasilitas modern, serta lingkungan belajar yang nyaman, sekolah kami telah mencetak
                banyak lulusan berprestasi di bidang akademik maupun non-akademik.
            </p>
        </div>
    </section>

    {{-- 🔹 Seksi Sejarah Singkat --}}
    <section class="bg-white py-12 rounded-2xl shadow-sm max-w-6xl mx-auto mb-16 px-6 md:px-10">
        <h3 class="text-2xl font-bold text-blue-700 mb-4 text-center">Sejarah Singkat</h3>
        <p class="text-gray-700 leading-relaxed text-justify max-w-4xl mx-auto">
            Seiring perkembangan dunia pendidikan, Sekolah kami didirikan untuk menjawab kebutuhan masyarakat terhadap pendidikan yang bermutu
            dan berbasis nilai-nilai karakter. Dimulai dari beberapa ruang kelas sederhana, kini sekolah telah berkembang menjadi lembaga
            pendidikan modern dengan berbagai fasilitas seperti laboratorium komputer, perpustakaan digital, ruang multimedia, serta area hijau
            yang mendukung kegiatan belajar mengajar yang efektif dan menyenangkan.
        </p>
    </section>

    {{-- 🔹 Seksi Identitas Sekolah --}}
    <section class="max-w-6xl mx-auto mb-16">
        <h3 class="text-2xl font-bold text-center text-blue-700 mb-6">Identitas Sekolah</h3>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-lg font-bold text-blue-700 mb-2">Nama Sekolah</h4>
                <p class="text-gray-700">SDN Cendekia Nusantara</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-lg font-bold text-blue-700 mb-2">NPSN</h4>
                <p class="text-gray-700">20567821</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-lg font-bold text-blue-700 mb-2">Akreditasi</h4>
                <p class="text-gray-700">A (Unggul)</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-lg font-bold text-blue-700 mb-2">Alamat</h4>
                <p class="text-gray-700">Jl. Pendidikan No. 45, Magetan, Jawa Timur</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-lg font-bold text-blue-700 mb-2">Email</h4>
                <p class="text-gray-700">info@sdncendekianusantara.sch.id</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <h4 class="text-lg font-bold text-blue-700 mb-2">Telepon</h4>
                <p class="text-gray-700">(0351) 887665</p>
            </div>
        </div>
    </section>

    {{-- 🔹 Seksi Struktur Organisasi --}}
    <section class="max-w-6xl mx-auto mb-16">
        <h3 class="text-2xl font-bold text-center text-blue-700 mb-6">Struktur Organisasi</h3>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6 text-center">
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <img src="images/guru.jpg" alt="Kepala Sekolah" class="w-24 h-24 mx-auto rounded-full mb-4 object-cover">
                <h4 class="font-bold text-lg text-blue-700">Drs. Ahmad Setiawan</h4>
                <p class="text-gray-600 text-sm">Kepala Sekolah</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <img src="images/guru.jpg" alt="Wakil Kepala Sekolah" class="w-24 h-24 mx-auto rounded-full mb-4 object-cover">
                <h4 class="font-bold text-lg text-blue-700">Siti Rahmawati, S.Pd</h4>
                <p class="text-gray-600 text-sm">Wakil Kepala Sekolah</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <img src="images/guru.jpg" alt="Guru Utama" class="w-24 h-24 mx-auto rounded-full mb-4 object-cover">
                <h4 class="font-bold text-lg text-blue-700">Budi Santoso, M.Pd</h4>
                <p class="text-gray-600 text-sm">Koordinator Akademik</p>
            </div>
        </div>
    </section>

    {{-- 🔹 Seksi Galeri Profil --}}
    <section class="max-w-6xl mx-auto mb-16">
        <h3 class="text-2xl font-bold text-center text-blue-700 mb-6">Galeri Sekolah</h3>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
            <img src="images/upacara.jpg" alt="Upacara Sekolah" class="rounded-lg shadow hover:scale-105 transition">
            <img src="images/kegiatan.jpg" alt="Kegiatan Belajar" class="rounded-lg shadow hover:scale-105 transition">
            <img src="images/labkomputer.jpg" alt="Laboratorium Komputer" class="rounded-lg shadow hover:scale-105 transition">
        </div>
    </section>

    {{-- 🔹 Quote Penutup --}}
    <div class="max-w-4xl mx-auto text-center">
        <p class="italic text-gray-600 text-lg mb-3">
            “Pendidikan bukan hanya tentang ilmu, tetapi tentang menanamkan nilai dan membangun karakter.”
        </p>
        <span class="text-blue-700 font-semibold">— SDN Cendekia Nusantara</span>
    </div>
</div>
@endsection