<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel Store') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gray-50 text-gray-900 font-sans">
        
        <nav class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center shadow-lg shadow-indigo-200">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </div>
                        <span class="text-xl font-bold tracking-tight uppercase text-gray-800">{{ config('app.name', 'Laravel') }}</span>
                    </div>

                    <div class="flex items-center gap-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="text-sm font-semibold text-gray-600 hover:text-indigo-600 transition">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-indigo-600 transition">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-5 py-2 rounded-full text-sm font-semibold hover:bg-indigo-700 transition shadow-md shadow-indigo-100">Mulai Belanja</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <main class="relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
                <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
                    
                    <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-6 lg:text-left">
                        <span class="inline-block px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-indigo-600 uppercase bg-indigo-50 rounded-full">
                            Toko Online Masa Kini
                        </span>
                        <h1 class="text-4xl font-extrabold tracking-tight text-gray-900 sm:text-6xl">
                            Belanja Produk <span class="text-indigo-600">Terbaik</span> Dengan Sekali Klik.
                        </h1>
                        <p class="mt-6 text-lg text-gray-500 leading-relaxed">
                            Dapatkan berbagai macam kategori produk mulai dari elektronik hingga fashion dengan harga kompetitif dan pengiriman super cepat.
                        </p>
                        
                        <div class="mt-10 flex flex-col sm:flex-row sm:justify-center lg:justify-start gap-4">
                            <a href="{{ route('register') }}" class="flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-indigo-600 border border-transparent rounded-xl hover:bg-indigo-700 transition shadow-xl shadow-indigo-200">
                                Daftar Sekarang
                            </a>
                            <a href="#fitur" class="flex items-center justify-center px-8 py-4 text-base font-bold text-gray-700 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 transition">
                                Pelajari Fitur
                            </a>
                        </div>
                    </div>

                    <div class="mt-16 lg:mt-0 lg:col-span-6 relative">
                        <div class="relative mx-auto w-full max-w-[500px] lg:max-w-none">
                            <div class="absolute -top-10 -left-10 w-40 h-40 bg-indigo-100 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse"></div>
                            <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-purple-100 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-pulse delay-700"></div>
                            
                            <div class="relative bg-white rounded-3xl shadow-2xl p-4 overflow-hidden border border-gray-100">
                                <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&q=80&w=800" alt="Dashboard Preview" class="rounded-2xl shadow-inner">
                                
                                <div class="absolute bottom-10 -left-6 bg-white p-4 rounded-2xl shadow-xl border border-gray-50 flex items-center gap-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-400 font-semibold uppercase tracking-wider">Transaksi</p>
                                        <p class="text-lg font-bold text-gray-800">Stok Aman</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <section id="fitur" class="bg-white py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl font-bold text-gray-900">Mengapa Memilih Kami?</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                    <div class="p-8 rounded-2xl hover:bg-gray-50 transition">
                        <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-xl italic font-serif">1</div>
                        <h3 class="text-xl font-bold mb-2">Master Produk</h3>
                        <p class="text-gray-500">Manajemen produk dan kategori yang sangat mudah digunakan.</p>
                    </div>
                    <div class="p-8 rounded-2xl hover:bg-gray-50 transition">
                        <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-xl italic font-serif">2</div>
                        <h3 class="text-xl font-bold mb-2">Validasi Stok</h3>
                        <p class="text-gray-500">Sistem otomatis mencegah pesanan jika stok sudah habis.</p>
                    </div>
                    <div class="p-8 rounded-2xl hover:bg-gray-50 transition">
                        <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-xl italic font-serif">3</div>
                        <h3 class="text-xl font-bold mb-2">Laporan Detail</h3>
                        <p class="text-gray-500">Pantau semua transaksi Anda dengan statistik yang akurat.</p>
                    </div>
                </div>
            </div>
        </section>

        <footer class="py-10 text-center text-gray-400 text-sm">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Built with Laravel & ❤️
        </footer>
    </body>
</html>