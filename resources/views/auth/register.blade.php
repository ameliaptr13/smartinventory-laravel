<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SmartInventory</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'], },
                    colors: {
                        maroon: { 50: '#fdf2f4', 500: '#8a152d', 600: '#731022', 700: '#5c0d1b', 800: '#4a0a15', 900: '#380710', }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-card { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1); }
        .overflow-y-auto::-webkit-scrollbar { width: 6px; }
        .overflow-y-auto::-webkit-scrollbar-thumb { background-color: #e5e7eb; border-radius: 10px; }
    </style>
</head>
<body class="font-sans antialiased text-gray-800 bg-[#f9fafb] min-h-screen flex overflow-hidden">

    <div class="flex w-full min-h-screen">
        <div class="hidden lg:flex lg:w-[45%] relative flex-col justify-between p-10 overflow-hidden text-white bg-maroon-800 transition-all duration-500">
            <div class="absolute inset-0 bg-maroon-700/80 z-10 mix-blend-multiply"></div>
            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Campus" class="absolute inset-0 w-full h-full object-cover z-0 opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-maroon-900 via-transparent to-transparent z-10"></div>

            <div class="relative z-20 flex items-center gap-4">
                <a href="{{ url('/') }}" class="w-16 h-16 bg-white rounded-full flex items-center justify-center p-1 cursor-pointer hover:scale-105 transition-transform">
                    <div class="w-full h-full rounded-full border-2 border-maroon-600 flex items-center justify-center relative overflow-hidden">
                        <i data-lucide="book-open" class="text-maroon-600 w-6 h-6"></i>
                    </div>
                </a>
                <div>
                    <h1 class="text-2xl font-bold tracking-wide">SmartInventory</h1>
                    <p class="text-sm text-gray-200">Universitas Muhammadiyah Bogor Raya</p>
                </div>
            </div>

            <div class="relative z-20 mt-16 max-w-md flex-1">
                <div>
                    <h2 class="text-4xl font-bold mb-4 leading-tight">Bergabunglah dengan SmartInventory!</h2>
                    <p class="text-gray-200 text-sm leading-relaxed mb-6">Daftar sekarang dan nikmati kemudahan dalam meminjam serta mengelola sarana kampus secara digital.</p>
                    <div class="w-12 h-1 bg-yellow-500 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[55%] h-screen overflow-y-auto relative flex flex-col items-center">
            <div class="w-full max-w-[640px] my-auto p-6 py-12">
                <div class="bg-white rounded-3xl p-8 md:p-10 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Registrasi Pengguna</h2>
                    <p class="text-gray-500 text-sm mb-8">Lengkapi formulir di bawah ini untuk membuat akun SmartInventory.</p>
                    
                    @if ($errors->any())
                        <div class="mb-6 p-4 text-sm rounded-lg bg-red-50 text-red-600 border border-red-200">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">Daftar Sebagai:</label>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="role" value="mahasiswa" class="peer sr-only" checked onchange="updateRoleUI('mahasiswa')">
                                    <div class="h-full p-4 border border-gray-200 rounded-2xl peer-checked:border-maroon-600 peer-checked:bg-maroon-50 transition-all group">
                                        <div class="flex items-center gap-3"><i data-lucide="graduation-cap" class="w-5 h-5 text-gray-500 peer-checked:text-maroon-600"></i><span class="text-sm font-bold text-gray-900 peer-checked:text-maroon-800">Mahasiswa</span></div>
                                    </div>
                                </label>
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="role" value="dosen" class="peer sr-only" onchange="updateRoleUI('dosen')">
                                    <div class="h-full p-4 border border-gray-200 rounded-2xl peer-checked:border-maroon-600 peer-checked:bg-maroon-50 transition-all group">
                                        <div class="flex items-center gap-3"><i data-lucide="user-check" class="w-5 h-5 text-gray-500 peer-checked:text-maroon-600"></i><span class="text-sm font-bold text-gray-900 peer-checked:text-maroon-800">Dosen</span></div>
                                    </div>
                                </label>
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="role" value="staff" class="peer sr-only" onchange="updateRoleUI('staff')">
                                    <div class="h-full p-4 border border-gray-200 rounded-2xl peer-checked:border-maroon-600 peer-checked:bg-maroon-50 transition-all group">
                                        <div class="flex items-center gap-3"><i data-lucide="briefcase" class="w-5 h-5 text-gray-500 peer-checked:text-maroon-600"></i><span class="text-sm font-bold text-gray-900 peer-checked:text-maroon-800">Staff</span></div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Nama Lengkap</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="user" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 focus:border-transparent text-sm" placeholder="Masukkan nama">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label id="identifierLabel" class="block text-xs font-semibold text-gray-700">NIM</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="badge-info" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="text" name="identifier" id="identifierInput" value="{{ old('identifier') }}" required class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 text-sm" placeholder="Masukkan NIM">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Email</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="mail" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 text-sm" placeholder="Email aktif">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">No. WhatsApp (Opsional)</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="phone" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 text-sm" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                        </div>

                        <div id="akademikSection" class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Fakultas</label>
                                <select name="fakultas" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 text-sm bg-white">
                                    <option value="">Pilih Fakultas</option>
                                    <option value="Fakultas Teknik">Fakultas Teknik</option>
                                    <option value="Fakultas Ekonomi">Fakultas Ekonomi</option>
                                    <option value="Fakultas Ilmu Komputer">Fakultas Ilmu Komputer</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Program Studi</label>
                                <select name="prodi" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 text-sm bg-white">
                                    <option value="">Pilih Program Studi</option>
                                    <option value="Teknik Informatika">Teknik Informatika</option>
                                    <option value="Sistem Informasi">Sistem Informasi</option>
                                    <option value="Manajemen">Manajemen</option>
                                </select>
                            </div>
                            <div class="space-y-1.5 sm:col-span-2">
                                <label class="block text-xs font-semibold text-gray-700">Semester</label>
                                <select name="semester" class="w-full px-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-maroon-600 text-sm bg-white">
                                    <option value="">Pilih Semester</option>
                                    <option value="1">Semester 1</option>
                                    <option value="3">Semester 3</option>
                                    <option value="5">Semester 5</option>
                                    <option value="7">Semester 7</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Password</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="password" name="password" id="password" required class="w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="Minimal 8 karakter">
                                    <button type="button" onclick="togglePassword('password', this)" class="absolute right-3.5 text-gray-400"><i data-lucide="eye-off" class="w-4 h-4"></i></button>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-semibold text-gray-700">Konfirmasi Password</label>
                                <div class="relative flex items-center">
                                    <i data-lucide="lock" class="absolute left-3.5 text-gray-400 w-4 h-4"></i>
                                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full pl-10 pr-10 py-2.5 border border-gray-200 rounded-xl text-sm" placeholder="Ulangi password">
                                    <button type="button" onclick="togglePassword('password_confirmation', this)" class="absolute right-3.5 text-gray-400"><i data-lucide="eye-off" class="w-4 h-4"></i></button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-maroon-600 text-white font-semibold py-3.5 rounded-xl hover:bg-maroon-700 shadow-md">Daftar Sekarang</button>
                        
                    </form>

                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-600">Sudah punya akun? <a href="{{ route('login') }}" class="text-maroon-600 font-semibold hover:underline">Masuk di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        // Script ini diperbaiki: hanya mengubah teks label, TIDAK mengubah 'name' atribut agar controller tidak error
        window.updateRoleUI = function(role) {
            const labels = { 'mahasiswa': 'NIM', 'dosen': 'NIDN', 'staff': 'NIP' };
            
            // Ubah Label dan Placeholder saja
            document.getElementById('identifierLabel').innerText = labels[role];
            document.getElementById('identifierInput').placeholder = `Masukkan ${labels[role]}`;
            
            // Sembunyikan bagian Akademik (Fakultas, Prodi, Semester) jika mendaftar sebagai Staff
            const akademikSection = document.getElementById('akademikSection');
            if(role === 'staff') {
                akademikSection.style.display = 'none';
            } else {
                akademikSection.style.display = 'grid'; // Kembalikan ke grid
            }
        };

        window.togglePassword = function(inputId, btnElement) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btnElement.innerHTML = `<i data-lucide="${isPassword ? 'eye' : 'eye-off'}" class="w-4 h-4"></i>`;
            lucide.createIcons();
        };
    </script>
</body>
</html>