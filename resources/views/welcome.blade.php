<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartInventory - Universitas Muhammadiyah Bogor Raya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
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
        }

        .bg-maroon { background-color: var(--brand-maroon); }
        .text-maroon { color: var(--brand-maroon); }
        .border-maroon { border-color: var(--brand-maroon); }
        
        .hero-gradient {
            background: linear-gradient(90deg, rgba(255,255,255,1) 40%, rgba(255,255,255,0.7) 60%, rgba(255,255,255,0) 100%);
        }

        .card-shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-shadow:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        /* Nav Link Active State */
        .nav-link-active {
            border-bottom: 2px solid white;
            padding-bottom: 4px;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: var(--brand-maroon);
            border-radius: 10px;
        }

        /* Pointer fix untuk icon di dalam button */
        i, svg {
            pointer-events: none;
        }

        /* ========================================================== */
        /* KUSTOMISASI CSS UNTUK TOMBOL ASISTEN AI */
        /* ========================================================== */
        
        /* Animasi Glow Berdenyut Halus (Idle) */
        @keyframes pulse-ai-glow {
            0% { box-shadow: 0 0 15px rgba(122, 16, 32, 0.35); }
            50% { box-shadow: 0 0 25px rgba(122, 16, 32, 0.65); }
            100% { box-shadow: 0 0 15px rgba(122, 16, 32, 0.35); }
        }

        .ai-btn-glow {
            animation: pulse-ai-glow 3s infinite ease-in-out;
        }

        /* Bentuk Capsule dengan Cut Corner Kanan */
        .ai-cut-corner {
            clip-path: polygon(0 0, 92% 0, 100% 25%, 100% 75%, 92% 100%, 0 100%);
            border-top-left-radius: 9999px;
            border-bottom-left-radius: 9999px;
        }
    </style>
