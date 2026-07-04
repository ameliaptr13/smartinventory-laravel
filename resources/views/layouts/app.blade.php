<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - SmartInventory UMBARA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --brand-maroon: #6b0f1a;
            --brand-maroon-dark: #4a0a12;
            --sidebar-width: 260px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        .bg-maroon { background-color: var(--brand-maroon); }
        .text-maroon { color: var(--brand-maroon); }
        .border-maroon { border-color: var(--brand-maroon); }
        
        .sidebar {
            width: var(--sidebar-width);
            transition: all 0.3s ease;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.25rem;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.875rem;
            border-radius: 0.5rem;
            transition: all 0.2s;
            margin: 0.1rem 1rem;
            cursor: pointer;
        }

        .nav-item:hover, .nav-item.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }

        .nav-item.active {
            background-color: #801421;
        }

        .section-title {
            color: rgba(255, 255, 255, 0.4);
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 1.5rem 1.5rem 0.5rem;
        }

        .card-shadow {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        }

        /* Modal styling */
        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(2px);
        }

        .page-content {
            display: none;
            animation: fadeIn 0.3s ease-in-out;
        }
        .page-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); position: fixed; z-index: 50; height: 100vh; }
            .sidebar.open { transform: translateX(0); }
        }
        
        /* Custom Button Utilities */
        .btn-outline-maroon {
            border: 1px solid var(--brand-maroon);
            color: var(--brand-maroon);
            transition: all 0.2s;
        }
        .btn-outline-maroon:hover {
            background-color: var(--brand-maroon);
            color: white;
        }
    </style>
