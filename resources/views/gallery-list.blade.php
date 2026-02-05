@extends('layouts.app')

@section('content')
<!-- Breadcrumb -->
<section class="bg-gradient-to-r from-blue-50 to-indigo-50 py-4 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-2 text-gray-600">
            <a href="/" class="hover:text-blue-600 transition">Beranda</a>
            <span class="text-gray-400">•</span>
            <span class="text-blue-600 font-medium">Galeri Aktivitas</span>
        </div>
    </div>
</section>

<!-- Header -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Galeri Aktivitas</h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto">Potret kegiatan dan momen berharga siswa-siswi kami selama menjalani pendidikan.</p>
    </div>
</section>

<!-- Filter Category -->
<section class="py-8 bg-gray-50 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap gap-3 justify-center">
            <a href="{{ route('gallery.list') }}" class="px-6 py-2 rounded-full font-medium transition {{ request('category') === null ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-300' }}">
                Semua
            </a>
            <a href="{{ route('gallery.list', ['category' => 'Ekstrakurikuler']) }}" class="px-6 py-2 rounded-full font-medium transition {{ request('category') === 'Ekstrakurikuler' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-300' }}">
                Ekstrakurikuler
            </a>
            <a href="{{ route('gallery.list', ['category' => 'Lomba & Prestasi']) }}" class="px-6 py-2 rounded-full font-medium transition {{ request('category') === 'Lomba & Prestasi' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-300' }}">
                Lomba & Prestasi
            </a>
            <a href="{{ route('gallery.list', ['category' => 'MPLS']) }}" class="px-6 py-2 rounded-full font-medium transition {{ request('category') === 'MPLS' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-300' }}">
                MPLS
            </a>
            <a href="{{ route('gallery.list', ['category' => 'Study Tour']) }}" class="px-6 py-2 rounded-full font-medium transition {{ request('category') === 'Study Tour' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-100 border border-gray-300' }}">
                Study Tour
            </a>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-4">
        @php 
            $query = \App\Models\Gallery::orderBy('created_at', 'desc');
            
            if (request('category')) {
                $query->where('category', request('category'));
            }
            
            $galleries = $query->get();
        @endphp
        
        @if($galleries->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($galleries as $gallery)
                    @php
                        $images = is_array($gallery->image) ? $gallery->image : [$gallery->image];
                    @endphp
                    @foreach($images as $image)
                        @if($image)
                            <div class="group overflow-hidden rounded-lg shadow-md hover:shadow-xl transition duration-300 cursor-pointer"
                                 onclick="openModal('{{ asset('storage/' . $image) }}', '{{ $gallery->category }}')">
                                <div class="relative overflow-hidden h-64 bg-gray-200">
                                    <img src="{{ asset('storage/' . $image) }}" 
                                         alt="Galeri - {{ $gallery->category }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-300">
                                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/30 transition duration-300 flex items-center justify-center">
                                        <span class="text-white text-xl opacity-0 group-hover:opacity-100 transition duration-300">👁️ Lihat</span>
                                    </div>
                                </div>
                                <div class="p-3 bg-white">
                                    <p class="text-sm text-gray-600">{{ $gallery->category }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $gallery->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                        @endif
                    @endforeach
                @endforeach
            </div>
        @else
            <div class="text-center py-20">
                <p class="text-gray-500 text-lg">Galeri belum ada. Silakan tambahkan dari admin panel.</p>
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

<!-- Modal Preview -->
<div id="galleryModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4" onclick="closeModal(event)">
    <div class="relative max-w-4xl w-full max-h-[90vh] bg-white rounded-lg overflow-hidden" onclick="event.stopPropagation()">
        <!-- Close Button -->
        <button onclick="closeModal()" class="absolute top-4 right-4 z-10 w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-100 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Image Container -->
        <div class="flex items-center justify-center bg-gray-900 max-h-[85vh]">
            <img id="modalImage" src="" alt="Preview" class="w-full h-auto object-contain">
        </div>

        <!-- Image Info -->
        <div class="bg-white p-6 border-t">
            <p class="text-gray-700 font-medium">Kategori: <span id="modalCategory" class="text-blue-600"></span></p>
        </div>
    </div>
</div>

<script>
function openModal(imageSrc, category) {
    document.getElementById('modalImage').src = imageSrc;
    document.getElementById('modalCategory').textContent = category;
    document.getElementById('galleryModal').classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}

function closeModal(event) {
    // Jika event ada dan target adalah modal itu sendiri, baru tutup
    if (event && event.target !== document.getElementById('galleryModal')) {
        return;
    }
    document.getElementById('galleryModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal dengan tombol Escape
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeModal();
    }
});
</script>

@endsection
