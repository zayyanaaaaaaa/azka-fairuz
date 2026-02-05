@extends('layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="bg-gradient-to-r from-blue-50 to-indigo-50 py-4 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-2 text-gray-600">
            <a href="/" class="hover:text-blue-600 transition">Beranda</a>
            <span class="text-gray-400">•</span>
            <span class="text-blue-600 font-medium">Jenjang Pendidikan</span>
        </div>
    </div>
</section>

<!-- Header -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Jenjang Pendidikan</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Pilih jenjang pendidikan untuk melihat kurikulum, jadwal pelajaran, dan metode pembelajaran yang kami terapkan.</p>
    </div>
</section>

<!-- Cards Section -->
<section class="py-20 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8">
            <!-- SD Card -->
            <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-orange-400 to-orange-600 flex items-center justify-center relative overflow-hidden">
                    <div class="text-8xl group-hover:scale-110 transition transform duration-300">🏫</div>
                    <div class="absolute top-0 left-0 w-full h-full bg-white/10 group-hover:bg-white/20 transition"></div>
                </div>
                
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-3">Sekolah Dasar</h2>
                    <p class="text-gray-600 text-center mb-8 font-semibold text-lg">SD</p>
                    
                    <a href="{{ route('jenjang-pendidikan.show', 'sd') }}" class="block text-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                        Lihat Kurikulum →
                    </a>
                </div>
            </div>

            <!-- SMP Card -->
            <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center relative overflow-hidden">
                    <div class="text-8xl group-hover:scale-110 transition transform duration-300">📚</div>
                    <div class="absolute top-0 left-0 w-full h-full bg-white/10 group-hover:bg-white/20 transition"></div>
                </div>
                
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-3">Sekolah Menengah Pertama</h2>
                    <p class="text-gray-600 text-center mb-8 font-semibold text-lg">SMP</p>
                    
                    <a href="{{ route('jenjang-pendidikan.show', 'smp') }}" class="block text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                        Lihat Kurikulum →
                    </a>
                </div>
            </div>

            <!-- SMA Card -->
            <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 overflow-hidden border border-gray-100">
                <div class="h-48 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center relative overflow-hidden">
                    <div class="text-8xl group-hover:scale-110 transition transform duration-300">🎓</div>
                    <div class="absolute top-0 left-0 w-full h-full bg-white/10 group-hover:bg-white/20 transition"></div>
                </div>
                
                <div class="p-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-3">Sekolah Menengah Atas</h2>
                    <p class="text-gray-600 text-center mb-8 font-semibold text-lg">SMA</p>
                    
                    <a href="{{ route('jenjang-pendidikan.show', 'sma') }}" class="block text-center bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                        Lihat Kurikulum →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Info Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="bg-blue-100 rounded-full p-6 w-20 h-20 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Pembelajaran Menyenangkan</h3>
                <p class="text-gray-600">Metode pembelajaran interaktif dan menarik untuk semua siswa.</p>
            </div>

            <div class="text-center">
                <div class="bg-green-100 rounded-full p-6 w-20 h-20 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Kurikulum Terkini</h3>
                <p class="text-gray-600">Mengikuti standar pendidikan nasional yang terbaru dan relevan.</p>
            </div>

            <div class="text-center">
                <div class="bg-purple-100 rounded-full p-6 w-20 h-20 mx-auto flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-purple-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm3.5-9c.83 0 1.5-.67 1.5-1.5S16.33 8 15.5 8 14 8.67 14 9.5s.67 1.5 1.5 1.5zm-7 0c.83 0 1.5-.67 1.5-1.5S9.33 8 8.5 8 7 8.67 7 9.5 7.67 11 8.5 11zm3.5 6.5c2.33 0 4.31-1.46 5.11-3.5H6.89c.8 2.04 2.78 3.5 5.11 3.5z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Guru Berpengalaman</h3>
                <p class="text-gray-600">Tenaga pendidik profesional dan berdedikasi tinggi.</p>
            </div>
        </div>
    </div>
</section>

@endsection