</head>
<body class="overflow-x-hidden">

    <div id="landing-page" class="relative z-10">
        <nav class="bg-maroon text-white sticky top-0 z-50 px-4 md:px-12 py-3 shadow-lg">
            <div class="container mx-auto flex justify-between items-center">
                <div class="flex items-center space-x-3 cursor-pointer" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1599305090598-fe179d501227?q=80&w=100&h=100&auto=format&fit=crop" alt="Logo UMARA" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="font-bold text-lg leading-tight">SmartInventory</h1>
                        <p class="text-[10px] opacity-80 uppercase tracking-wider font-medium">Universitas Muhammadiyah Bogor Raya</p>
                    </div>
                </div>

                <div class="hidden lg:flex space-x-8 font-medium text-sm">
                    <a href="#beranda" class="hover:opacity-80 transition nav-link">Beranda</a>
                    <a href="#informasi" class="hover:opacity-80 transition nav-link">Informasi</a>
                    <a href="#panduan" class="hover:opacity-80 transition nav-link">Panduan</a>
                    <a href="#tentang-kami" class="hover:opacity-80 transition nav-link">Tentang Kami</a>
                    <a href="#bantuan" class="hover:opacity-80 transition nav-link">Bantuan</a>
                </div>

                <div class="flex items-center space-x-3">
                    <a href="{{ route('login') }}" class="px-5 py-1.5 border border-white rounded-md text-sm font-semibold hover:bg-white hover:text-maroon transition duration-300">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-1.5 bg-white text-maroon rounded-md text-sm font-semibold hover:bg-opacity-90 transition duration-300">
                        Daftar
                    </a>
                </div>
            </div>
        </nav>

        <section id="beranda" class="relative min-h-[550px] flex items-center overflow-hidden bg-white">
            <div class="absolute inset-0 z-0">
                <img src="https://images.unsplash.com/photo-1562774053-701939374585?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Gedung Kampus" class="w-full h-full object-cover object-right">
                <div class="absolute inset-0 hero-gradient"></div>
            </div>

            <div class="absolute top-10 right-10 hidden xl:block z-10 opacity-90">
                 <div class="text-right">
                    <img src="https://images.unsplash.com/photo-1599305090598-fe179d501227?q=80&w=200&h=200&auto=format&fit=crop" alt="Logo UMARA Besar" class="ml-auto w-32 mb-2">
                    <p class="text-maroon font-bold text-sm tracking-tighter uppercase">Universitas Muhammadiyah<br>Bogor Raya</p>
                 </div>
            </div>

            <div class="container mx-auto px-4 md:px-12 relative z-10 py-16">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-1.5 bg-red-100 text-maroon text-[11px] font-bold rounded-full mb-6 uppercase tracking-widest border border-red-200">
                        Sistem Peminjaman Sarana & Prasarana Kampus
                    </span>
                    <h2 class="text-4xl md:text-6xl font-extrabold text-maroon leading-tight mb-6">
                        Pinjam Sarana Kampus <br>
                        <span class="text-black opacity-90">Mudah, Cepat, Transparan</span>
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-10 max-w-lg">
                        SmartInventory Universitas Muhammadiyah Bogor Raya memudahkan mahasiswa, dosen, dan staf dalam meminjam serta mengelola sarana kampus secara digital.
                    </p>

                    <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-maroon text-white rounded-lg font-bold flex items-center justify-center hover:bg-maroon-dark transition shadow-lg group inline-flex">
                            Mulai Pinjam Sekarang
                            <i data-lucide="arrow-right" class="ml-2 w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="https://youtu.be/YNn5mO-OfWI?si=32qBA16gO6FLHal4" target="_blank" class="px-8 py-4 bg-white border border-gray-200 text-gray-800 rounded-lg font-bold flex items-center justify-center hover:bg-gray-50 transition shadow-sm inline-flex">
                            <i data-lucide="play-circle" class="mr-2 w-5 h-5 text-maroon"></i>
                            Lihat Cara Kerja
                        </a>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mt-16 pt-10 border-t border-gray-100">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-red-50 rounded-lg"><i data-lucide="users" class="w-6 h-6 text-maroon"></i></div>
                            <div>
                                <p class="text-xl font-bold">2.500+</p>
                                <p class="text-xs text-gray-500 font-medium">Pengguna Aktif</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-red-50 rounded-lg"><i data-lucide="package" class="w-6 h-6 text-maroon"></i></div>
                            <div>
                                <p class="text-xl font-bold">1.200+</p>
                                <p class="text-xs text-gray-500 font-medium">Barang Tersedia</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-red-50 rounded-lg"><i data-lucide="check-circle" class="w-6 h-6 text-maroon"></i></div>
                            <div>
                                <p class="text-xl font-bold">98%</p>
                                <p class="text-xs text-gray-500 font-medium">Peminjaman Sukses</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-red-50 rounded-lg"><i data-lucide="headset" class="w-6 h-6 text-maroon"></i></div>
                            <div>
                                <p class="text-xl font-bold">24/7</p>
                                <p class="text-xs text-gray-500 font-medium">Layanan Support</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="informasi" class="py-20 bg-[#fdfdfd]">
            <div class="container mx-auto px-4 md:px-12">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-maroon mb-2">Informasi Layanan</h2>
                    <p class="text-gray-500 max-w-xl mx-auto">Kami menyediakan berbagai kemudahan untuk membantu operasional peminjaman sarana di lingkungan kampus.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-xl card-shadow flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mb-5 group-hover:bg-maroon group-hover:text-white transition-colors duration-300">
                            <i data-lucide="info" class="w-7 h-7 text-maroon group-hover:text-white"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Informasi Layanan</h3>
                        <p class="text-xs text-gray-500 mb-6 leading-relaxed">Informasi lengkap tentang layanan peminjaman sarana kampus.</p>
                        <i data-lucide="chevron-right" class="w-4 h-4 mt-auto"></i>
                    </div>
                    <div class="bg-white p-6 rounded-xl card-shadow flex flex-col items-center text-center group cursor-pointer" onclick="document.getElementById('panduan').scrollIntoView()">
                        <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mb-5 group-hover:bg-maroon group-hover:text-white transition-colors duration-300">
                            <i data-lucide="book-open" class="w-7 h-7 text-maroon group-hover:text-white"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Panduan Penggunaan</h3>
                        <p class="text-xs text-gray-500 mb-6 leading-relaxed">Pelajari cara menggunakan sistem peminjaman dengan mudah.</p>
                        <i data-lucide="chevron-right" class="w-4 h-4 mt-auto"></i>
                    </div>
                    <div class="bg-white p-6 rounded-xl card-shadow flex flex-col items-center text-center group cursor-pointer">
                        <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mb-5 group-hover:bg-maroon group-hover:text-white transition-colors duration-300">
                            <i data-lucide="shield-check" class="w-7 h-7 text-maroon group-hover:text-white"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Syarat & Ketentuan</h3>
                        <p class="text-xs text-gray-500 mb-6 leading-relaxed">Ketentuan dan kebijakan dalam peminjaman sarana kampus.</p>
                        <i data-lucide="chevron-right" class="w-4 h-4 mt-auto"></i>
                    </div>
                    <div class="bg-white p-6 rounded-xl card-shadow flex flex-col items-center text-center group cursor-pointer" onclick="document.getElementById('bantuan').scrollIntoView()">
                        <div class="w-14 h-14 bg-red-50 rounded-full flex items-center justify-center mb-5 group-hover:bg-maroon group-hover:text-white transition-colors duration-300">
                            <i data-lucide="help-circle" class="w-7 h-7 text-maroon group-hover:text-white"></i>
                        </div>
                        <h3 class="font-bold text-gray-800 mb-2">Hubungi Kami</h3>
                        <p class="text-xs text-gray-500 mb-6 leading-relaxed">Butuh bantuan? Kami siap membantu Anda kapan saja.</p>
                        <i data-lucide="chevron-right" class="w-4 h-4 mt-auto"></i>
                    </div>
                </div>
            </div>
        </section>

        <section id="panduan" class="py-20 bg-white">
            <div class="container mx-auto px-4 md:px-12">
                <div class="max-w-3xl mx-auto">
                    <h2 class="text-3xl font-bold text-maroon mb-8 text-center">Panduan Peminjaman</h2>
                    <div class="space-y-8">
                        <div class="flex space-x-6 items-start p-6 bg-gray-50 rounded-2xl">
                            <div class="flex-shrink-0 w-12 h-12 bg-maroon text-white rounded-full flex items-center justify-center font-bold text-xl shadow-md">1</div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">Cari Barang</h4>
                                <p class="text-gray-500">Pilih kategori sarana atau prasarana yang ingin Anda pinjam melalui dashboard sistem SmartInventory.</p>
                            </div>
                        </div>
                        <div class="flex space-x-6 items-start p-6 bg-gray-50 rounded-2xl">
                            <div class="flex-shrink-0 w-12 h-12 bg-maroon text-white rounded-full flex items-center justify-center font-bold text-xl shadow-md">2</div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">Ajukan Permohonan</h4>
                                <p class="text-gray-500">Isi formulir peminjaman secara digital termasuk durasi waktu dan alasan peminjaman fasilitas.</p>
                            </div>
                        </div>
                        <div class="flex space-x-6 items-start p-6 bg-gray-50 rounded-2xl">
                            <div class="flex-shrink-0 w-12 h-12 bg-maroon text-white rounded-full flex items-center justify-center font-bold text-xl shadow-md">3</div>
                            <div>
                                <h4 class="font-bold text-gray-800 text-lg">Verifikasi & Ambil</h4>
                                <p class="text-gray-500">Tunggu notifikasi persetujuan dari admin dan ambil barang di lokasi yang telah ditentukan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="tentang-kami" class="py-20 bg-red-50">
            <div class="container mx-auto px-4 md:px-12 text-center">
                <h2 class="text-3xl font-bold text-maroon mb-6">Tentang SmartInventory</h2>
                <p class="text-gray-600 max-w-3xl mx-auto leading-relaxed mb-10">
                    SmartInventory adalah inisiatif dari Universitas Muhammadiyah Bogor Raya untuk mendigitalisasi pengelolaan aset kampus. Kami berkomitmen untuk memberikan transparansi, efisiensi, dan kemudahan akses bagi seluruh civitas akademika dalam menggunakan fasilitas pendukung pendidikan.
                </p>
            </div>
        </section>

        <footer id="bantuan" class="bg-maroon text-white pt-16 pb-8">
            <div class="container mx-auto px-4 md:px-12">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 pb-12 border-b border-white border-opacity-10">
                    <div class="lg:col-span-1">
                        <div class="flex items-center space-x-3 mb-6">
                            <i data-lucide="quote" class="w-10 h-10 text-white opacity-40"></i>
                        </div>
                        <p class="italic text-sm font-light leading-loose mb-4">
                            "Teknologi memudahkan, SmartInventory memberi solusi terbaik untuk kampus."
                        </p>
                        <p class="text-xs font-bold">— Universitas Muhammadiyah Bogor Raya</p>
                    </div>
                    <div>
                        <div class="flex items-start space-x-4">
                            <div class="mt-1 flex-shrink-0 bg-white bg-opacity-10 p-2 rounded-full">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm mb-3">Alamat Kampus</h4>
                                <p class="text-xs text-white text-opacity-70 leading-relaxed">
                                    Jl. Raya Leuwiliang No.106, Leuwiliang, <br>
                                    Bogor, Jawa Barat 16640
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="space-y-8">
                        <div class="flex items-start space-x-4">
                            <div class="mt-1 flex-shrink-0 bg-white bg-opacity-10 p-2 rounded-full">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm mb-1">Email Resmi</h4>
                                <p class="text-xs text-white text-opacity-70">info@umbara.ac.id</p>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="mt-1 flex-shrink-0 bg-white bg-opacity-10 p-2 rounded-full">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-sm mb-1">Telepon</h4>
                                <p class="text-xs text-white text-opacity-70">(0251) 864 1324</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm mb-4">Ikuti Kami</h4>
                        <div class="flex space-x-4">
                            <a href="https://www.instagram.com/umbogorraya?igsh=MTlxMmg0YXR4eGk3NQ==" target="_blank" class="w-10 h-10 rounded-full border border-white border-opacity-20 flex items-center justify-center hover:bg-white transition duration-300 overflow-hidden p-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/e/e7/Instagram_logo_2016.svg" alt="Instagram" class="w-full h-full object-contain">
                            </a>
                            <a href="https://youtube.com/@umbogorraya?si=m3S_b6Z03JL63kkn" target="_blank" class="w-10 h-10 rounded-full border border-white border-opacity-20 flex items-center justify-center hover:bg-white transition duration-300 overflow-hidden p-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/09/YouTube_full-color_icon_%282017%29.svg" alt="YouTube" class="w-full h-full object-contain">
                            </a>
                            <a href="#" class="w-10 h-10 rounded-full border border-white border-opacity-20 flex items-center justify-center hover:bg-white transition duration-300 overflow-hidden p-2">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_%282019%29.png" alt="Facebook" class="w-full h-full object-contain">
                            </a>
                            <a href="https://www.tiktok.com/@umbogorraya?_r=1&_t=ZS-95nuX1A0C0Y" target="_blank" class="w-10 h-10 rounded-full border border-white border-opacity-20 flex items-center justify-center hover:bg-white transition duration-300 overflow-hidden p-2">
                                <img src="https://cdn.pixabay.com/photo/2021/06/15/12/28/tiktok-6338429_1280.png" alt="TikTok" class="w-full h-full object-contain">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col md:flex-row justify-between items-center mt-8 text-[11px] text-white text-opacity-50 font-medium">
                    <p>© 2025 SmartInventory UMBARA. All rights reserved.</p>
                    <p>Sistem Peminjaman Sarana & Prasarana Kampus</p>
                </div>
            </div>
        </footer>

    </div>

    <div class="fixed bottom-5 right-5 z-[9999]">
        <button 
            type="button"
            onclick="toggleChatbot()" 
            class="ai-btn-glow ai-cut-corner group relative flex items-center w-[220px] h-[60px] bg-gradient-to-br from-[#7A1020] to-[#5A0C17] hover:from-[#8F1426] hover:to-[#6B0F1C] border border-white/20 transition-all duration-300 ease-in-out hover:-translate-y-1 hover:shadow-[0_8px_24px_rgba(122,16,32,0.6)] active:scale-[0.97] pl-4 pr-3 cursor-pointer"
        >
            <div class="flex-shrink-0 flex items-center justify-center mr-3">
                <i data-lucide="bot" class="w-6 h-6 text-white group-hover:scale-105 transition-transform duration-300"></i>
            </div>

            <div class="flex flex-col flex-grow text-left justify-center mt-0.5">
                <span class="font-bold text-[16px] leading-none text-white tracking-wide">Asisten AI</span>
                <span class="text-[12px] text-white/80 mt-1.5 leading-none">SmartInventory</span>
            </div>

            <div class="flex-shrink-0 ml-1">
                <i data-lucide="sparkles" class="w-4 h-4 text-white/70 group-hover:text-white transition-colors duration-300"></i>
            </div>
        </button>
    </div>

    <script>
        // Inisialisasi Ikon Lucide
        function initIcons() {
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }
        }

        window.onload = initIcons;

        // Script untuk update navbar aktif saat scroll
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section');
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

        // FUNGSI TOGGLE CHATBOT AI
        function toggleChatbot() {
            // Panggil fungsi chatbot asli kamu di sini
            console.log("Chatbot UI diaktifkan!");
        }
    </script>
</body>
</html>
