@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="relative bg-cover bg-center min-h-screen flex items-center justify-center text-white text-center"
    style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('/image/Photo by Ed Us on Unsplash.jpg');">
    <div class="container mx-auto px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-5">Pelajari Lebih Lanjut</h1>
        <p class="text-lg md:text-xl mb-10 max-w-3xl mx-auto">Kami berkomitmen mencetak generasi cerdas, berkarakter, dan siap menghadapi masa depan melalui kurikulum modern.</p>
    </div>
</section>

<!-- Kurikulum Section dengan Tabs -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Kurikulum Pendidikan</h2>
        
        <!-- Tabs Navigation -->
        <div class="flex justify-center gap-4 mb-12 flex-wrap">
            <button onclick="openTab(event, 'sd')" class="px-8 py-3 rounded-lg font-bold transition tab-btn text-gray-700 bg-gray-200 hover:bg-gray-300">
                Sekolah Dasar (SD)
            </button>
            <button onclick="openTab(event, 'smp')" class="px-8 py-3 rounded-lg font-bold transition tab-btn text-white bg-blue-600 hover:bg-blue-700">
                Sekolah Menengah Pertama (SMP)
            </button>
            <button onclick="openTab(event, 'sma')" class="px-8 py-3 rounded-lg font-bold transition tab-btn text-gray-700 bg-gray-200 hover:bg-gray-300">
                Sekolah Menengah Atas (SMA)
            </button>
        </div>

        <!-- SD Content -->
        <div id="sd" class="tab-content hidden">
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Kurikulum Sekolah Dasar</h3>
                    <p class="text-gray-700 mb-6 leading-relaxed">Program SD kami dirancang untuk membangun fondasi pendidikan yang kuat dengan pendekatan pembelajaran yang menyenangkan dan interaktif. Kami menekankan pengembangan karakter, kreativitas, dan keterampilan dasar yang diperlukan siswa.</p>
                    
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Mata Pelajaran:</h4>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Pendidikan Agama</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> PPKn</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Bahasa Indonesia</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Matematika</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Ilmu Pengetahuan Alam</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Ilmu Pengetahuan Sosial</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Bahasa Inggris</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Seni Budaya</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Pendidikan Jasmani</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Fokus Pembelajaran:</h4>
                    <div class="space-y-3">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">🎯 Penguatan Karakter</p>
                            <p class="text-gray-700 text-sm">Membangun nilai-nilai positif sejak dini</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">📚 Literasi & Numerasi</p>
                            <p class="text-gray-700 text-sm">Penguatan kemampuan baca, tulis, dan hitung</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">🎨 Kreativitas</p>
                            <p class="text-gray-700 text-sm">Mengembangkan imajinasi dan kemampuan berpikir</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">🤝 Keterampilan Sosial</p>
                            <p class="text-gray-700 text-sm">Belajar berkolaborasi dan berkomunikasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SMP Content (Default) -->
        <div id="smp" class="tab-content">
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Kurikulum Sekolah Menengah Pertama</h3>
                    <p class="text-gray-700 mb-6 leading-relaxed">Program SMP kami menyiapkan siswa untuk transisi ke pendidikan menengah atas dengan kurikulum yang komprehensif dan seimbang. Kami mengintegrasikan pembelajaran akademis dengan pengembangan karakter dan keterampilan abad 21.</p>
                    
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Mata Pelajaran:</h4>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Pendidikan Agama</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> PPKn</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Bahasa Indonesia</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Matematika</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Ilmu Pengetahuan Alam</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Ilmu Pengetahuan Sosial</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Bahasa Inggris</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Informatika</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Seni Budaya</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> PJOK</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Fokus Pembelajaran:</h4>
                    <div class="space-y-3">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">🎯 Penguatan Karakter</p>
                            <p class="text-gray-700 text-sm">Pembinaan kepribadian dan akhlak mulia</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">📚 Literasi & Numerasi</p>
                            <p class="text-gray-700 text-sm">Pengembangan kemampuan analisis dan berpikir kritis</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">💻 Teknologi Dasar</p>
                            <p class="text-gray-700 text-sm">Pengenalan dan penerapan teknologi informasi</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">⚖️ Kedisiplinan & Tanggung Jawab</p>
                            <p class="text-gray-700 text-sm">Pembiasaan sikap bertanggung jawab</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SMA Content -->
        <div id="sma" class="tab-content hidden">
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Kurikulum Sekolah Menengah Atas</h3>
                    <p class="text-gray-700 mb-6 leading-relaxed">Program SMA kami mempersiapkan siswa untuk pendidikan tinggi dan karir profesional. Kami menawarkan pendekatan pembelajaran yang mendalam dengan fokus pada keunggulan akademik dan pengembangan potensi diri.</p>
                    
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Mata Pelajaran:</h4>
                    <ul class="space-y-2 text-gray-700">
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Pendidikan Agama & Akhlak</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Pancasila & Kewarganegaraan</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Bahasa Indonesia</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Matematika</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Biologi / Fisika / Kimia</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Sejarah & Geografi</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Bahasa Inggris & Mandarin</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Informatika & Coding</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> Seni & Budaya</li>
                        <li class="flex items-center gap-2"><span class="text-blue-600 font-bold">•</span> PJOK</li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-xl font-bold text-gray-900 mb-4">Fokus Pembelajaran:</h4>
                    <div class="space-y-3">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">🎯 Keunggulan Akademik</p>
                            <p class="text-gray-700 text-sm">Persiapan untuk ujian nasional dan masuk PTN</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">🔬 Penelitian & Inovasi</p>
                            <p class="text-gray-700 text-sm">Mengembangkan kemampuan riset dan eksperimen</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">💼 Kesiapan Karir</p>
                            <p class="text-gray-700 text-sm">Mentoring profesional dan soft skills</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="font-semibold text-gray-900">🌍 Wawasan Global</p>
                            <p class="text-gray-700 text-sm">Pemahaman tentang isu-isu global dan kontemporer</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fasilitas Section -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Fasilitas Sekolah</h2>
        
        <div class="grid md:grid-cols-4 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                <div class="text-5xl mb-4">💻</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Lab Komputer</h3>
                <p class="text-gray-600">Fasilitas teknologi terkini untuk pembelajaran informatika</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                <div class="text-5xl mb-4">📚</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Perpustakaan</h3>
                <p class="text-gray-600">Koleksi buku lengkap dan area belajar yang nyaman</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                <div class="text-5xl mb-4">🏫</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Ruang Kelas Nyaman</h3>
                <p class="text-gray-600">Desain modern dengan AC dan pencahayaan optimal</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-md text-center hover:shadow-lg transition">
                <div class="text-5xl mb-4">⚽</div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Lapangan Olahraga</h3>
                <p class="text-gray-600">Fasilitas olahraga lengkap untuk pengembangan fisik</p>
            </div>
        </div>
    </div>
