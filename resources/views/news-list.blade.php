@extends('layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="bg-gradient-to-r from-blue-50 to-indigo-50 py-4 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-2 text-gray-600">
            <a href="/" class="hover:text-blue-600 transition">Beranda</a>
            <span class="text-gray-400">•</span>
            <span class="text-blue-600 font-medium">Berita Terbaru</span>
        </div>
    </div>
</section>

<!-- Header -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Berita Terbaru</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Informasi terkini dan pengumuman penting dari sekolah kami.</p>
    </div>
</section>

<!-- News Grid -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        @php 
            $selectedCategory = request('category');
            $dbCategories = \App\Models\News::select('category')->distinct()->orderBy('category')->pluck('category')->toArray();
            $defaultCategories = ['Prestasi', 'Informasi', 'Kegiatan'];
            $allCategories = array_values(array_unique(array_merge($defaultCategories, $dbCategories)));
            $newsList = $selectedCategory 
                ? \App\Models\News::where('category', $selectedCategory)->orderBy('created_at', 'desc')->get()
                : \App\Models\News::orderBy('created_at', 'desc')->get();
        @endphp
        
        <!-- Category Filter Select -->
        <div class="mb-12">
            <select onchange="window.location.href = this.value" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 font-medium focus:outline-none focus:ring-2 focus:ring-blue-600">
                <option value="{{ route('news.list') }}" {{ !$selectedCategory ? 'selected' : '' }}>Semua Kategori</option>
                @foreach($allCategories as $category)
                    <option value="{{ route('news.list', ['category' => $category]) }}" {{ $selectedCategory === $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                @endforeach
            </select>
        </div>
        
        @if($newsList->count() > 0)
            <div class="grid md:grid-cols-3 gap-8">
                @foreach($newsList as $news)
                <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-lg transition duration-300">
                    <div class="h-48 overflow-hidden">
                        <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover hover:scale-110 transition duration-300">
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-xs font-bold text-white bg-blue-600 px-3 py-1 rounded">{{ $news->category }}</span>
                            <span class="text-xs text-gray-500">{{ $news->created_at->format('d M Y') }}</span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $news->title }}</h3>
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ $news->description }}</p>
                        
                        <a href="{{ route('news.detail', ['id' => $news->id, 'slug' => Str::slug($news->title)]) }}" class="inline-block text-blue-600 font-semibold hover:text-blue-800 transition">
                            Baca selengkapnya →
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <p class="text-gray-500 text-lg">Tidak ada berita untuk kategori ini.</p>
                <a href="{{ route('news.list') }}" class="inline-block mt-4 text-blue-600 font-semibold hover:text-blue-800 transition">
                    Lihat semua berita →
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Back Button -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4 text-center">
        <a href="/" class="inline-block px-6 py-3 bg-gray-900 text-white font-bold rounded-lg hover:bg-gray-800 transition">
            ← Kembali ke Beranda
        </a>
    </div>
</section>
@endsection