</head>
<body class="flex min-h-screen">

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar bg-maroon text-white flex flex-col h-screen sticky top-0 overflow-y-auto custom-scrollbar shadow-2xl">
        <div class="p-6 flex items-center space-x-3">
            <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center p-1.5 shadow-inner" id="sidebar-avatar">
                <img src="https://images.unsplash.com/photo-1599305090598-fe179d501227?q=80&w=100&h=100&auto=format&fit=crop" class="w-full h-full object-cover rounded-full" alt="Logo">
            </div>
            <div>
                <h1 class="font-bold text-sm leading-tight tracking-tight">SmartInventory<br>UMBARA</h1>
                <p class="text-[9px] opacity-60 font-medium">Univ. Muhammadiyah Bogor Raya</p>
            </div>
        </div>

        <nav class="flex-grow pb-8">
            <div class="section-title">Menu Utama</div>
            <div onclick="switchPage('beranda')" id="menu-beranda" class="nav-item active">
                <i data-lucide="layout-grid" class="w-5 h-5 mr-3"></i> Beranda
            </div>

            <div class="section-title">Data Master</div>
            <div onclick="switchPage('komoditas')" id="menu-komoditas" class="nav-item">
                <i data-lucide="package" class="w-5 h-5 mr-3"></i> Komoditas
            </div>
            <div onclick="switchPage('prodi')" id="menu-prodi" class="nav-item">
                <i data-lucide="graduation-cap" class="w-5 h-5 mr-3"></i> Program Studi
            </div>
            <div onclick="switchPage('kelas')" id="menu-kelas" class="nav-item">
                <i data-lucide="door-closed" class="w-5 h-5 mr-3"></i> Kelas
            </div>

            <div class="section-title">Peminjaman</div>
            <div class="relative">
                <div class="nav-item flex justify-between" onclick="toggleSubmenu('sub-peminjaman')">
                    <span class="flex items-center"><i data-lucide="briefcase" class="w-5 h-5 mr-3"></i> Peminjaman</span>
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </div>
                <div id="sub-peminjaman" class="hidden ml-12 mt-1 space-y-1">
                    <div onclick="switchPage('validasi-peminjaman')" id="menu-validasi-peminjaman" class="block text-xs py-2 text-white/60 hover:text-white cursor-pointer transition">Validasi Peminjaman</div>
                    <div onclick="switchPage('sedang-dipinjam')" id="menu-sedang-dipinjam" class="block text-xs py-2 text-white/60 hover:text-white cursor-pointer transition">Sedang Dipinjam</div>
                    <div onclick="switchPage('riwayat-peminjaman')" id="menu-riwayat-peminjaman" class="block text-xs py-2 text-white/60 hover:text-white cursor-pointer transition">Riwayat Peminjaman</div>
                    <div onclick="switchPage('laporan')" id="menu-laporan" class="block text-xs py-2 text-white/60 hover:text-white cursor-pointer transition">Laporan</div>
                </div>
            </div>

            <div class="section-title">Manajemen Akun</div>
            <div onclick="switchPage('mahasiswa')" id="menu-mahasiswa" class="nav-item">
                <i data-lucide="users" class="w-5 h-5 mr-3"></i> Mahasiswa
            </div>
            <div onclick="switchPage('profil')" id="menu-profil" class="nav-item"><i data-lucide="settings" class="w-5 h-5 mr-3"></i> Profil</div>

            <div class="section-title">Lainnya</div>
            <div onclick="openModal('modal-logout')" class="nav-item hover:bg-red-900 transition">
                <i data-lucide="log-out" class="w-5 h-5 mr-3"></i> Keluar
            </div>
        </nav>

        <div class="m-4 p-4 bg-white/5 rounded-2xl relative overflow-hidden">
            <div class="relative z-10">
                <h4 class="text-[10px] font-bold text-yellow-500 uppercase">Universitas Muhammadiyah</h4>
                <p class="text-xs font-bold">Bogor Raya</p>
                <p class="text-[9px] opacity-60 mt-1 italic">Unggul, Islami, Inovatif</p>
            </div>
            <div class="absolute -right-4 -bottom-4 opacity-10 w-16 h-16 bg-white rounded-full"></div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-grow min-h-screen flex flex-col w-full overflow-hidden">
        
        <!-- Top Bar -->
        <header class="bg-white px-8 py-4 flex justify-between items-center sticky top-0 z-40 border-b border-gray-100 shadow-sm w-full">
            <button onclick="toggleSidebar()" class="lg:hidden p-2 text-gray-500"><i data-lucide="menu"></i></button>
            <div class="flex-grow max-w-md hidden md:block relative">
                <i data-lucide="search" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                <input type="text" id="global-search" oninput="performGlobalSearch()" placeholder="Cari data di halaman aktif..." class="w-full bg-gray-50 border-none rounded-full py-2 pl-10 text-sm focus:ring-1 focus:ring-maroon outline-none transition">
            </div>
            
            <div class="flex items-center space-x-6 ml-auto">
                <div class="flex items-center space-x-3 pl-6 border-l border-gray-100 cursor-pointer hover:opacity-80 transition" onclick="switchPage('profil')">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-gray-800 admin-name-display">{{ Auth::user()->full_name ?? 'Administrator' }}</p>
                        <p class="text-[10px] text-gray-400 font-medium tracking-wide">{{ Auth::user()->role ?? 'Super User' }}</p>
                    </div>
                    <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center text-white font-bold shadow-md border-2 border-white overflow-hidden" id="header-avatar">
                        {{ strtoupper(substr(Auth::user()->full_name ?? 'A', 0, 1)) }}
                    </div>
                </div>
            </div>
        </header>

        <!-- Dynamic Content -->
        @yield('content')

        <footer class="p-8 pt-4 border-t border-gray-100 text-[10px] text-gray-400 flex justify-between bg-white w-full">
            <p>© {{ date('Y') }} SmartInventory UMBARA. All rights reserved.</p>
            <p>Version 1.0.0</p>
        </footer>
    </main>

    <!-- Modals Section -->
    @stack('modals')

    <!-- Scripts Section -->
    @stack('scripts')
</body>
</html>