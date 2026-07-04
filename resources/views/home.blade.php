<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SmartInventory - Universitas Muhammadiyah Bogor Raya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        
        :root {
            --brand-maroon: #6b0f1a;
            --brand-maroon-dark: #4a0a12;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .bg-maroon { background-color: var(--brand-maroon); }
        .text-maroon { color: var(--brand-maroon); }
        
        /* Shadow mewah untuk card */
        .card-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        .card-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Nav Link Hover & Active */
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -4px;
            left: 0;
            background-color: white;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after, .nav-link-active::after {
            width: 100%;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: var(--brand-maroon); border-radius: 10px; }
    </style>
</head>
<body class="antialiased text-gray-800">

    <!-- ========================================== -->
    <!-- NAVBAR (SUPER RAPIH & HAMBURGER AMAN)      -->
    <!-- ========================================== -->
    <!-- GANTI TAG <nav> BAWAAN MENJADI INI -->
<nav class="fixed w-full top-0 z-50 text-white bg-gradient-to-r from-[#38060c] via-[#6b0f1a] to-[#38060c] border-b border-white/10 shadow-[0_10px_30px_-10px_rgba(0,0,0,0.5)]">

<!-- 1. Ganti 'container mx-auto' jadi 'w-full' dan perbesar padding kiri (px-6 lg:px-12) biar mentok -->
        <div class="w-full px-6 lg:px-12 py-3 lg:py-4 flex justify-between items-center">
            
            <!-- 2. Logo & Title (Polos Total, Rapat Kiri) -->
            <div class="flex items-center space-x-3 cursor-pointer" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                
                <img src="{{ asset('images/logo.png') }}" alt="Logo UMBARA" class="w-[45px] h-[45px] object-contain drop-shadow-sm">
                
                <div class="pt-0.5">
                    <h1 class="font-extrabold text-xl tracking-tight leading-none text-white">SmartInventory</h1>
                    <p class="text-[9px] opacity-80 uppercase tracking-widest font-semibold hidden sm:block mt-1 text-white/80">Universitas Muhammadiyah Bogor Raya</p>
                </div>
            </div>



            <!-- Desktop Menu Links (Rapih & Sejajar) -->
            <div class="hidden lg:flex items-center space-x-8 font-medium text-sm">
                <a href="#beranda" class="nav-link nav-link-active">Beranda</a>
                <a href="#informasi" class="nav-link opacity-80 hover:opacity-100">Informasi</a>
                <a href="#panduan" class="nav-link opacity-80 hover:opacity-100">Panduan</a>
                <a href="#tentang-kami" class="nav-link opacity-80 hover:opacity-100">Tentang Kami</a>
                <a href="#bantuan" class="nav-link opacity-80 hover:opacity-100">Bantuan</a>
            </div>

            <!-- Action Buttons & Hamburger -->
            <div class="flex items-center space-x-2 md:space-x-3">
                <a href="/auth" class="hidden sm:inline-block px-4 py-2 border border-white/50 rounded-lg text-xs md:text-sm font-bold hover:bg-white hover:text-maroon transition-colors duration-300">
                    Masuk
                </a>
                <a href="/auth?mode=register" class="inline-block px-4 py-2 bg-white text-maroon rounded-lg text-xs md:text-sm font-bold hover:bg-gray-100 transition-colors duration-300 shadow-sm">
                    Daftar
                </a>
                
                <!-- Hamburger Button for Mobile -->
                <button id="hamburger-btn" class="lg:hidden p-2 text-white hover:bg-white/10 rounded-md focus:outline-none ml-1 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden lg:hidden absolute top-full left-0 w-full bg-[#5C0810] border-t border-white/10 shadow-xl flex-col">
            <div class="px-4 py-3 space-y-2">
                <a href="#beranda" class="block px-4 py-3 rounded-lg text-sm font-medium text-white hover:bg-white/10 nav-link-mobile">Beranda</a>
                <a href="#informasi" class="block px-4 py-3 rounded-lg text-sm font-medium text-white hover:bg-white/10 nav-link-mobile">Informasi</a>
                <a href="#panduan" class="block px-4 py-3 rounded-lg text-sm font-medium text-white hover:bg-white/10 nav-link-mobile">Panduan</a>
                <a href="#tentang-kami" class="block px-4 py-3 rounded-lg text-sm font-medium text-white hover:bg-white/10 nav-link-mobile">Tentang Kami</a>
                <a href="#bantuan" class="block px-4 py-3 rounded-lg text-sm font-medium text-white hover:bg-white/10 nav-link-mobile">Bantuan</a>
                <a href="/auth" class="block sm:hidden px-4 py-3 mt-2 text-center rounded-lg text-sm font-bold bg-white/10 text-white hover:bg-white hover:text-maroon transition">Masuk Akun</a>
            </div>
        </div>
    </nav>

    <!-- ========================================== -->
    <!-- HERO SECTION (TEKS PAS, FOTO FADE MENTOK)  -->
    <!-- ========================================== -->
    <!-- Jarak atas (pt-32) ditambahkan karena navbar sekarang 'fixed' -->
    <!-- Padding top dikurangi drastis dari pt-32/lg:pt-40 menjadi pt-20/lg:pt-24 biar posisinya naik -->
<section id="beranda" class="relative bg-white pt-20 pb-12 lg:pt-24 lg:pb-20 overflow-hidden">
        
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="{{ asset('images/image.png') }}" alt="Background Hero" class="absolute inset-0 w-full h-full object-cover object-[75%_top]">
            
            <!-- Gradasi agar teks terbaca -->
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/90 to-transparent w-full lg:w-[85%]"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-white to-transparent w-[50%]"></div>

            <!-- Gradasi Bawah agar foto memudar rapi di bawah statistik -->
            <div class="absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-white via-white/80 to-transparent"></div>
        </div>

        <div class="container mx-auto px-4 md:px-8 relative z-20">
            <div class="max-w-2xl">
                <div class="inline-block bg-red-50 text-maroon font-bold px-4 py-1.5 rounded-full text-[10px] sm:text-[11px] mb-6 tracking-widest uppercase border border-red-100 shadow-sm">
                    Sistem Peminjaman Sarana & Prasarana Kampus
                </div>

                <!-- Ukuran Font disesuaikan agar tidak kebesaran di HP -->
                <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-gray-900 leading-[1.1] mb-6 tracking-tight drop-shadow-sm">
                    Pinjam Sarana<br>
                    <span class="text-maroon">Kampus</span><br>
                    Mudah, Cepat,<br>
                    Transparan
                </h1>

                <p class="text-gray-600 text-base md:text-lg mb-10 leading-relaxed max-w-lg font-medium">
                    SmartInventory Universitas Muhammadiyah Bogor Raya memudahkan mahasiswa dalam meminjam serta mengelola sarana kampus secara digital.
                </p>

                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 mb-12">
                    <a href="/auth" class="bg-maroon hover:bg-maroon-dark text-white px-8 py-4 rounded-xl font-bold transition-all flex items-center justify-center shadow-lg text-sm group">
                        Mulai Pinjam Sekarang
                        <svg class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                    <a href="https://youtu.be/YNn5mO-OfWI?si=32qBA16gO6FLHal4" target="_blank" class="bg-white/80 backdrop-blur-md hover:bg-white text-gray-800 border border-gray-200 px-8 py-4 rounded-xl font-bold transition-all flex items-center justify-center shadow-md text-sm">
                        <svg class="w-5 h-5 mr-2 text-maroon" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                        Lihat Cara Kerja
                    </a>
                </div>
                
                <!-- Statistik Mentok -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-5 md:p-6 bg-white/80 backdrop-blur-md rounded-3xl border border-white/50 shadow-xl">
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-white rounded-xl shadow-sm border border-gray-100">
                            <svg class="w-5 h-5 text-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xl md:text-2xl font-black text-gray-900">100+</p>
                            <p class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Pengguna</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-white rounded-xl shadow-sm border border-gray-100">
                            <svg class="w-5 h-5 text-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        </div>
                        <div>
                            <p class="text-xl md:text-2xl font-black text-gray-900">20+</p>
                            <p class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Barang</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-white rounded-xl shadow-sm border border-gray-100">
                            <svg class="w-5 h-5 text-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xl md:text-2xl font-black text-gray-900">98%</p>
                            <p class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Sukses</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="p-2.5 bg-white rounded-xl shadow-sm border border-gray-100">
                            <svg class="w-5 h-5 text-maroon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-xl md:text-2xl font-black text-gray-900">24/7</p>
                            <p class="text-[9px] text-gray-500 font-bold uppercase tracking-wider">Support</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- INFORMASI SECTION -->
    <!-- ========================================== -->
    <section id="informasi" class="py-24 bg-[#f8f9fa] border-t border-gray-200/50">
        <div class="container mx-auto px-4 md:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-extrabold text-maroon mb-4">Informasi Layanan</h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Kami menyediakan berbagai kemudahan untuk membantu operasional peminjaman sarana di lingkungan kampus.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="bg-white p-8 rounded-3xl card-shadow flex flex-col items-center text-center group cursor-pointer border border-gray-100 hover:border-maroon/30">
                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-maroon transition-colors duration-300 shadow-sm">
                        <svg class="w-8 h-8 text-maroon group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Informasi Layanan</h3>
                    <p class="text-sm text-gray-500 mb-8 leading-relaxed flex-grow">Informasi lengkap tentang layanan peminjaman sarana kampus.</p>
                    <div class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center group-hover:border-maroon group-hover:text-maroon transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
                <!-- Card 2 -->
                <div class="bg-white p-8 rounded-3xl card-shadow flex flex-col items-center text-center group cursor-pointer border border-gray-100 hover:border-maroon/30" onclick="document.getElementById('panduan').scrollIntoView()">
                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-maroon transition-colors duration-300 shadow-sm">
                        <svg class="w-8 h-8 text-maroon group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Panduan Penggunaan</h3>
                    <p class="text-sm text-gray-500 mb-8 leading-relaxed flex-grow">Pelajari cara menggunakan sistem peminjaman dengan mudah.</p>
                    <div class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center group-hover:border-maroon group-hover:text-maroon transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
                <!-- Card 3 -->
                <div class="bg-white p-8 rounded-3xl card-shadow flex flex-col items-center text-center group cursor-pointer border border-gray-100 hover:border-maroon/30">
                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-maroon transition-colors duration-300 shadow-sm">
                        <svg class="w-8 h-8 text-maroon group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Syarat & Ketentuan</h3>
                    <p class="text-sm text-gray-500 mb-8 leading-relaxed flex-grow">Ketentuan dan kebijakan dalam peminjaman sarana kampus.</p>
                    <div class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center group-hover:border-maroon group-hover:text-maroon transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
                <!-- Card 4 -->
                <div class="bg-white p-8 rounded-3xl card-shadow flex flex-col items-center text-center group cursor-pointer border border-gray-100 hover:border-maroon/30" onclick="document.getElementById('bantuan').scrollIntoView()">
                    <div class="w-16 h-16 bg-red-50 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-maroon transition-colors duration-300 shadow-sm">
                        <svg class="w-8 h-8 text-maroon group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Hubungi Kami</h3>
                    <p class="text-sm text-gray-500 mb-8 leading-relaxed flex-grow">Butuh bantuan? Kami siap membantu Anda kapan saja.</p>
                    <div class="w-10 h-10 rounded-full border border-gray-200 flex items-center justify-center group-hover:border-maroon group-hover:text-maroon transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- PANDUAN SECTION -->
    <!-- ========================================== -->
    <section id="panduan" class="py-24 bg-white border-y border-gray-100">
        <div class="container mx-auto px-4 md:px-8">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-extrabold text-maroon mb-12 text-center">Panduan Peminjaman</h2>
                <div class="space-y-6">
                    <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center p-8 bg-gray-50/50 border border-gray-100 rounded-3xl shadow-sm hover:shadow-md hover:border-red-100 transition duration-300">
                        <div class="flex-shrink-0 w-16 h-16 bg-maroon text-white rounded-2xl flex items-center justify-center font-black text-2xl shadow-lg shadow-maroon/20">1</div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-xl mb-2">Cari Barang</h4>
                            <p class="text-gray-500 leading-relaxed">Pilih kategori sarana atau prasarana yang ingin Anda pinjam melalui dashboard sistem SmartInventory dengan mudah dan cepat.</p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center p-8 bg-gray-50/50 border border-gray-100 rounded-3xl shadow-sm hover:shadow-md hover:border-red-100 transition duration-300">
                        <div class="flex-shrink-0 w-16 h-16 bg-maroon text-white rounded-2xl flex items-center justify-center font-black text-2xl shadow-lg shadow-maroon/20">2</div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-xl mb-2">Ajukan Permohonan</h4>
                            <p class="text-gray-500 leading-relaxed">Isi formulir peminjaman secara digital termasuk durasi waktu dan alasan peminjaman fasilitas tanpa perlu repot mencetak kertas.</p>
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-6 items-start sm:items-center p-8 bg-gray-50/50 border border-gray-100 rounded-3xl shadow-sm hover:shadow-md hover:border-red-100 transition duration-300">
                        <div class="flex-shrink-0 w-16 h-16 bg-maroon text-white rounded-2xl flex items-center justify-center font-black text-2xl shadow-lg shadow-maroon/20">3</div>
                        <div>
                            <h4 class="font-bold text-gray-900 text-xl mb-2">Verifikasi & Ambil</h4>
                            <p class="text-gray-500 leading-relaxed">Tunggu notifikasi persetujuan dari admin. Jika disetujui, Anda bisa langsung mengambil barang di lokasi yang telah ditentukan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- TENTANG KAMI SECTION (FOTO DIHAPUS SESUAI PERMINTAAN) -->
    <!-- ========================================== -->
    <section id="tentang-kami" class="py-24 bg-red-50/30">
        <div class="container mx-auto px-4 md:px-8 text-center">
            <!-- Menghapus div logo dari sini -->
            <h2 class="text-3xl md:text-4xl font-extrabold text-maroon mb-6">Tentang SmartInventory</h2>
            <p class="text-gray-600 text-lg max-w-3xl mx-auto leading-relaxed font-medium">
                SmartInventory adalah inisiatif resmi dari Universitas Muhammadiyah Bogor Raya untuk mendigitalisasi pengelolaan aset kampus. Kami berkomitmen untuk memberikan transparansi, efisiensi, dan kemudahan akses bagi seluruh civitas akademika dalam menggunakan fasilitas pendukung pendidikan.
            </p>
        </div>
    </section>

    <!-- ========================================== -->
    <!-- FOOTER / BANTUAN (DENGAN LOGO SOSMED PASTI MUNCUL) -->
    <!-- ========================================== -->
    <footer id="bantuan" class="bg-[#5a0c16] text-white pt-20 pb-10">
        <div class="container mx-auto px-4 md:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 lg:gap-8 pb-12 border-b border-white/20">
                
                <div class="flex flex-col pr-4">
                    <svg class="w-10 h-10 text-white/30 mb-5" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/></svg>
                    <p class="italic text-[13px] text-gray-200 leading-relaxed mb-6 font-normal">
                        "Teknologi memudahkan, SmartInventory memberi solusi terbaik untuk kampus."
                    </p>
                    <p class="text-[13px] font-bold text-white">— Universitas Muhammadiyah Bogor Raya</p>
                </div>

                <div class="flex flex-col">
                    <h4 class="font-bold text-[16px] mb-6 text-white uppercase tracking-wider">Alamat Kampus</h4>
                    <div class="flex items-start space-x-4">
                        <div class="bg-white/10 p-2.5 rounded-full flex-shrink-0 mt-1">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <p class="text-[14px] text-gray-200 leading-relaxed">
                            Jl. Raya Leuwiliang No.106,<br>
                            Leuwiliang, Bogor,<br>
                            Jawa Barat 16640
                        </p>
                    </div>
                </div>

                <div class="flex flex-col">
                    <h4 class="font-bold text-[16px] mb-6 text-white uppercase tracking-wider">Hubungi Kami</h4>
                    <div class="flex items-center space-x-4 mb-5">
                        <div class="bg-white/10 p-2.5 rounded-full flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="text-[14px] text-gray-200">info@umbara.ac.id</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="bg-white/10 p-2.5 rounded-full flex-shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <p class="text-[14px] text-gray-200">62-886-997-66</p>
                    </div>
                </div>

                <!-- IKON SOSIAL MEDIA (MENGGUNAKAN SVG LANGSUNG AGAR PASTI MUNCUL) -->
                <div class="flex flex-col">
                    <h4 class="font-bold text-[16px] mb-6 text-white uppercase tracking-wider">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <!-- Instagram -->
                        <a href="https://www.instagram.com/umbogorraya" target="_blank" class="w-11 h-11 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white hover:text-[#7B0B16] transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 1.76-6.98 6.208-.058 1.281-.072 1.689-.072 4.947s.014 3.666.072 4.947c.2 4.45 2.625 6.008 6.98 6.208 1.28.058 1.688.072 4.947.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-1.758 6.979-6.208.059-1.28.073-1.689.073-4.947 0-3.258-.014-3.667-.072-4.947-.196-4.451-2.625-6.009-6.98-6.208-1.28-.058-1.689-.072-4.948-.072zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <!-- YouTube -->
                        <a href="https://youtube.com/@umbogorraya" target="_blank" class="w-11 h-11 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white hover:text-[#7B0B16] transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                        <!-- Facebook -->
                        <a href="#" class="w-11 h-11 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white hover:text-[#7B0B16] transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                        </a>
                        <!-- TikTok -->
                        <a href="https://www.tiktok.com/@umbogorraya" target="_blank" class="w-11 h-11 rounded-full border border-white/30 flex items-center justify-center text-white hover:bg-white hover:text-[#7B0B16] transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/></svg>
                        </a>
                    </div>
                </div>

            </div>
            
            <div class="flex flex-col md:flex-row justify-between items-center mt-8 text-[12px] text-white/60 font-medium">
                <p>© 2026 SmartInventory UMBARA. All rights reserved.</p>
                <p class="mt-3 md:mt-0">Sistem Peminjaman Sarana & Prasarana Kampus</p>
            </div>
        </div>
    </footer>

    <!-- SCRIPT -->
    <script>
        // Script untuk Hamburger Menu HP
        const hamburgerBtn = document.getElementById('hamburger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileLinks = document.querySelectorAll('.nav-link-mobile');

        // Toggle menu buka/tutup
        hamburgerBtn.addEventListener('click', () => {
            if (mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.remove('hidden');
                mobileMenu.classList.add('flex');
            } else {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('flex');
            }
        });

        // Tutup menu otomatis kalau link diklik
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenu.classList.remove('flex');
            });
        });

        // Update indikator navbar saat scroll
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section, footer');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (window.scrollY >= (sectionTop - 150)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('nav-link-active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('nav-link-active');
                }
            });

});
    </script>

    <!-- MULAI DARI SINI: Panggil komponen chatbot-nya -->
    @include('components.chatbot')
    <!-- SELESAI -->

</body>
</html>