</section>

<!-- Ekstrakurikuler Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12">Program Ekstrakurikuler</h2>
        
        <div class="grid md:grid-cols-5 gap-6">
            <div class="bg-gradient-to-br from-orange-100 to-orange-200 p-6 rounded-lg text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3"><i class="fa-solid fa-trophy" style="color: #000000;"></i></div>
                <h3 class="font-bold text-gray-900">Pramuka</h3>
            </div>
            
            <div class="bg-gradient-to-br from-red-100 to-red-200 p-6 rounded-lg text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3"><i class="fa-regular fa-flag" style="color: #000000;"></i></div>
                <h3 class="font-bold text-gray-900">Paskibra</h3>
            </div>
            
            <div class="bg-gradient-to-br from-blue-100 to-blue-200 p-6 rounded-lg text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3"><i class="fa-solid fa-robot" style="color: #000000;"></i></div>
                <h3 class="font-bold text-gray-900">Robotika</h3>
            </div>
            
            <div class="bg-gradient-to-br from-green-100 to-green-200 p-6 rounded-lg text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3"><i class="fa-solid fa-basketball" style="color: #000000;"></i></div>
                <h3 class="font-bold text-gray-900">Olahraga</h3>
            </div>
            
            <div class="bg-gradient-to-br from-purple-100 to-purple-200 p-6 rounded-lg text-center hover:shadow-lg transition">
                <div class="text-4xl mb-3"><i class="fa-solid fa-palette" style="color: #000000;"></i></div>
                <h3 class="font-bold text-gray-900">Seni & Musik</h3>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-gray-900 to-gray-800 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Tertarik Menjadi Bagian dari Sekolah Kami?</h2>
        <p class="text-lg text-gray-300 mb-10 max-w-2xl mx-auto">Daftarkan diri Anda sekarang dan bergabunglah dengan ribuan siswa yang telah merasakan pendidikan berkualitas bersama kami.</p>
        
        <div class="flex gap-6 justify-center flex-wrap">
            <a href="https://smkaknusabangsa.sch.id/read/14/ppdb-20222023-smk-ak-nusa-bangsa" target="_blank" class="px-8 py-4 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition transform hover:scale-105">
                Pendaftaran Online
            </a>
            <a href="/#contact" class="px-8 py-4 border-2 border-white text-white font-bold rounded-lg hover:bg-white hover:text-gray-900 transition transform hover:scale-105">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<script>
function openTab(evt, tabName) {
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(tab => tab.classList.add('hidden'));
    
    // Remove active state from all buttons
    const tabBtns = document.querySelectorAll('.tab-btn');
    tabBtns.forEach(btn => {
        btn.classList.remove('bg-blue-600', 'text-white', 'hover:bg-blue-700');
        btn.classList.add('text-gray-700', 'bg-gray-200', 'hover:bg-gray-300');
    });
    
    // Show the current tab content
    document.getElementById(tabName).classList.remove('hidden');
    
    // Add active state to current button
    evt.currentTarget.classList.remove('text-gray-700', 'bg-gray-200', 'hover:bg-gray-300');
    evt.currentTarget.classList.add('bg-blue-600', 'text-white', 'hover:bg-blue-700');
}
</script>
@endsection
