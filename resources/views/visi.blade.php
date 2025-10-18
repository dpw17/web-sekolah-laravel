@extends('layouts.main')

@section('title', 'Visi & Misi Sekolah')

@section('content')
<div class="py-12 bg-gray-50">
    {{-- 🔹 Header Halaman --}}
    <div class="text-center mb-10">
        <h2 class="text-4xl font-extrabold text-blue-700 mb-3">Visi & Misi Sekolah</h2>
        <p class="text-gray-600 max-w-2xl mx-auto">
            Landasan arah dan tujuan pendidikan yang menjadi pedoman seluruh kegiatan sekolah.
        </p>
    </div>

    {{-- 🔹 Seksi Visi --}}
    <div class="max-w-5xl mx-auto mb-16 flex flex-col md:flex-row items-center gap-8">
        <img src="images/sekolah.jpg"
            alt="Visi Sekolah"
            class="rounded-2xl shadow-lg w-full md:w-1/2 h-72 object-cover">

        <div class="md:w-1/2">
            <h3 class="text-2xl font-bold text-blue-700 mb-3">Visi Sekolah</h3>
            <p class="text-gray-700 leading-relaxed italic text-lg">
                “Menjadi lembaga pendidikan yang unggul dalam prestasi, berkarakter, berakhlak mulia, dan berwawasan global.”
            </p>
            <p class="text-gray-600 mt-4">
                Visi ini menjadi dasar pengembangan seluruh kegiatan pembelajaran, pengembangan karakter, serta kolaborasi dengan masyarakat sekitar untuk menciptakan ekosistem pendidikan yang berdaya saing.
            </p>
        </div>
    </div>

    {{-- 🔹 Seksi Misi --}}
    <div class="max-w-5xl mx-auto mb-16">
        <h3 class="text-2xl font-bold text-blue-700 mb-6 text-center">Misi Sekolah</h3>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <ul class="list-disc list-inside text-gray-700 space-y-3">
                    <li>Menyelenggarakan pembelajaran yang aktif, kreatif, dan menyenangkan.</li>
                    <li>Menanamkan nilai moral, disiplin, dan tanggung jawab sejak dini.</li>
                    <li>Mendorong siswa untuk berprestasi di bidang akademik dan non-akademik.</li>
                    <li>Mengembangkan kompetensi teknologi dan literasi digital sesuai perkembangan zaman.</li>
                </ul>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <ul class="list-disc list-inside text-gray-700 space-y-3">
                    <li>Meningkatkan profesionalisme guru dan tenaga kependidikan.</li>
                    <li>Menjalin kerja sama dengan masyarakat dan lembaga lain dalam pengembangan sekolah.</li>
                    <li>Menciptakan lingkungan belajar yang aman, nyaman, dan berbudaya positif.</li>
                    <li>Menumbuhkan kesadaran terhadap pelestarian lingkungan dan nilai-nilai kebangsaan.</li>
                </ul>
            </div>
        </div>
    </div>

    {{-- 🔹 Nilai Utama Sekolah --}}
    <div class="max-w-6xl mx-auto mb-16">
        <h3 class="text-2xl font-bold text-blue-700 text-center mb-6">Nilai-Nilai Utama Sekolah</h3>
        <div class="grid sm:grid-cols-2 md:grid-cols-4 gap-6 text-center">
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Disiplin" class="w-16 mx-auto mb-3">
                <h4 class="font-bold text-lg text-blue-700 mb-1">Disiplin</h4>
                <p class="text-gray-600 text-sm">Menanamkan kedisiplinan dalam setiap kegiatan belajar dan perilaku siswa.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <img src="https://cdn-icons-png.flaticon.com/512/3468/3468376.png" alt="Integritas" class="w-16 mx-auto mb-3">
                <h4 class="font-bold text-lg text-blue-700 mb-1">Integritas</h4>
                <p class="text-gray-600 text-sm">Mendorong kejujuran, tanggung jawab, dan sikap konsisten dalam setiap tindakan.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png" alt="Kerja Sama" class="w-16 mx-auto mb-3">
                <h4 class="font-bold text-lg text-blue-700 mb-1">Kerja Sama</h4>
                <p class="text-gray-600 text-sm">Membangun semangat gotong royong dan kolaborasi antar siswa serta guru.</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                <img src="https://cdn-icons-png.flaticon.com/512/3468/3468310.png" alt="Kreativitas" class="w-16 mx-auto mb-3">
                <h4 class="font-bold text-lg text-blue-700 mb-1">Kreativitas</h4>
                <p class="text-gray-600 text-sm">Menumbuhkan inovasi dan pemikiran kritis dalam kegiatan akademik dan non-akademik.</p>
            </div>
        </div>
    </div>

    {{-- 🔹 Gambar Penutup --}}
    <div class="max-w-6xl mx-auto text-center">
        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=1000&q=80"
            alt="Siswa Sekolah"
            class="rounded-2xl shadow-lg mx-auto h-72 w-full object-cover md:w-4/5">
        <p class="text-gray-500 text-sm mt-4 italic">
            “Bersama kita wujudkan generasi emas berkarakter dan berdaya saing global.”
        </p>
    </div>
</div>
@endsection