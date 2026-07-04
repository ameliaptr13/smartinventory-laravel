<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartInventory - Login</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        maroon: {
                            500: '#8a152d',
                            600: '#731022', // Primary brand color
                            700: '#5c0d1b',
                            800: '#4a0a15',
                            900: '#380710',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom styling for standard checkbox to match maroon color */
        input[type="checkbox"] {
            accent-color: #731022;
            width: 1.1rem;
            height: 1.1rem;
            cursor: pointer;
            border-radius: 4px;
        }
        /* Glassmorphism for the left bottom cards */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-[#f9fafb] min-h-screen flex">

    <!-- Kontainer Utama -->
    <div class="flex w-full min-h-screen">

        <!-- KIRI: Banner & Info (Hanya tampil di layar besar/Desktop) -->
        <div class="hidden lg:flex lg:w-[45%] relative flex-col justify-between p-10 overflow-hidden text-white bg-maroon-800">
            <!-- Background Image overlay -->
            <div class="absolute inset-0 bg-maroon-700/80 z-10 mix-blend-multiply"></div>
            <!-- Fallback image from unsplash depicting students/campus -->
            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" 
                 alt="Campus Background" 
                 class="absolute inset-0 w-full h-full object-cover z-0 opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-maroon-900 via-transparent to-transparent z-10"></div>

            <!-- Konten Atas: Logo & Title -->
            <div class="relative z-20 flex items-center gap-4">
                <!-- Placeholder Logo Kampus -->
                <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center p-1">
                    <div class="w-full h-full rounded-full border-2 border-maroon-600 flex items-center justify-center relative overflow-hidden">
                        <i data-lucide="book-open" class="text-maroon-600 w-6 h-6"></i>
                    </div>
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-wide">SmartInventory</h1>
                    <p class="text-sm text-gray-200">Universitas Muhammadiyah Bogor Raya</p>
                </div>
            </div>

            <!-- Konten Tengah: Welcome Message -->
            <div class="relative z-20 mt-16 max-w-md">
                <h2 class="text-3xl font-bold mb-4">Selamat Datang Kembali!</h2>
                <p class="text-gray-200 text-sm leading-relaxed mb-6">
                    SmartInventory memudahkan mahasiswa, dosen, dan staf dalam meminjam serta mengelola sarana kampus secara digital.
                </p>
                <div class="w-12 h-1 bg-yellow-500 rounded-full"></div>
            </div>

            <!-- Konten Bawah: Fitur Grid -->
            <div class="relative z-20 mt-auto pt-12">
                <div class="glass-card rounded-2xl p-6 grid grid-cols-4 gap-4 text-center">
                    <div class="flex flex-col items-center justify-start gap-3">
                        <i data-lucide="shield-check" class="w-6 h-6 text-yellow-400"></i>
                        <span class="text-xs font-medium">Aman &<br>Terpercaya</span>
                    </div>
                    <div class="flex flex-col items-center justify-start gap-3">
                        <i data-lucide="zap" class="w-6 h-6 text-yellow-400"></i>
                        <span class="text-xs font-medium">Cepat &<br>Praktis</span>
                    </div>
                    <div class="flex flex-col items-center justify-start gap-3">
                        <i data-lucide="package" class="w-6 h-6 text-yellow-400"></i>
                        <span class="text-xs font-medium">Katalog<br>Lengkap</span>
                    </div>
                    <div class="flex flex-col items-center justify-start gap-3">
                        <i data-lucide="bar-chart-2" class="w-6 h-6 text-yellow-400"></i>
                        <span class="text-xs font-medium">Transparan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- KANAN: Form Login -->
        <div class="w-full lg:w-[55%] flex flex-col relative">
            
            <!-- Header Kanan (Theme & Languange) -->
            <div class="absolute top-6 right-8 flex items-center gap-6 z-10 text-gray-600">
                <button class="hover:text-maroon-600 transition-colors" title="Toggle Theme">
                    <i data-lucide="sun" class="w-5 h-5"></i>
                </button>
                <div class="flex items-center gap-1 cursor-pointer hover:text-maroon-600 transition-colors">
                    <span class="text-sm font-medium">ID</span>
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </div>
            </div>

            <!-- Area Form Utama -->
            <div class="flex-1 flex items-center justify-center p-6">
                <div class="w-full max-w-[460px] bg-white rounded-3xl p-10 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100">
                    
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Masuk ke SmartInventory</h2>
                    <p class="text-gray-500 text-sm mb-8">Silakan masuk untuk melanjutkan</p>

                    <!-- Form format Laravel -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf
                        
                        <!-- Input Email (SUDAH DIPERBAIKI: type="email", label "Email", icon "mail") -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <div class="relative flex items-center">
                                <i data-lucide="mail" class="absolute left-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                       class="w-full pl-11 pr-4 py-3 border @error('email') border-red-500 @else border-gray-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-maroon-600 focus:border-transparent transition-all text-sm"
                                       placeholder="Masukkan email Anda">
                            </div>
                            <!-- Error Validation Laravel -->
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Input Password -->
                        <div class="space-y-2">
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            <div class="relative flex items-center">
                                <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="password" name="password" id="password" required
                                       class="w-full pl-11 pr-12 py-3 border @error('password') border-red-500 @else border-gray-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-maroon-600 focus:border-transparent transition-all text-sm"
                                       placeholder="Masukkan password">
                                <button type="button" id="togglePassword" class="absolute right-3.5 text-gray-400 hover:text-gray-600 focus:outline-none">
                                    <i data-lucide="eye-off" id="toggleIcon" class="w-5 h-5"></i>
                                </button>
                            </div>
                            <!-- Error Validation Laravel -->
                            @error('password')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Ingat Saya & Lupa Password -->
                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-maroon-600 focus:ring-maroon-600">
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-semibold text-maroon-600 hover:text-maroon-800 hover:underline">Lupa password?</a>
                            @else
                                <a href="#" class="text-sm font-semibold text-maroon-600 hover:text-maroon-800 hover:underline">Lupa password?</a>
                            @endif
                        </div>

                        <!-- Tombol Masuk -->
                        <button type="submit" 
                                class="w-full bg-maroon-600 text-white font-semibold py-3 rounded-xl hover:bg-maroon-700 transition-colors mt-2 shadow-md shadow-maroon-600/20">
                            Masuk
                        </button>

                        <!-- Divider 'atau' -->
                        <div class="relative flex py-2 items-center">
                            <div class="flex-grow border-t border-gray-200"></div>
                            <span class="flex-shrink-0 mx-4 text-gray-400 text-xs">atau</span>
                            <div class="flex-grow border-t border-gray-200"></div>
                        </div>

                        <!-- Tombol Google -->
                        <button type="button" 
                                class="w-full flex items-center justify-center gap-3 bg-white border border-gray-200 text-gray-700 font-semibold py-3 rounded-xl hover:bg-gray-50 transition-colors">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                            </svg>
                            Masuk dengan Google
                        </button>
                    </form>

                    <!-- Belum Punya Akun -->
                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">
                            Belum punya akun? 
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="text-maroon-600 font-semibold hover:underline">Daftar sekarang</a>
                            @else
                                <a href="#" class="text-maroon-600 font-semibold hover:underline">Daftar sekarang</a>
                            @endif
                        </p>
                    </div>

                </div>
            </div>

            <!-- Footer Kanan -->
            <div class="pb-6 text-center">
                <p class="text-xs text-gray-400">© 2025 SmartInventory UMBARA. All rights reserved.</p>
            </div>

        </div>
    </div>

    <!-- Script JavaScript untuk Fungsi Interaktif -->
    <script>
        // 1. Inisialisasi icon Lucide
        lucide.createIcons();

        // 2. Fungsi Lihat/Sembunyikan Password
        const togglePasswordBtn = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        togglePasswordBtn.addEventListener('click', function () {
            // Cek tipe input saat ini
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ganti icon berdasarkan tipe input
            if (type === 'text') {
                toggleIcon.setAttribute('data-lucide', 'eye');
            } else {
                toggleIcon.setAttribute('data-lucide', 'eye-off');
            }
            
            // Re-render ulang icon spesifik yang berubah
            lucide.createIcons();
        });
    </script>
</body>
</html>