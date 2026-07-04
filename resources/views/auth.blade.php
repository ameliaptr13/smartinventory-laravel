@php
    // Mengambil data Fakultas, Prodi, dan Semester langsung dari Database
    // Menggunakan try-catch agar halaman tidak crash jika tabel belum di-migrate
    $prodiList = [];
    $kelasList = [];
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('prodis')) {
            $prodiList = \App\Models\Prodi::all();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('kelas')) {
            $kelasList = \App\Models\Kelas::all();
        }
    } catch (\Exception $e) {}
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartInventory - Login & Register</title>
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
                            50: '#fdf2f4',
                            500: '#8a152d',
                            600: '#731022',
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
        input[type="checkbox"] {
            accent-color: #731022;
            width: 1.1rem;
            height: 1.1rem;
            cursor: pointer;
            border-radius: 4px;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .overflow-y-auto::-webkit-scrollbar { width: 6px; }
        .overflow-y-auto::-webkit-scrollbar-thumb { background-color: #e5e7eb; border-radius: 10px; }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-[#f9fafb] min-h-screen flex overflow-hidden">

    <div class="flex w-full min-h-screen">

        <!-- KIRI: Banner -->
        <div class="hidden lg:flex lg:w-[45%] relative flex-col justify-between p-10 overflow-hidden text-white bg-maroon-800 transition-all duration-500">
            
            <!-- Background Image & Gradient Overlay -->
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/3.png') }}" alt="Campus Background" class="w-full h-full object-cover opacity-80 mix-blend-overlay">
                <div class="absolute inset-0 bg-gradient-to-br from-[#4a0a12]/80 via-[#6b0f1a]/40 to-transparent"></div>
            </div>

            <!-- Logo dan Judul Aplikasi -->
            <div class="relative z-20 flex items-center gap-4">
                <div class="w-16 h-16 flex items-center justify-center">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo UMBARA" class="w-full h-full object-contain filter drop-shadow-[0_0_4px_rgba(255,255,255,0.6)]">
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-wide">SmartInventory</h1>
                    <p class="text-sm text-gray-200">Universitas Muhammadiyah Bogor Raya</p>
                </div>
            </div>

            <div class="relative z-20 mt-16 max-w-md flex-1">
                <div id="loginBanner" class="transition-opacity duration-300">
                    <h2 class="text-4xl font-bold mb-4 leading-tight drop-shadow-md">Selamat Datang!</h2>
                    <p class="text-gray-200 text-sm leading-relaxed mb-6 drop-shadow-sm">
                        SmartInventory memudahkan mahasiswa dalam meminjam serta mengelola sarana kampus secara digital.
                    </p>
                    <div class="w-12 h-1 bg-yellow-500 rounded-full shadow-[0_0_8px_rgba(234,179,8,0.6)]"></div>
                </div>

                <div id="registerBanner" class="hidden transition-opacity duration-300">
                    <h2 class="text-4xl font-bold mb-4 leading-tight drop-shadow-md">Bergabunglah dengan SmartInventory!</h2>
                    <p class="text-gray-200 text-sm leading-relaxed mb-6 drop-shadow-sm">
                        Daftar sekarang dan nikmati kemudahan dalam meminjam sarana fasilitas kampus secara mudah.
                    </p>
                    <div class="w-12 h-1 bg-yellow-500 rounded-full shadow-[0_0_8px_rgba(234,179,8,0.6)]"></div>
                </div>
            </div>

            <!-- Fitur Unggulan -->
            <div class="relative z-20 mt-auto pt-12">
                <div class="glass-card rounded-2xl p-6 grid grid-cols-4 gap-4 text-center">
                    <div class="flex flex-col items-center gap-3"><i data-lucide="shield-check" class="w-6 h-6 text-yellow-400"></i><span class="text-xs font-medium">Aman &<br>Terpercaya</span></div>
                    <div class="flex flex-col items-center gap-3"><i data-lucide="zap" class="w-6 h-6 text-yellow-400"></i><span class="text-xs font-medium">Cepat &<br>Praktis</span></div>
                    <div class="flex flex-col items-center gap-3"><i data-lucide="package" class="w-6 h-6 text-yellow-400"></i><span class="text-xs font-medium">Katalog<br>Lengkap</span></div>
                    <div class="flex flex-col items-center gap-3"><i data-lucide="bar-chart-2" class="w-6 h-6 text-yellow-400"></i><span class="text-xs font-medium">Transparan</span></div>
                </div>
            </div>
        </div>

        <!-- KANAN: Form Area -->
        <div class="w-full lg:w-[55%] h-screen overflow-y-auto relative flex flex-col items-center custom-scrollbar">

            <!-- ====== FORM LOGIN ====== -->
            <div id="loginView" class="w-full max-w-[460px] my-auto p-6 transition-all duration-300">
                <div class="bg-white rounded-3xl p-8 md:p-10 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100">
                    
                    <div class="text-center w-full mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Masuk ke SmartInventory</h2>
                        <p class="text-gray-500 text-sm">Silakan masuk untuk melanjutkan</p>
                    </div>

                    <!-- Alert Jika Sukses -->
                    @if (session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center">
                            <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Alert Jika Login Gagal -->
                    @if (session('error'))
                        <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center">
                            <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="/login-process" class="space-y-5">
                        @csrf
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Email</label>
                            <div class="relative flex items-center">
                                <i data-lucide="user" class="absolute left-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="email" name="email" value="{{ old('email') }}" required class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Masukkan email terdaftar">
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Password</label>
                            <div class="relative flex items-center">
                                <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="password" name="password" id="loginPassword" required class="w-full pl-11 pr-12 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Masukkan password">
                                <button type="button" onclick="togglePassword('loginPassword', this)" class="absolute right-3.5 text-gray-400 hover:text-gray-600">
                                    <i data-lucide="eye-off" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-maroon-600 focus:ring-maroon-600">
                                <span class="text-sm text-gray-600">Ingat saya</span>
                            </label>
                            <button type="button" onclick="switchView('forgot-password')" class="text-sm font-semibold text-maroon-600 hover:text-maroon-800 hover:underline">Lupa Password?</button>
                        </div>
                        <button type="submit" class="w-full bg-maroon-600 text-white font-semibold py-3 rounded-xl hover:bg-maroon-700 transition-colors mt-2 shadow-md shadow-maroon-600/20">Masuk</button>
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">Belum punya akun? <button onclick="switchView('register')" class="text-maroon-600 font-semibold hover:underline">Daftar sekarang</button></p>
                    </div>
                </div>
                <div class="pt-6 text-center"><p class="text-xs text-gray-400">© {{ date('Y') }} SmartInventory UMBARA.</p></div>
            </div>

            <!-- ====== FORM LUPA PASSWORD ====== -->
            <div id="forgotPasswordView" class="hidden w-full max-w-[460px] my-auto p-6 transition-all duration-300">
                <div class="bg-white rounded-3xl p-8 md:p-10 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Lupa Password?</h2>
                    <p class="text-gray-500 text-sm mb-8">Masukkan email Anda. Kami akan mengirimkan instruksi untuk mereset kata sandi Anda.</p>

                    @if (session('success_reset'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center">
                            <i data-lucide="check-circle" class="w-5 h-5 mr-2 flex-shrink-0"></i>
                            {{ session('success_reset') }}
                        </div>
                        <script> document.addEventListener("DOMContentLoaded", () => switchView('forgot-password')); </script>
                    @endif

                    @if ($errors->has('email') || session('error_reset'))
                        <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-start">
                            <i data-lucide="alert-circle" class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0"></i>
                            <span>
                                @if($errors->has('email'))
                                    {{ $errors->first('email') }}
                                @else
                                    {{ session('error_reset') }}
                                @endif
                            </span>
                        </div>
                        <script> document.addEventListener("DOMContentLoaded", () => switchView('forgot-password')); </script>
                    @endif

                    <form method="POST" action="/forgot-password" class="space-y-5">
                        @csrf
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Email Terdaftar</label>
                            <div class="relative flex items-center">
                                <i data-lucide="mail" class="absolute left-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="email" name="email" required class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Masukkan email Anda">
                            </div>
                        </div>
                        <button type="submit" class="w-full bg-maroon-600 text-white font-semibold py-3 rounded-xl hover:bg-maroon-700 transition-colors mt-2 shadow-md shadow-maroon-600/20">Kirim Link Reset</button>
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">Ingat password Anda? <button onclick="switchView('login')" class="text-maroon-600 font-semibold hover:underline">Kembali ke Login</button></p>
                    </div>
                </div>
                <div class="pt-6 text-center"><p class="text-xs text-gray-400">© {{ date('Y') }} SmartInventory UMBARA.</p></div>
            </div>

            <!-- ====== FORM RESET PASSWORD ====== -->
            <div id="resetPasswordView" class="hidden w-full max-w-[460px] my-auto p-6 transition-all duration-300">
                <div class="bg-white rounded-3xl p-8 md:p-10 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Buat Password Baru</h2>
                    <p class="text-gray-500 text-sm mb-8">Silakan buat sandi baru yang mudah Anda ingat.</p>

                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center">
                            <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i>
                            Gagal mereset. Periksa konfirmasi sandi Anda.
                        </div>
                    @endif

                    <form method="POST" action="/reset-password" class="space-y-5">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token ?? '' }}">
                        <input type="hidden" name="email" value="{{ request('email') ?? '' }}">

                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Password Baru</label>
                            <div class="relative flex items-center">
                                <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="password" name="password" id="newPassword" required class="w-full pl-11 pr-12 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Minimal 6 karakter">
                                <button type="button" onclick="togglePassword('newPassword', this)" class="absolute right-3.5 text-gray-400 hover:text-gray-600">
                                    <i data-lucide="eye-off" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Konfirmasi Password Baru</label>
                            <div class="relative flex items-center">
                                <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-5 h-5"></i>
                                <input type="password" name="password_confirmation" id="newConfirmPassword" required class="w-full pl-11 pr-12 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Ulangi password baru">
                                <button type="button" onclick="togglePassword('newConfirmPassword', this)" class="absolute right-3.5 text-gray-400 hover:text-gray-600">
                                    <i data-lucide="eye-off" class="w-5 h-5"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full bg-maroon-600 text-white font-semibold py-3 rounded-xl hover:bg-maroon-700 transition-colors mt-2 shadow-md shadow-maroon-600/20">Simpan Password Baru</button>
                    </form>
                </div>
                <div class="pt-6 text-center"><p class="text-xs text-gray-400">© {{ date('Y') }} SmartInventory UMBARA.</p></div>
            </div>

            <!-- ====== FORM REGISTER (KHUSUS MAHASISWA) ====== -->
            <div id="registerView" class="hidden w-full max-w-[640px] my-auto p-6 py-12 transition-all duration-300">
                <div class="bg-white rounded-3xl p-8 md:p-10 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100">
                    
                    <div class="text-center w-full mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Registrasi Mahasiswa</h2>
                        <p class="text-gray-500 text-sm">Lengkapi formulir di bawah ini untuk membuat akun SmartInventory.</p>
                    </div>

                    <form method="POST" action="/register-process" class="space-y-6">
                        @csrf
                        @if ($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 border border-red-300 p-3 text-red-700">
        <strong>Terjadi kesalahan:</strong>
        <ul class="list-disc pl-5 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
                        
                        <!-- HIDDEN INPUTS: Mengunci akun agar otomatis menjadi "Mahasiswa" dan role "User" -->
                        <input type="hidden" name="jenis_pengguna" value="mahasiswa">
                        <input type="hidden" name="role" value="mahasiswa">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Nama Lengkap</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="user" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="text" name="name" required class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Masukkan nama lengkap">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">NIM</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="badge-info" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="text" name="identifier" required class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Masukkan NIM">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Email</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="mail" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="email" name="email" required class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Masukkan email aktif">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">No. WhatsApp (Opsional)</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="phone" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="tel" name="whatsapp" class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Fakultas</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="building-2" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <select name="fakultas" id="fakultasInput" required class="w-full pl-10 pr-8 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm appearance-none bg-white text-gray-600 cursor-pointer">
                                        <option value="">Pilih Fakultas</option>
                                        <!-- Opsi Diisi Dinamis Lewat JS Data Admin -->
                                    </select>
                                    <i data-lucide="chevron-down" class="absolute right-3 text-gray-400 w-4 h-4 pointer-events-none"></i>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Program Studi</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="graduation-cap" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <select name="prodi" id="prodiInput" required class="w-full pl-10 pr-8 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm appearance-none bg-white text-gray-600 cursor-pointer">
                                        <option value="">Pilih Program Studi</option>
                                        <!-- Opsi Diisi Dinamis Lewat JS Data Admin -->
                                    </select>
                                    <i data-lucide="chevron-down" class="absolute right-3 text-gray-400 w-4 h-4 pointer-events-none"></i>
                                </div>
                            </div>
                            <div class="space-y-1.5 col-span-1 sm:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700">Semester</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="book-open" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <select name="semester" id="semesterInput" required class="w-full pl-10 pr-8 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm appearance-none bg-white text-gray-600 cursor-pointer">
                                        <option value="">Pilih Semester</option>
                                        <!-- Opsi Diisi Dinamis Lewat JS Data Admin -->
                                    </select>
                                    <i data-lucide="chevron-down" class="absolute right-3.5 text-gray-400 w-4 h-4 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Password</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="password" name="password" id="regPassword" required class="w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Buat password">
                                    <button type="button" onclick="togglePassword('regPassword', this)" class="absolute right-3.5 text-gray-400 hover:text-gray-600">
                                        <i data-lucide="eye-off" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Konfirmasi Password</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="password" name="password_confirmation" id="regConfirmPassword" required class="w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Ulangi password">
                                    <button type="button" onclick="togglePassword('regConfirmPassword', this)" class="absolute right-3.5 text-gray-400 hover:text-gray-600">
                                        <i data-lucide="eye-off" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" name="terms" required class="mt-0.5 rounded border-gray-300 text-maroon-600 focus:ring-maroon-600">
                                <span class="text-sm text-gray-600 leading-tight">
                                    Saya menyetujui <a href="#" class="text-maroon-600 font-semibold hover:underline">Syarat & Ketentuan</a> dan <a href="#" class="text-maroon-600 font-semibold hover:underline">Kebijakan Privasi</a>
                                </span>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-maroon-600 text-white font-semibold py-3.5 rounded-xl hover:bg-maroon-700 transition-colors shadow-md shadow-maroon-600/20">
                            Daftar Sebagai Mahasiswa
                        </button>
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">Sudah punya akun? <button onclick="switchView('login')" class="text-maroon-600 font-semibold hover:underline">Masuk di sini</button></p>
                    </div>
                </div>
                <div class="py-6 text-center"><p class="text-xs text-gray-400">© {{ date('Y') }} SmartInventory UMBARA.</p></div>
            </div>

        </div>
    </div>

    <!-- ================= DATA INJECTION DARI BACKEND ================= -->
    <!-- Data prodi & kelas (semester) dari Admin untuk dimunculkan otomatis di form Pendaftaran -->
    <script type="application/json" id="data-prodi">{!! json_encode($prodiList) !!}</script>
    <script type="application/json" id="data-kelas">{!! json_encode($kelasList) !!}</script>

    <!-- Logika Interaktif UI -->
    <script>
        lucide.createIcons();

        // Mengatur Perpindahan Layar
        window.switchView = function(target) {
            const loginView = document.getElementById('loginView');
            const registerView = document.getElementById('registerView');
            const forgotPasswordView = document.getElementById('forgotPasswordView');
            const resetPasswordView = document.getElementById('resetPasswordView'); 
            const loginBanner = document.getElementById('loginBanner');
            const registerBanner = document.getElementById('registerBanner');

            // Sembunyikan semua dulu
            loginView.classList.add('hidden');
            registerView.classList.add('hidden');
            forgotPasswordView.classList.add('hidden');
            if (resetPasswordView) resetPasswordView.classList.add('hidden');

            if (target === 'register') {
                registerView.classList.remove('hidden');
                loginBanner.classList.add('hidden');
                registerBanner.classList.remove('hidden');
                window.history.replaceState(null, '', '?mode=register');
            } else if (target === 'forgot-password') {
                forgotPasswordView.classList.remove('hidden');
                loginBanner.classList.remove('hidden'); 
                registerBanner.classList.add('hidden');
            } else if (target === 'reset-form') {
                if (resetPasswordView) resetPasswordView.classList.remove('hidden');
                loginBanner.classList.remove('hidden'); 
                registerBanner.classList.add('hidden');
            } else {
                loginView.classList.remove('hidden');
                registerBanner.classList.add('hidden');
                loginBanner.classList.remove('hidden');
                if(window.location.pathname === '/auth') {
                   window.history.replaceState(null, '', '/auth');
                }
            }
        };

        // Fungsi Show/Hide Password
        window.togglePassword = function(inputId, btnElement) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btnElement.innerHTML = `<i data-lucide="${isPassword ? 'eye' : 'eye-off'}" class="w-[inherit] h-[inherit]"></i>`;
            lucide.createIcons();
        };

        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const mode = urlParams.get('mode');

            if (window.location.pathname.includes('/reset-password')) {
                switchView('reset-form');
            } else if (mode === 'register') {
                switchView('register');
            } else if (mode === 'login') {
                switchView('login');
            }

            // --- FUNGSI MENGAMBIL DATA DARI ADMIN UNTUK DROPDOWN REGISTER ---
            function getSafeData(id) {
                try {
                    let el = document.getElementById(id);
                    if (!el) return [];
                    let content = el.textContent.trim();
                    if (content.startsWith('{!!') || content === '') return [];
                    return JSON.parse(content);
                } catch (e) {
                    console.error('Parse error on ' + id, e);
                    return [];
                }
            }

            const prodiData = getSafeData('data-prodi');
            const kelasData = getSafeData('data-kelas');

            const fakultasInput = document.getElementById('fakultasInput');
            const prodiInput = document.getElementById('prodiInput');
            const semesterInput = document.getElementById('semesterInput');

            // 1. Populasi Dropdown Semester
            if (semesterInput && kelasData.length > 0) {
                kelasData.forEach(kls => {
                    let option = document.createElement('option');
                    option.value = kls.nama_kelas;
                    option.textContent = kls.nama_kelas;
                    semesterInput.appendChild(option);
                });
            }

            // 2. Populasi Dropdown Fakultas & Prodi
            if (fakultasInput && prodiInput && prodiData.length > 0) {
                // Ambil daftar fakultas yang unik (menghindari nama ganda)
                const uniqueFakultas = [...new Set(prodiData.map(item => item.fakultas).filter(Boolean))];
                
                uniqueFakultas.forEach(fak => {
                    let option = document.createElement('option');
                    option.value = fak;
                    option.textContent = fak;
                    fakultasInput.appendChild(option);
                });

                // 3. Logika Dinamis: Jika Fakultas dipilih, maka daftar Prodi menyesuaikan
                fakultasInput.addEventListener('change', function() {
                    const selectedFakultas = this.value;
                    
                    // Reset pilihan prodi terlebih dahulu
                    prodiInput.innerHTML = '<option value="">Pilih Program Studi</option>';
                    
                    if(selectedFakultas) {
                        // Filter program studi yang sesuai dengan fakultas yang dipilih
                        const filteredProdi = prodiData.filter(item => item.fakultas === selectedFakultas);
                        filteredProdi.forEach(prod => {
                            let option = document.createElement('option');
                            option.value = prod.nama_prodi;
                            option.textContent = prod.nama_prodi;
                            prodiInput.appendChild(option);
                        });
                    }
                });
            }
        });
    </script>
</body>
</html>