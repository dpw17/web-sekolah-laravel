@extends('layouts.main')

@section('title', 'Kontak Kami')

@section('content')
<div class="bg-gray-50 py-12">
    <div class="max-w-5xl mx-auto px-6">
        {{-- 🔹 Header Section --}}
        <div class="text-center mb-10">
            <h2 class="text-4xl font-extrabold text-blue-700 mb-3">Hubungi Kami</h2>
            <p class="text-gray-600 max-w-2xl mx-auto">
                Kami siap membantu menjawab pertanyaan Anda mengenai informasi sekolah, pendaftaran, dan kegiatan lainnya.
            </p>
        </div>

        {{-- 🔹 Kontak dan Form Grid --}}
        <div class="grid md:grid-cols-2 gap-10">
            {{-- 🔸 Info Kontak --}}
            <div class="bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
                <h3 class="text-2xl font-bold text-blue-700 mb-4">Informasi Kontak</h3>
                <ul class="space-y-4 text-gray-700">
                    <li>
                        <span class="font-semibold">📍 Alamat:</span><br>
                        Jl. Pendidikan No. 45, Jakarta Selatan, Indonesia
                    </li>
                    <li>
                        <span class="font-semibold">📞 Telepon:</span><br>
                        (021) 87654321
                    </li>
                    <li>
                        <span class="font-semibold">✉️ Email:</span><br>
                        info@sekolahkita.sch.id
                    </li>
                    <li>
                        <span class="font-semibold">🕒 Jam Operasional:</span><br>
                        Senin – Jumat, 07.00 – 15.00 WIB
                    </li>
                </ul>

                {{-- 🔹 Sosial Media --}}
                <div class="mt-6">
                    <h4 class="text-lg font-semibold text-blue-700 mb-3">Ikuti Kami:</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-blue-600 hover:text-blue-800 text-xl"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-sky-500 hover:text-sky-700 text-xl"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-pink-600 hover:text-pink-800 text-xl"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-red-600 hover:text-red-800 text-xl"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            {{-- 🔸 Formulir Kontak --}}
            <div class="bg-white p-8 rounded-2xl shadow hover:shadow-lg transition">
                <h3 class="text-2xl font-bold text-blue-700 mb-4">Kirim Pesan</h3>
                <form action="#" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pesan</label>
                        <textarea name="pesan" rows="4" required
                            class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-600 focus:outline-none"></textarea>
                    </div>

                    <button type="submit"
                        class="bg-blue-700 text-white px-6 py-3 rounded-lg shadow hover:bg-blue-800 transition w-full font-semibold">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>

        {{-- 🔹 Peta Sekolah --}}
        <div class="mt-16">
            <h3 class="text-2xl font-bold text-center text-blue-700 mb-6">Lokasi Sekolah</h3>
            <div class="rounded-2xl overflow-hidden shadow-lg">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.874184059841!2d106.82394637498775!3d-6.149923695545303!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5c8bbf6efb3%3A0x5efc5639a6b4f5b2!2sJakarta%20Education%20Center!5e0!3m2!1sid!2sid!4v1697648454345!5m2!1sid!2sid"
                    width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</div>
@endsection