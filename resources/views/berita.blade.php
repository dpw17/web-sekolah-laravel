@extends('layouts.main')

@section('title', 'Berita Sekolah')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-6xl mx-auto px-6">
        {{-- 🔹 Header Section --}}
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-blue-700 mb-3">Berita & Informasi Sekolah</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Dapatkan informasi terbaru mengenai kegiatan, prestasi, dan pengumuman penting di lingkungan sekolah kami.
            </p>
        </div>

        {{-- 🔹 Daftar Berita --}}
        <div class="grid md:grid-cols-3 sm:grid-cols-2 gap-8">
            @foreach([
            [
            'judul' => 'Lomba Sains Tingkat Nasional',
            'tanggal' => '12 Oktober 2025',
            'gambar' => 'images/lombasaint.jpg',
            'isi' => 'Siswa-siswi berprestasi dari sekolah kita berhasil meraih juara dalam ajang Lomba Sains Nasional 2025.',
            'link' => 'https://www.kompas.com/tag/olimpiade-sains'
            ],
            [
            'judul' => 'Peringatan Hari Guru Nasional',
            'tanggal' => '25 November 2025',
            'gambar' => 'images/berita.jpg',
            'isi' => 'Acara peringatan Hari Guru Nasional diadakan dengan penuh semangat dan apresiasi kepada seluruh tenaga pendidik.',
            'link' => '#'
            ],
            [
            'judul' => 'Kunjungan Industri ke Perusahaan Teknologi',
            'tanggal' => '10 September 2025',
            'gambar' => 'images/berita.jpg',
            'isi' => 'Siswa jurusan teknologi mengikuti kunjungan industri ke salah satu perusahaan IT terkemuka untuk menambah wawasan.',
            'link' => '#'
            ],
            [
            'judul' => 'Penerimaan Siswa Baru 2026',
            'tanggal' => '1 Desember 2025',
            'gambar' => 'images/berita.jpg',
            'isi' => 'Pendaftaran siswa baru tahun ajaran 2026 telah dibuka. Segera daftarkan diri Anda untuk bergabung bersama kami.',
            'link' => '#'
            ],
            [
            'judul' => 'Pentas Seni dan Budaya Sekolah',
            'tanggal' => '20 Agustus 2025',
            'gambar' => 'images/berita.jpg',
            'isi' => 'Kegiatan pentas seni menampilkan kreativitas siswa di bidang tari, musik, dan teater yang memukau penonton.',
            'link' => '#'
            ],
            [
            'judul' => 'Pelatihan Literasi Digital Guru',
            'tanggal' => '5 Juli 2025',
            'gambar' => 'images/berita.jpg',
            'isi' => 'Guru-guru mengikuti pelatihan literasi digital untuk meningkatkan kompetensi dalam pembelajaran berbasis teknologi.',
            'link' => '#'
            ],
            ] as $berita)
            <div class="bg-white rounded-2xl shadow hover:shadow-xl transition overflow-hidden">
                <img src="{{ $berita['gambar'] }}" alt="{{ $berita['judul'] }}" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold text-blue-700 mb-2">{{ $berita['judul'] }}</h3>
                    <p class="text-gray-500 text-sm mb-3">{{ $berita['tanggal'] }}</p>
                    <p class="text-gray-600 text-sm mb-4">{{ $berita['isi'] }}</p>
                    <a href="{{ $berita['link'] }}" target="_blank" class="text-blue-700 font-semibold hover:text-blue-900 transition">
                        Baca Selengkapnya →
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- 🔹 Pagination (Dummy) --}}
        <div class="flex justify-center mt-12">
            <nav class="inline-flex rounded-md shadow-sm" aria-label="Pagination">
                <a href="#" class="px-4 py-2 text-sm font-semibold text-blue-700 bg-white border border-gray-300 rounded-l-md hover:bg-blue-700 hover:text-white transition">
                    Sebelumnya
                </a>
                <a href="#" class="px-4 py-2 text-sm font-semibold text-blue-700 bg-white border-t border-b border-gray-300 hover:bg-blue-700 hover:text-white transition">
                    1
                </a>
                <a href="#" class="px-4 py-2 text-sm font-semibold text-blue-700 bg-white border-t border-b border-gray-300 hover:bg-blue-700 hover:text-white transition">
                    2
                </a>
                <a href="#" class="px-4 py-2 text-sm font-semibold text-blue-700 bg-white border border-gray-300 rounded-r-md hover:bg-blue-700 hover:text-white transition">
                    Selanjutnya
                </a>
            </nav>
        </div>
    </div>
</div>
@endsection