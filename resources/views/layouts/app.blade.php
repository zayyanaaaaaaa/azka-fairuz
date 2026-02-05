<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SMK Nusa Bangsa') }}</title>

    <!-- Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen bg-white">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg sticky top-0 z-50">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <a href="/" class="flex items-center gap-2 hover:opacity-80 transition">
                        <div class="bg-gray-900 text-white px-3 py-2 rounded font-bold">NB</div>
                        <span class="font-bold text-lg text-gray-900">SMK AK Nusa Bangsa</span>
                    </a>
                    <ul class="hidden md:flex gap-8">
                        <li><a href="/" class="text-gray-700 hover:text-blue-600 transition font-medium">Beranda</a></li>
                        <li><a href="/#about" class="text-gray-700 hover:text-blue-600 transition font-medium">Profil</a></li>
                        <li><a href="/#jenjang" class="text-gray-700 hover:text-blue-600 transition font-medium">Program</a></li>
                        <li><a href="/#galeri" class="text-gray-700 hover:text-blue-600 transition font-medium">Galeri</a></li>
                        <li><a href="/#berita" class="text-gray-700 hover:text-blue-600 transition font-medium">Berita</a></li>
                    </ul>
                    <a href="/#contact" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition font-medium">Hubungi Kami </a>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12 mt-20">
            <div class="container mx-auto px-4">
                <div class="grid md:grid-cols-3 gap-12 mb-8">
                    <div>
                        <div class="flex items-center gap-2 mb-4">
                            <div class="bg-white text-gray-900 px-3 py-2 rounded font-bold text-sm">NB</div>
                            <span class="font-bold text-lg">SMK AK NUSA BANGSA</span>
                        </div>
                        <p class="text-gray-400">Mewujudkan pendidikan berkualitas yang dapat diakses oleh semua kalangan masyarakat.</p>
                    </div>
                    
                    <div>
                        <h4 class="font-bold text-lg mb-4">Tautan</h4>
                        <ul class="space-y-2 text-gray-400">
                            <li><a href="/" class="hover:text-white transition">Beranda</a></li>
                            <li><a href="#tentang-sekolah" class="hover:text-white transition scroll-smooth">Tentang Sekolah</a></li>
                            <li><a href="#program-studi" class="hover:text-white transition scroll-smooth">Program Studi</a></li>
                            <li><a href="#galeri" class="hover:text-white transition scroll-smooth">Galeri</a></li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="font-bold text-lg mb-4">Sosial Media</h4>
                        <div class="flex gap-6">
                            <a href="https://www.facebook.com/SMK.AKNB/" target="_blank" class="hover:opacity-80 transition" title="Facebook">
                                <img src="/image/communication.png" alt="Facebook" class="w-8 h-8 object-contain">
                            </a>
                            <a href="https://www.instagram.com/smkaknusabangsa/?hl=en" target="_blank" class="hover:opacity-80 transition" title="Instagram">
                                <img src="/image/instagram.png" alt="Instagram" class="w-8 h-8 object-contain">
                            </a>
                            <a href="https://www.youtube.com/@smkaknusabangsabogor2819" target="_blank" class="hover:opacity-80 transition" title="YouTube">
                                <img src="/image/youtube.png" alt="YouTube" class="w-8 h-8 object-contain">
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="border-t border-gray-800 pt-8 text-center text-gray-400">
                    <p>&copy; 2024 SMK AK Nusa Bangsa. Semua hak cipta dilindungi.</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
