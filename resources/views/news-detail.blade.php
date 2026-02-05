@extends('layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="bg-gradient-to-r from-blue-50 to-indigo-50 py-4 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-2 text-gray-600">
            <a href="/" class="hover:text-blue-600 transition">Beranda</a>
            <span class="text-gray-400">•</span>
            <a href="{{ route('news.list') }}" class="hover:text-blue-600 transition">Berita Terbaru</a>
            <span class="text-gray-400">•</span>
            <span class="text-blue-600 font-medium">{{ $news->title }}</span>
        </div>
    </div>
</section>

<!-- Article Header -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="mb-6">
            <span class="text-sm font-bold text-white bg-blue-600 px-3 py-1 rounded inline-block">{{ $news->category }}</span>
            <span class="text-sm text-gray-500 ml-4">{{ $news->created_at->format('d M Y') }}</span>
        </div>
        
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">{{ $news->title }}</h1>
        
        <div class="h-96 mb-8 rounded-lg overflow-hidden shadow-lg">
            <img src="{{ asset('storage/' . $news->image) }}" alt="{{ $news->title }}" class="w-full h-full object-cover">
        </div>
    </div>
</section>

<!-- Article Content -->
<section class="py-12 bg-gray-50">
    <div class="container mx-auto px-4 max-w-3xl">
        <div class="bg-white rounded-lg p-8 shadow-md">
            <div class="prose prose-lg max-w-none">
                <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $news->description }}</p>
            </div>
            
            <div class="mt-12 pt-8 border-t border-gray-200">
                <a href="{{ route('news.list') }}" class="inline-flex items-center text-blue-600 font-semibold hover:text-blue-800 transition">
                    ← Kembali ke Berita
                </a>
            </div>
        </div>
    </div>
</section>

<!-- More News Section -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold mb-12">Berita Lainnya</h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            @foreach(\App\Models\News::where('id', '!=', $news->id)->orderBy('created_at', 'desc')->take(3)->get() as $otherNews)
            <div class="bg-gray-50 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition">
                <div class="h-48 overflow-hidden">
                    <img src="{{ asset('storage/' . $otherNews->image) }}" alt="{{ $otherNews->title }}" class="w-full h-full object-cover hover:scale-110 transition duration-300">
                </div>
                
                <div class="p-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-xs font-bold text-white bg-blue-600 px-3 py-1 rounded">{{ $otherNews->category }}</span>
                        <span class="text-xs text-gray-500">{{ $otherNews->created_at->format('d M Y') }}</span>
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $otherNews->title }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ $otherNews->description }}</p>
                    
                    <a href="{{ route('news.detail', ['id' => $otherNews->id, 'slug' => Str::slug($otherNews->title)]) }}" class="inline-block text-blue-600 font-semibold hover:text-blue-800 transition">
                        Baca selengkapnya →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
