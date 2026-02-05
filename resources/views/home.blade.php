@extends('layouts.app')

<?php use Illuminate\Support\Str; ?>

@section('content')
<!-- Hero Section -->
<section class="relative bg-cover bg-center min-h-screen flex items-center justify-center text-white text-center"
    style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('/image/Photo by Ed Us on Unsplash.jpg');">
    <div class="container mx-auto px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-5">Mewujudkan Generasi Cerdas dan Berkarakter</h1>
        <p class="text-lg md:text-xl mb-10 max-w-3xl mx-auto">Sekolah Harapan Bangsa berkomitmen mencetak pemimpin masa depan dengan kurikulum modern dan nilai-nilai luhur.</p>
        <div class="flex gap-5 justify-center flex-wrap">
            <a href="{{ route('learn-more') }}" class="px-8 py-3 bg-white text-gray-800 rounded font-semibold hover:bg-gray-100 transition">Pelajari Lebih Lanjut</a>
            <a href="https://smkaknusabangsa.sch.id/read/14/ppdb-20222023-smk-ak-nusa-bangsa" target="_blank" class="px-8 py-3 border-2 border-white text-white rounded font-semibold hover:bg-white hover:text-gray-800 transition">Pendaftaran Online</a>
        </div>
    </div>
</section>

<!-- Tentang Kami Section -->
<section id="tentang-sekolah" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <h3 class="text-gray-600 mb-3 font-semibold">Tentang Kami</h3>
                <h2 class="text-4xl font-bold mb-8 text-gray-900">Sejarah & Visi Misi</h2>
                <p class="text-lg text-gray-700 leading-relaxed mb-8">Berdiri sejak tahun 2005, Sekolah Harapan Bangsa telah menjadi pilar pendidikan unggulan di kota ini. Kami mengintegrasikan teknologi terkini dengan pendidikan karakter yang kuat.</p>
                
                <div class="mb-8">
                    <h4 class="font-bold text-gray-900 mb-3">Visi</h4>
                    <p class="text-gray-700 border-l-4 border-blue-400 pl-4">Menjadi lembaga pendidikan terdepan yang berstandar internasional.</p>
                </div>
                
                <div>
                    <h4 class="font-bold text-gray-900 mb-3">Misi</h4>
                    <p class="text-gray-700 border-l-4 border-blue-300 pl-4">Mengembangkan potensi siswa secara akademis, spiritual, dan sosial.</p>
                </div>
            </div>
            <div>
                <img src="/image/vismis.jpg" alt="Tentang Kami" class="rounded-lg w-full object-cover shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Jenjang Pendidikan Section -->
