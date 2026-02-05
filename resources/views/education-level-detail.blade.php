@extends('layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="bg-gradient-to-r from-blue-50 to-indigo-50 py-4 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-2 text-gray-600">
            <a href="/" class="hover:text-blue-600 transition">Beranda</a>
            <span class="text-gray-400">•</span>
            <span class="text-blue-600 font-medium">Kurikulum {{ $educationLevel->name }}</span>
        </div>
    </div>
</section>

<!-- Hero Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8 items-start">
            <!-- Image -->
            <div class="md:col-span-1">
                @if($educationLevel->image)
                    <div class="bg-gradient-to-br from-blue-400 to-indigo-600 rounded-xl overflow-hidden shadow-lg h-64 flex items-center justify-center">
                        <img src="{{ asset('storage/' . $educationLevel->image) }}" alt="{{ $educationLevel->name }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="bg-gradient-to-br from-blue-400 to-indigo-600 rounded-xl overflow-hidden shadow-lg h-64 flex items-center justify-center">
                        <div class="text-white text-6xl">📖</div>
                    </div>
                @endif
            </div>

            <!-- Content -->
            <div class="md:col-span-2">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">Kurikulum {{ $educationLevel->name }}</h1>
                <p class="text-lg text-gray-600 leading-relaxed mb-8">{{ $educationLevel->curriculum }}</p>
                
                <!-- Download Button -->
                @if($educationLevel->curriculum_file)
                    <a href="{{ asset('storage/' . $educationLevel->curriculum_file) }}" download class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        Download Kurikulum
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Deskripsi Umum Section -->
@if($educationLevel->description)
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto bg-gradient-to-br from-gray-50 to-white border-l-4 border-indigo-600 rounded-lg p-8 shadow-sm">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Tentang Program Ini</h2>
            <div class="prose prose-lg max-w-none">
                <p class="text-gray-700 leading-relaxed">{{ $educationLevel->description }}</p>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Mata Pelajaran Section -->
@if($educationLevel->subjects && count($educationLevel->subjects) > 0)
<section class="py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-blue-600 rounded-full p-3 text-white">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 6.253v13m0-13C6.5 6.253 2 10.757 2 16.25s4.5 10 10 10 10-4 10-10c0-5.493-4.5-9.997-10-10.247zm0 13V6.253m0 13c5.5.247 10-4.257 10-10.247-4.5 5.5-10 5.5-10 5.5s-5.5 0-10-5.5c0 5.99 4.5 10.494 10 10.247z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Mata Pelajaran</h2>
            </div>
            <p class="text-gray-600 text-lg mb-8">Kurikulum jenjang {{ $educationLevel->name }} mencakup mata pelajaran berikut:</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($educationLevel->subjects as $subject)
                <div class="bg-white border-2 border-blue-100 rounded-xl p-6 hover:shadow-lg hover:border-blue-300 transition group">
                    <div class="text-sm font-semibold text-blue-600 mb-2">Mapel</div>
                    <p class="font-semibold text-gray-800 group-hover:text-blue-600 transition">{{ $subject }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Ekstrakurikuler Section -->
@if($educationLevel->extracurriculars && count($educationLevel->extracurriculars) > 0)
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-purple-600 rounded-full p-3 text-white">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Ekstrakurikuler</h2>
            </div>
            <p class="text-gray-600 text-lg mb-8">Program ekstrakurikuler untuk mengembangkan minat dan bakat siswa:</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($educationLevel->extracurriculars as $extracurricular)
                <div class="bg-gradient-to-br from-purple-50 to-indigo-50 border-2 border-purple-100 rounded-xl p-6 hover:shadow-lg hover:border-purple-300 transition group">
                    <div class="text-sm font-semibold text-purple-600 mb-2">Ekskul</div>
                    <p class="font-semibold text-gray-800 group-hover:text-purple-600 transition">{{ $extracurricular }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Fokus & Metode Pembelajaran Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12">
            <!-- Fokus Pembelajaran -->
            @if($educationLevel->learning_focus)
            <div>
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-green-600 rounded-full p-3 text-white">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Fokus Pembelajaran</h3>
                </div>
                <ul class="space-y-3">
                    @foreach(array_filter(array_map('trim', explode("\n", $educationLevel->learning_focus))) as $focus)
                        <li class="flex items-start gap-4 group">
                            <span class="text-green-500 font-bold text-xl mt-0.5 flex-shrink-0">•</span>
                            <span class="text-gray-700 group-hover:text-gray-900 group-hover:translate-x-1 transition">{{ $focus }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Metode Pembelajaran -->
            @if($educationLevel->learning_method)
            <div>
                <div class="flex items-center gap-3 mb-8">
                    <div class="bg-purple-600 rounded-full p-3 text-white">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900">Metode Pembelajaran</h3>
                </div>
                <ul class="space-y-3">
                    @foreach(array_filter(array_map('trim', explode("\n", $educationLevel->learning_method))) as $method)
                        <li class="flex items-start gap-4 group">
                            <span class="text-purple-500 font-bold text-xl mt-0.5 flex-shrink-0">→</span>
                            <span class="text-gray-700 group-hover:text-gray-900 group-hover:translate-x-1 transition">{{ $method }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Kompetensi Lulusan Section -->
@if($educationLevel->graduate_competencies)
<section class="py-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-4">
                <div class="bg-indigo-600 rounded-full p-3 text-white">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path d="M3 12a9 9 0 1118 0 9 9 0 01-18 0z"/>
                    </svg>
                </div>
                <h2 class="text-3xl font-bold text-gray-900">Kompetensi Lulusan</h2>
            </div>
            <p class="text-gray-600 text-lg mb-8">Peserta didik diharapkan mencapai kompetensi berikut setelah menyelesaikan program:</p>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach(array_filter(array_map('trim', explode("\n", $educationLevel->graduate_competencies))) as $index => $competency)
                <div class="bg-white border-l-4 border-indigo-600 rounded-lg p-6 shadow-sm hover:shadow-md transition">
                    <div class="flex items-start gap-4">
                        <div class="bg-indigo-100 rounded-full p-3 flex-shrink-0 min-w-12">
                            <span class="text-indigo-600 font-bold text-lg">{{ $index + 1 }}</span>
                        </div>
                        <p class="text-gray-700 pt-1">{{ $competency }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Jadwal Pelajaran -->
@if($educationLevel->jadwal_pelajaran && count($educationLevel->jadwal_pelajaran) > 0)
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-3 mb-8">
            <div class="bg-green-500 rounded-full p-3 text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zm-5-7h5v5h-5z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Jadwal Pelajaran</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-green-50 border-b-2 border-green-500">
                        <th class="px-6 py-3 text-left text-gray-900 font-bold">Hari</th>
                        <th class="px-6 py-3 text-left text-gray-900 font-bold">Mata Pelajaran</th>
                        <th class="px-6 py-3 text-left text-gray-900 font-bold">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($educationLevel->jadwal_pelajaran as $jadwal)
                        @if(isset($jadwal['hari']) && $jadwal['hari'])
                        <tr class="border-b border-gray-200 hover:bg-green-50 transition">
                            <td class="px-6 py-4 text-gray-900 font-semibold">{{ $jadwal['hari'] }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $jadwal['mata_pelajaran'] ?? '-' }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ $jadwal['keterangan'] ?? '-' }}</td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>
@endif

<!-- Fokus Pembelajaran Detail (dari repeater) -->
@if($educationLevel->fokus_pembelajaran && count($educationLevel->fokus_pembelajaran) > 0)
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-3 mb-8">
            <div class="bg-yellow-500 rounded-full p-3 text-white">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Program Unggulan</h2>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            @foreach($educationLevel->fokus_pembelajaran as $fokus)
                @if(isset($fokus['fokus']) && $fokus['fokus'])
                <div class="bg-white border-l-4 border-yellow-500 p-6 rounded shadow-sm hover:shadow-md transition">
                    <p class="text-gray-700 font-medium">{{ $fokus['fokus'] }}</p>
                </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- PDF Kurikulum Download Section -->
@if($educationLevel->file_kurikulum)
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-8 border-2 border-blue-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <div class="bg-red-100 rounded-full p-4">
                        <svg class="w-8 h-8 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-8-6z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-900">File Kurikulum PDF</h3>
                        <p class="text-gray-600 text-sm">Download kurikulum lengkap dalam format PDF</p>
                    </div>
                </div>
                <a href="{{ asset('storage/' . $educationLevel->file_kurikulum) }}" download class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition transform hover:scale-105">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    Unduh PDF
                </a>
            </div>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-12 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Tertarik untuk Bergabung?</h2>
        <p class="text-blue-100 text-lg mb-8 max-w-2xl mx-auto">Hubungi sekolah kami untuk informasi lebih lanjut tentang proses pendaftaran dan kurikulum kami.</p>
        <a href="/" class="inline-flex items-center gap-2 bg-white text-blue-600 hover:bg-blue-50 px-8 py-3 rounded-lg font-semibold transition">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            Hubungi Kami
        </a>
    </div>
</section>

@endsection