<section id="program-studi" class="py-20">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-5">Jenjang Pendidikan</h2>
        <p class="text-center text-lg text-gray-600 mb-16 max-w-2xl mx-auto">Kami menyediakan layanan pendidikan terpadu untuk berbagai jenjang usia.</p>
        
        <div class="grid md:grid-cols-3 gap-6 mb-16">
            <!-- SD Card -->
            <div class="group bg-white rounded-xl shadow-md hover:shadow-lg transition duration-300 overflow-hidden border border-gray-100">
                <div class="h-32 bg-gray-900 flex items-center justify-center relative overflow-hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" class="group-hover:scale-110 transition transform duration-300">
                        <path fill="white" d="m12 21l-7-3.8v-6L1 9l11-6l11 6v8h-2v-6.9l-2 1.1v6zm0-8.3L18.85 9L12 5.3L5.15 9zm0 6.025l5-2.7V12.25L12 15l-5-2.75v3.775zm0-3.775"/>
                    </svg>
                    <div class="absolute top-0 left-0 w-full h-full bg-white/10 group-hover:bg-white/20 transition"></div>
                </div>
                
                <div class="p-5">
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">Sekolah Dasar</h2>
                    <p class="text-gray-600 text-center mb-4 font-semibold">SD</p>
                    
                    <a href="{{ route('education-level.show', 'sd') }}" class="block text-center bg-gray-900 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded text-sm transition transform hover:scale-105">
                        Lihat Kurikulum →
                    </a>
                </div>
            </div>

            <!-- SMP Card -->
            <div class="group bg-white rounded-xl shadow-md hover:shadow-lg transition duration-300 overflow-hidden border border-gray-100">
                <div class="h-32 bg-gray-900 flex items-center justify-center relative overflow-hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" class="group-hover:scale-110 transition transform duration-300">
                        <path fill="white" d="m12 21l-7-3.8v-6L1 9l11-6l11 6v8h-2v-6.9l-2 1.1v6zm0-8.3L18.85 9L12 5.3L5.15 9zm0 6.025l5-2.7V12.25L12 15l-5-2.75v3.775zm0-3.775"/>
                    </svg>
                    <div class="absolute top-0 left-0 w-full h-full bg-white/10 group-hover:bg-white/20 transition"></div>
                </div>
                
                <div class="p-5">
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">Sekolah Menengah Pertama</h2>
                    <p class="text-gray-600 text-center mb-4 font-semibold">SMP</p>
                    
                    <a href="{{ route('education-level.show', 'smp') }}" class="block text-center bg-gray-900 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded text-sm transition transform hover:scale-105">
                        Lihat Kurikulum →
                    </a>
                </div>
            </div>

            <!-- SMA Card -->
            <div class="group bg-white rounded-xl shadow-md hover:shadow-lg transition duration-300 overflow-hidden border border-gray-100">
                <div class="h-32 bg-gray-900 flex items-center justify-center relative overflow-hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24" class="group-hover:scale-110 transition transform duration-300">
                        <path fill="white" d="m12 21l-7-3.8v-6L1 9l11-6l11 6v8h-2v-6.9l-2 1.1v6zm0-8.3L18.85 9L12 5.3L5.15 9zm0 6.025l5-2.7V12.25L12 15l-5-2.75v3.775zm0-3.775"/>
                    </svg>
                    <div class="absolute top-0 left-0 w-full h-full bg-white/10 group-hover:bg-white/20 transition"></div>
                </div>
                
                <div class="p-5">
                    <h2 class="text-2xl font-bold text-gray-900 mb-1">Sekolah Menengah Atas</h2>
                    <p class="text-gray-600 text-center mb-4 font-semibold">SMA</p>
                    
                    <a href="{{ route('education-level.show', 'sma') }}" class="block text-center bg-gray-900 hover:bg-gray-800 text-white font-bold py-2 px-4 rounded text-sm transition transform hover:scale-105">
                        Lihat Kurikulum →
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Features Grid -->
        <div class="grid md:grid-cols-4 gap-10">
            <div class="text-center">
                <div class="text-4xl mb-4"><i class="fa-solid fa-trophy"></i></div>
                <h4 class="font-bold text-gray-800 mb-3">Akreditasi A</h4>
                <p class="text-gray-600">Terakreditasi unggulan oleh badan nasional.</p>
            </div>
            
            <div class="text-center">
                <div class="text-4xl mb-4"><i class="fa-solid fa-laptop"></i></div>
                <h4 class="font-bold text-gray-800 mb-3">Fasilitas Modern</h4>
                <p class="text-gray-600">Lab komputer, bahasa, dan sains terkini.</p>
            </div>
            
            <div class="text-center">
                <div class="text-4xl mb-4"><i class="fa-solid fa-chalkboard-user"></i></div>
                <h4 class="font-bold text-gray-800 mb-3">Guru Sertifikasi</h4>
                <p class="text-gray-600">Pengajar profesional dan berpengalaman.</p>
            </div>
            
            <div class="text-center">
                <div class="text-4xl mb-4"><i class="fa-solid fa-leaf"></i></div>
                <h4 class="font-bold text-gray-800 mb-3">Lingkungan Asri</h4>
                <p class="text-gray-600">Suasana belajar yang hijau dan nyaman.</p>
            </div>
        </div>
    </div>
</section>

<!-- Galeri Aktivitas Section -->
<section id="galeri" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-start mb-12">
            <div>
                <h2 class="text-4xl font-bold mb-3">Galeri Aktivitas</h2>
                <p class="text-gray-600 text-lg">Potret kegiatan siswa sehari-hari.</p>
            </div>
            <a href="{{ route('gallery.list') }}" class="text-gray-800 font-semibold hover:text-blue-600 transition">Lihat Semua →</a>
        </div>
        
        <div class="grid md:grid-cols-4 gap-6">
            @php 
                $galleries = \App\Models\Gallery::orderBy('created_at', 'desc')->get();
                // Flatten all images dari semua gallery
                $allImages = [];
                foreach ($galleries as $gallery) {
                    $images = is_array($gallery->image) ? $gallery->image : [$gallery->image];
                    foreach ($images as $image) {
                        if ($image) {
                            $allImages[] = [
                                'path' => $image,
                                'category' => $gallery->category,
                                'created_at' => $gallery->created_at
                            ];
                        }
                    }
                }
            @endphp
            
            @if(count($allImages) > 0)
                <!-- Large Image -->
                <div class="md:col-span-2 md:row-span-2">
                    <img src="{{ asset('storage/' . $allImages[0]['path']) }}" alt="Aktivitas" class="w-full h-full object-cover rounded-lg">
                </div>
                
                <!-- Small Images -->
                @if(isset($allImages[1]))
                    <img src="{{ asset('storage/' . $allImages[1]['path']) }}" alt="Aktivitas" class="w-full h-48 object-cover rounded-lg">
                @endif
                @if(isset($allImages[2]))
                    <img src="{{ asset('storage/' . $allImages[2]['path']) }}" alt="Aktivitas" class="w-full h-48 object-cover rounded-lg">
                @endif
                @if(isset($allImages[3]))
                    <img src="{{ asset('storage/' . $allImages[3]['path']) }}" alt="Aktivitas" class="w-full h-48 object-cover rounded-lg md:col-span-2">
                @endif
            @else
                <div class="md:col-span-4 text-center py-10 text-gray-400">
                    <p>Galeri belum ada. Silakan tambahkan dari admin panel.</p>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Berita Terbaru Section -->
<section id="berita" class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center mb-16">
            <h2 class="text-4xl font-bold">Berita Terbaru</h2>
            <a href="{{ route('news.list') }}" class="text-gray-800 font-semibold hover:text-blue-600 transition">Lihat Semua →</a>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            @foreach(\App\Models\News::orderBy('created_at', 'desc')->take(3)->get() as $news)
            <div>
                <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-56 object-cover rounded-lg mb-6">
                <span class="text-xs font-bold text-gray-600 mb-3 inline-block">{{ $news->category }}</span>
                <h3 class="text-xl font-bold text-gray-800 mb-4">{{ $news->title }}</h3>
                <p class="text-gray-600 mb-4">{{ Str::limit($news->description, 100) }}</p>
                <a href="{{ route('news.detail', ['id' => $news->id, 'slug' => Str::slug($news->title)]) }}" class="text-gray-800 font-semibold hover:text-blue-600 transition">Baca selengkapnya →</a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Hubungi Kami Section -->
<section id="contact" class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Left Content -->
            <div class="bg-gray-900 text-white p-12 rounded-lg">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Hubungi Kami</h2>
                <p class="text-lg text-gray-300 mb-8">Siap menjawab pertanyaan Anda. Hubungi kami melalui berbagai saluran komunikasi di bawah ini.</p>
                
                <div class="space-y-6">
                    <div class="flex gap-4 items-start">
                        <div class="text-2xl">📍</div>
                        <div>
                            <p class="font-semibold">Alamat</p>
                            <p class="text-gray-300">Jalan KH. Soleh Iskandar, Kota</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4 items-start">
                        <div class="text-2xl">📞</div>
                        <div>
                            <p class="font-semibold">Telepon</p>
                            <p class="text-gray-300">+62 831 0240 7328</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4 items-start">
                        <div class="text-2xl">💬</div>
                        <div>
                            <p class="font-semibold">WhatsApp</p>
                            <p class="text-gray-300">+62 831 0240 7328 (Admin)</p>
                        </div>
                    </div>
                    
                    <div class="flex gap-4 items-start">
                        <div class="text-2xl">✉️</div>
                        <div>
                            <p class="font-semibold">Email</p>
                            <p class="text-gray-300">info@smkanaliskrimianusbangsa.sch.id</p>
                        </div>
                    </div>
                    
                    <div>
                        <button onclick="window.open('https://wa.me/6283102407328', '_blank')" class="bg-white text-gray-900 px-6 py-3 rounded font-semibold hover:bg-gray-100 transition">
                            Hubungi via WhatsApp →
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Right Map -->
            <div class="bg-gray-200 rounded-lg overflow-hidden shadow-lg h-96 flex items-center justify-center">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.7483887928756!2d106.7745448!3d-6.5534165999999985!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c386205f18f9%3A0xaf869d94c5b9c42a!2sSMK%20AK%20Nusa%20Bangsa!5e0!3m2!1sid!2sid!4v1769703193564!5m2!1sid!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
</section>
@endsection
