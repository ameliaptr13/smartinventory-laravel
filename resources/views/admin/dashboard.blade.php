<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SmartInventory UMBARA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            --brand-maroon: #6b0f1a;
            --brand-maroon-dark: #4a0a12;
            --brand-yellow: #facc15;
            --sidebar-width: 260px;
        }

        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
        .bg-maroon { background-color: var(--brand-maroon); }
        .text-maroon { color: var(--brand-maroon); }
        .border-maroon { border-color: var(--brand-maroon); }
        .bg-yellow-umbara { background-color: #facc15; }
        
        .sidebar { width: var(--sidebar-width); transition: all 0.3s ease; }
        .nav-item { display: flex; align-items: center; padding: 0.75rem 1.25rem; color: rgba(255, 255, 255, 0.7); font-size: 0.875rem; border-radius: 0.5rem; transition: all 0.2s; margin: 0.1rem 1rem; cursor: pointer; }
        .nav-item:hover, .nav-item.active { background-color: rgba(255, 255, 255, 0.1); color: white; }
        .nav-item.active { background-color: #801421; font-weight: 600; }
        .section-title { color: rgba(255, 255, 255, 0.4); font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 1.5rem 1.5rem 0.5rem; }
        .card-shadow { box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02); }
        .modal-overlay { background-color: rgba(0, 0, 0, 0.5); backdrop-filter: blur(2px); z-index: 1000; }
        .page-content { display: none; animation: fadeIn 0.3s ease-in-out; }
        .page-content.active { display: block; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 10px; }

        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); position: fixed; z-index: 50; height: 100vh; }
            .sidebar.open { transform: translateX(0); }
        }
        
        .btn-outline-maroon { border: 1px solid var(--brand-maroon); color: var(--brand-maroon); transition: all 0.2s; }
        .btn-outline-maroon:hover { background-color: var(--brand-maroon); color: white; }
        .filter-header { background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; }

        /* Styling spesifik Modal Detail form image */
        .header-detail-merah { background-color: #5c0d1b; color: white; padding: 10px 16px; border-radius: 8px; font-size: 12px; font-weight: 600; display: flex; align-items: center; }
        .input-icon-wrapper { position: relative; display: flex; items-center; }
        .input-icon-wrapper i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; width: 16px; height: 16px; }
        .input-with-icon { width: 100%; padding: 10px 12px 10px 36px; background-color: #f9fafb; border: 1px solid #f3f4f6; border-radius: 8px; font-size: 13px; color: #374151; outline: none; transition: border-color 0.2s; }
        .input-with-icon:focus { border-color: var(--brand-maroon); }
        .input-with-icon:disabled { background-color: #f3f4f6; cursor: not-allowed; }
    </style>
</head>
<body class="flex min-h-screen">

    <div id="toast-container" class="fixed top-4 right-4 z-[999] space-y-2 pointer-events-none">
        @if(session('success'))
            <div class="toast-alert bg-green-500 text-white px-6 py-3 rounded-lg shadow-xl flex items-center font-medium transition-opacity duration-500 pointer-events-auto">
                <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="toast-alert bg-red-500 text-white px-6 py-3 rounded-lg shadow-xl flex items-center font-medium transition-opacity duration-500 pointer-events-auto">
                <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i> {{ session('error') }}
            </div>
        @endif
    </div>

    <aside id="sidebar" class="sidebar bg-maroon text-white flex flex-col h-screen sticky top-0 overflow-y-auto custom-scrollbar shadow-2xl z-50">
        <div class="p-6 flex items-center space-x-3">
            <img src="{{ asset('images/logo.png') }}" class="w-12 h-12 object-contain drop-shadow-md" alt="Logo UMBARA" onerror="this.src='https://ui-avatars.com/api/?name=UM&background=6b0f1a&color=fff'">
            <div>
                <h1 class="font-bold text-sm leading-tight tracking-tight">SmartInventory<br>UMBARA</h1>
                <p class="text-[9px] opacity-60 font-medium">Univ. Muhammadiyah Bogor Raya</p>
            </div>
        </div>

        <nav class="flex-grow pb-8 mt-2">
            <div class="section-title">Menu Utama</div>
            <div onclick="switchPage('beranda')" id="menu-beranda" class="nav-item active">
                <i data-lucide="layout-grid" class="w-5 h-5 mr-3"></i> Beranda
            </div>

            <div class="section-title">Data Master</div>
            <div onclick="switchPage('komoditas')" id="menu-komoditas" class="nav-item">
                <i data-lucide="package" class="w-5 h-5 mr-3"></i> Komoditas
            </div>
            <div onclick="switchPage('prodi')" id="menu-prodi" class="nav-item">
                <i data-lucide="graduation-cap" class="w-5 h-5 mr-3"></i> Fakultas & Program Studi
            </div>
            <div onclick="switchPage('kelas')" id="menu-kelas" class="nav-item">
                <i data-lucide="door-closed" class="w-5 h-5 mr-3"></i> Semester
            </div>

            <div class="section-title">Peminjaman</div>
            <div class="relative">
                <div class="nav-item flex justify-between" onclick="toggleSubmenu('sub-peminjaman')">
                    <span class="flex items-center"><i data-lucide="briefcase" class="w-5 h-5 mr-3"></i> Peminjaman</span>
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </div>
                <div id="sub-peminjaman" class="hidden ml-12 mt-1 space-y-1">
                    <div onclick="switchPage('peminjaman-hari-ini')" id="menu-peminjaman-hari-ini" class="block text-xs py-2 text-white/60 hover:text-white cursor-pointer transition">Peminjaman Hari Ini</div>
                    <div onclick="switchPage('riwayat-peminjaman')" id="menu-riwayat-peminjaman" class="block text-xs py-2 text-white/60 hover:text-white cursor-pointer transition">Riwayat Peminjaman</div>
                    <div onclick="switchPage('laporan')" id="menu-laporan" class="block text-xs py-2 text-white/60 hover:text-white cursor-pointer transition">Laporan</div>
                </div>
            </div>

            <div class="section-title">Manajemen Akun</div>
            <div onclick="switchPage('users')" id="menu-users" class="nav-item">
                <i data-lucide="users" class="w-5 h-5 mr-3"></i> Data User
            </div>
            <div onclick="switchPage('profil')" id="menu-profil" class="nav-item">
                <i data-lucide="settings" class="w-5 h-5 mr-3"></i> Profil
            </div>

            <div class="section-title">Lainnya</div>
            <div onclick="openModal('modal-logout')" class="nav-item hover:bg-red-900 transition">
                <i data-lucide="log-out" class="w-5 h-5 mr-3"></i> Keluar
            </div>
        </nav>
    </aside>

    <main class="flex-grow min-h-screen flex flex-col w-full overflow-hidden relative">

    <header class="bg-transparent px-6 py-4 flex justify-between items-center sticky top-0 z-40">
        
        <div class="flex items-center">
            <button onclick="toggleSidebar()" class="p-2 text-gray-500 bg-gray-50 rounded-lg hidden mr-4 hover:bg-gray-200 transition">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>

            <h1 class="font-bold text-maroon text-lg lg:hidden">
                SmartInventory
            </h1>
        </div>

        <div id="header-profil" class="hidden">

            <div class="text-right hidden sm:block">
                <p class="text-sm font-bold text-gray-800">
                    {{ Auth::user()->name ?? 'Administrator' }}
                </p>

                <p class="text-[10px] text-gray-500 uppercase tracking-wider">
                    Admin System
                </p>
            </div>

            <div class="w-10 h-10 bg-maroon rounded-full flex items-center justify-center text-white font-bold shadow-sm">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>

        </div>

    </header>

    <div id="content-container" class="p-6 md:p-8 flex-grow overflow-y-auto">

        <!-- ======================= -->
        <!-- HALAMAN BERANDA -->
        <!-- ======================= -->
        <div id="page-beranda" class="page-content active">
            
            <!-- Welcome Section HANYA MUNCUL DI BERANDA -->
            <div class="mb-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 tracking-tight">
                        Selamat datang kembali, Admin! 👋
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Berikut ringkasan statistik inventaris hari ini.
                    </p>
                </div>
                <div class="flex items-center gap-4 bg-white px-5 py-3 rounded-2xl shadow-sm border border-gray-100 min-w-[260px]">
                    <div class="w-11 h-11 rounded-full bg-maroon flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A',0,1)) }}
                    </div>
                    <div class="leading-tight">
                        <h3 class="font-semibold text-gray-800">
                            {{ Auth::user()->name ?? 'Administrator' }}
                        </h3>
                        <p class="text-sm text-gray-500">
                            {{ Auth::user()->email ?? 'admin@umbara.ac.id' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Statistik Cards HANYA MUNCUL DI BERANDA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4 border border-gray-50">
                    <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="shield" class="w-6 h-6"></i></div>
                    <div><p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Admin</p><h3 class="text-2xl font-black text-gray-800" id="stat-admin">1</h3></div>
                </div>
                <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4 border border-gray-50">
                    <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="users" class="w-6 h-6"></i></div>
                    <div><p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total User</p><h3 class="text-2xl font-black text-gray-800" id="stat-user">0</h3></div>
                </div>
                <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4 border border-gray-50">
                    <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="package" class="w-6 h-6"></i></div>
                    <div><p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Komoditas</p><h3 class="text-2xl font-black text-gray-800" id="stat-brg">0</h3></div>
                </div>
                <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4 border border-gray-50">
                    <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="trending-up" class="w-6 h-6"></i></div>
                    <div><p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Peminjaman</p><h3 class="text-2xl font-black text-gray-800" id="stat-pinjam">0</h3></div>
                </div>
            </div>

            <!-- Konten Chart dan Aktivitas -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2 bg-white rounded-2xl p-6 card-shadow border border-gray-50">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800 flex items-center text-lg"><i data-lucide="bar-chart-2" class="w-5 h-5 mr-2 text-maroon"></i> Peminjaman Tahun Ini</h3>
                        <select id="beranda-chart-year" class="bg-gray-50 border border-gray-100 rounded-lg px-3 py-1 text-xs outline-none" onchange="initBerandaChart()">
                            <option value="2026">2026</option><option value="2025">2025</option>
                        </select>
                    </div>
                    <div class="h-[300px]"><canvas id="peminjamanChart"></canvas></div>
                </div>
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50 h-full">
                        <h4 class="font-bold text-gray-800 text-lg mb-6 flex justify-between items-center">Aktivitas Terbaru <i data-lucide="activity" class="w-5 h-5 text-maroon"></i></h4>
                        <div class="space-y-5 max-h-[300px] overflow-y-auto custom-scrollbar pr-2" id="activity-feed">
                            <div class="flex items-start space-x-4">
                                <div class="p-2.5 bg-red-50 rounded-lg text-maroon shadow-sm"><i data-lucide="user" class="w-4 h-4"></i></div>
                                <div class="flex-1">
                                    <p class="text-sm font-bold text-gray-800">Sistem Login - {{ Auth::user()->name ?? 'Admin' }}</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">SmartInventory Dashboard</p>
                                </div>
                                <span class="text-[10px] font-bold text-maroon bg-red-50 px-2 py-1 rounded">Baru Saja</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- HALAMAN KOMODITAS -->
        <!-- ======================= -->
        <div id="page-komoditas" class="page-content">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Daftar Komoditas</h2>
                <p class="text-gray-500 text-sm mt-1">Halaman pengelolaan daftar komoditas/barang inventaris.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                    <h4 class="font-bold text-gray-800">Tabel Komoditas</h4>
                    <div class="flex flex-wrap space-x-2 gap-y-2">
                        <button onclick="exportToExcel('tabel-komoditas', 'Data_Komoditas')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition shadow-sm">
                            <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                        </button>
                        <button onclick="openImportModal('komoditas')" class="px-4 py-2 bg-green-700 text-white text-xs rounded-lg font-bold flex items-center hover:bg-green-800 transition shadow-sm">
                            <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Impor Excel
                        </button>
                        <button onclick="openModal('modal-tambah-komoditas')" class="btn-outline-maroon px-4 py-2 text-xs rounded-lg font-bold flex items-center transition shadow-sm">
                            <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Komoditas
                        </button>
                    </div>
                </div>
                
                <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                    <div>Show <select id="show-komoditas" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none" onchange="currentPageState.komoditas=1; renderKomoditas()"><option>5</option><option>10</option><option>25</option></select> entries</div>
                    <div class="flex items-center">Search: <input type="text" id="search-komoditas" oninput="currentPageState.komoditas=1; renderKomoditas()" class="ml-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 outline-none focus:ring-1 focus:ring-maroon transition"></div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="tabel-komoditas">
                        <thead>
                            <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100 tracking-wider">
                                <th class="py-4 px-2 w-16">NO.</th>
                                <th class="py-4">Nama Komoditas</th>
                                <th class="py-4 text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-600 font-medium" id="tbody-komoditas">
                            </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center mt-6 text-sm text-gray-500">
                    <span id="info-komoditas">Showing 0 entries</span>
                    <div class="flex space-x-1" id="pagination-komoditas"></div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- HALAMAN PRODI & FAKULTAS -->
        <!-- ======================= -->
        <div id="page-prodi" class="page-content">
            <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Fakultas & Program Studi</h2>
                    <p class="text-gray-500 text-sm mt-1">Halaman pengelolaan data Fakultas & Program Studi UMBARA.</p>
                </div>
                <div class="flex flex-wrap space-x-2 gap-y-2">
                    <button onclick="exportToExcel('tabel-prodi', 'Data_Prodi')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition shadow-sm">
                        <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                    </button>
                    <button onclick="openModal('modal-tambah-fakultas')" class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-200 text-xs rounded-lg font-bold flex items-center hover:bg-gray-200 transition shadow-sm">
                        <i data-lucide="building" class="w-4 h-4 mr-2"></i> Tambah Fakultas
                    </button>
                    <button onclick="openModal('modal-tambah-prodi')" class="btn-outline-maroon px-4 py-2 text-xs rounded-lg font-bold flex items-center transition shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Program Studi
                    </button>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50">
                <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                    <div>Show <select id="show-prodi" onchange="currentPageState.prodi=1; renderProdi()" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none"><option>5</option><option>15</option><option>25</option></select> entries</div>
                    <div class="flex items-center">Search: <input type="text" id="search-prodi" oninput="currentPageState.prodi=1; renderProdi()" class="ml-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 outline-none focus:ring-1 focus:ring-maroon transition"></div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="tabel-prodi">
                        <thead>
                            <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100 tracking-wider">
                                <th class="py-4 px-2 w-16">NO.</th>
                                <th class="py-4">Fakultas</th>
                                <th class="py-4">Nama Program Studi</th>
                                <th class="py-4 text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-600 font-medium" id="tbody-prodi">
                            </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center mt-6 text-sm text-gray-500">
                    <span id="info-prodi">Showing 0 entries</span>
                    <div class="flex space-x-1" id="pagination-prodi"></div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- HALAMAN KELAS/SEMESTER -->
        <!-- ======================= -->
        <div id="page-kelas" class="page-content">
            <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Daftar Semester</h2>
                    <p class="text-gray-500 text-sm mt-1">Halaman pengelolaan data semester mahasiswa.</p>
                </div>
                <div class="flex space-x-2">
                    <button onclick="exportToExcel('tabel-kelas', 'Data_Semester')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition shadow-sm">
                        <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                    </button>
                    <button onclick="openImportModal('kelas')" class="px-4 py-2 bg-green-700 text-white text-xs rounded-lg font-bold flex items-center hover:bg-green-800 transition shadow-sm">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Impor Excel
                    </button>
                    <button onclick="openModal('modal-tambah-kelas')" class="btn-outline-maroon px-4 py-2 text-xs rounded-lg font-bold flex items-center transition shadow-sm">
                        <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Semester
                    </button>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50">
                <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                    <div>Show <select id="show-kelas" onchange="currentPageState.kelas=1; renderKelas()" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none"><option>5</option><option>10</option><option>25</option></select> entries</div>
                    <div class="flex items-center">Search: <input type="text" id="search-kelas" oninput="currentPageState.kelas=1; renderKelas()" class="ml-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 outline-none focus:ring-1 focus:ring-maroon transition"></div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="tabel-kelas">
                        <thead>
                            <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100 tracking-wider">
                                <th class="py-4 px-2 w-16">NO.</th>
                                <th class="py-4">Nama Semester</th>
                                <th class="py-4 text-center w-28">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-600 font-medium" id="tbody-kelas">
                            </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center mt-6 text-sm text-gray-500">
                    <span id="info-kelas">Showing 0 entries</span>
                    <div class="flex space-x-1" id="pagination-kelas"></div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- HALAMAN DATA USER -->
        <!-- ======================= -->
        <div id="page-users" class="page-content">
            <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Data User</h2>
                    <p class="text-gray-500 text-sm mt-1">Halaman pengelolaan akun pengguna sistem.</p>
                </div>
                <div class="flex space-x-2">
                    <button onclick="exportToExcel('tabel-users', 'Data_User')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition shadow-sm">
                        <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                    </button>
                    <button onclick="openImportModal('user')" class="px-4 py-2 bg-green-700 text-white text-xs rounded-lg font-bold flex items-center hover:bg-green-800 transition shadow-sm">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Impor Excel
                    </button>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl mb-6 card-shadow border border-gray-50">
                <div class="flex items-center justify-between cursor-pointer" onclick="toggleElement('filter-users-box')">
                    <span class="text-xs font-bold flex items-center text-maroon uppercase tracking-wider"><i data-lucide="filter" class="w-4 h-4 mr-2"></i> Filter Role</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
                </div>
                <div id="filter-users-box" class="mt-4 hidden">
                    <div class="flex flex-col sm:flex-row gap-4">
                        <select id="filter-role" class="w-full sm:w-1/2 bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm outline-none focus:ring-1 focus:ring-maroon cursor-pointer">
                            <option value="">Semua Role</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                        <div class="flex space-x-2">
                            <button onclick="currentPageState.users=1; renderUsers()" class="bg-maroon text-white px-6 py-3 rounded-lg text-xs font-bold hover:bg-maroon-dark transition w-full sm:w-auto">Cari</button>
                            <button onclick="document.getElementById('filter-role').value=''; currentPageState.users=1; renderUsers();" class="bg-gray-100 text-gray-600 border border-gray-200 px-6 py-3 rounded-lg text-xs font-bold hover:bg-gray-200 transition w-full sm:w-auto">Reset</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50">
                <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                    <div>Show <select id="show-users" onchange="currentPageState.users=1; renderUsers()" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none"><option>5</option><option>10</option><option>25</option></select> entries</div>
                    <div class="flex items-center">Search: <input type="text" id="search-users" oninput="currentPageState.users=1; renderUsers()" class="ml-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 outline-none focus:ring-1 focus:ring-maroon transition"></div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left" id="tabel-users">
                        <thead>
                            <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100 tracking-wider">
                                <th class="py-4 px-2 w-16">NO.</th>
                                <th class="py-4">NIM / ID</th>
                                <th class="py-4">Nama Lengkap</th>
                                <th class="py-4">Email</th>
                                <th class="py-4 text-center">Role</th>
                                <th class="py-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-600 font-medium" id="tbody-users">
                            </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center mt-6 text-sm text-gray-500">
                    <span id="info-users">Showing 0 entries</span>
                    <div class="flex space-x-1" id="pagination-users"></div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- PEMINJAMAN HARI INI -->
        <!-- ======================= -->
        <div id="page-peminjaman-hari-ini" class="page-content">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Peminjaman Hari Ini</h2>
                <p class="text-gray-500 text-sm mt-1">Halaman pengelolaan & persetujuan peminjaman sarana.</p>
            </div>
            
            <div class="bg-white rounded-2xl card-shadow border border-gray-50 overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-100">
                    
                    <div class="bg-blue-50 border border-blue-200 text-blue-800 text-[13px] p-5 rounded-xl flex items-start shadow-sm mb-6 leading-relaxed font-medium">
                        <i data-lucide="info" class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0 text-blue-600"></i>
                        <div>
                            <p class="mb-2">Admin dapat melakukan <b>Persetujuan</b> untuk peminjaman baru, dan <b>Validasi Pengembalian</b> jika barang telah diserahkan kembali oleh mahasiswa.</p>
                            <p class="font-bold">Pastikan melakukan pengecekan fisik sarana sebelum menyetujui pengembalian.</p>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-xl mb-6 overflow-hidden text-sm bg-gray-50/50">
                        <div class="filter-header p-4 flex justify-between items-center cursor-pointer hover:bg-gray-100 transition" onclick="toggleElement('filter-body-hari-ini')">
                            <span class="text-gray-700 flex items-center font-bold text-xs uppercase tracking-wider"><i data-lucide="filter" class="w-4 h-4 mr-2"></i> Filter Pencarian</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                        </div>
                        <div id="filter-body-hari-ini" class="p-6 bg-white border-t border-gray-200 hidden">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                                <div class="space-y-1">
                                    <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status:</label>
                                    <select id="filter-phi-status" class="w-full border border-gray-300 rounded-lg p-3 text-gray-600 outline-none focus:ring-1 focus:ring-maroon transition cursor-pointer">
                                        <option value="">Semua Status</option>
                                        <option value="menunggu">Menunggu Persetujuan</option>
                                        <option value="disetujui">Disetujui</option>
                                        <option value="menunggu_pengembalian">Menunggu Pengembalian</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="ditolak">Ditolak / Batal</option>
                                    </select>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Nama User:</label>
                                    <select id="filter-phi-user" class="w-full border border-gray-300 rounded-lg p-3 text-gray-600 outline-none focus:ring-1 focus:ring-maroon dynamic-users-options"></select>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Komoditas:</label>
                                    <select id="filter-phi-komoditas" class="w-full border border-gray-300 rounded-lg p-3 text-gray-600 outline-none focus:ring-1 focus:ring-maroon dynamic-komoditas-options"></select>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button onclick="currentPageState.phi=1; renderPeminjamanHariIni()" class="bg-maroon hover:bg-maroon-dark text-white font-bold py-3 rounded-xl flex-grow transition shadow-md">Terapkan Filter</button>
                                <button onclick="resetFilterHariIni()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 px-8 rounded-xl transition shadow-md border border-gray-200">Reset</button>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4 text-xs text-gray-600">
                        <div>Show <select id="show-phi" onchange="currentPageState.phi=1; renderPeminjamanHariIni()" class="border border-gray-200 rounded px-2 py-1 outline-none"><option>5</option><option>10</option><option>25</option></select> entries</div>
                        <div class="flex items-center">Search: <input type="text" id="search-phi" oninput="currentPageState.phi=1; renderPeminjamanHariIni()" class="ml-2 border border-gray-200 rounded-lg px-3 py-1.5 outline-none focus:ring-1 focus:ring-maroon transition" placeholder="Cari peminjam/barang..."></div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="tabel-peminjaman-hari-ini">
                            <thead>
                                <tr class="text-[11px] text-gray-400 font-bold uppercase tracking-wider border-b-2 border-gray-100">
                                    <th class="py-4 px-2 w-12">NO.</th>
                                    <th class="py-4 min-w-[150px]">Nama Peminjam</th>
                                    <th class="py-4 min-w-[150px]">Barang</th>
                                    <th class="py-4 min-w-[120px]">Tanggal</th>
                                    <th class="py-4 min-w-[100px]">Jam Pinjam</th>
                                    <th class="py-4 min-w-[100px]">Jam Kembali</th>
                                    <th class="py-4 min-w-[170px]">Status</th>
                                    <th class="py-4 text-center min-w-[180px]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-gray-700 font-medium" id="tbody-peminjaman-hari-ini">
                                </tbody>
                        </table>
                    </div>
                    <div class="flex justify-between items-center mt-6 text-sm text-gray-500">
                        <span id="info-phi">Showing 0 entries</span>
                        <div class="flex space-x-1" id="pagination-phi"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- RIWAYAT PEMINJAMAN -->
        <!-- ======================= -->
        <div id="page-riwayat-peminjaman" class="page-content">
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Riwayat Peminjaman</h2>
                <p class="text-gray-500 text-sm mt-1">Laporan histori peminjaman sarana. Bersifat Read-Only.</p>
            </div>
            
            <div class="bg-white rounded-2xl card-shadow border border-gray-50 overflow-hidden mb-6">
                <div class="p-6 border-b border-gray-100">
                    
                    <div class="bg-maroon text-white text-[13px] p-4 rounded-xl flex items-center shadow-md mb-6 font-medium tracking-wide">
                        <i data-lucide="history" class="w-5 h-5 mr-3"></i> Tabel di bawah adalah daftar histori keseluruhan peminjaman sistem. (Read Only)
                    </div>

                    <div class="border border-gray-200 rounded-xl mb-6 overflow-hidden text-sm bg-gray-50/50">
                        <div class="filter-header p-4 flex justify-between items-center cursor-pointer hover:bg-gray-100 transition" onclick="toggleElement('filter-body-riwayat')">
                            <span class="text-gray-700 flex items-center font-bold text-xs uppercase tracking-wider"><i data-lucide="filter" class="w-4 h-4 mr-2"></i> Filter Status</span>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500"></i>
                        </div>
                        <div id="filter-body-riwayat" class="p-6 bg-white border-t border-gray-200 hidden">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                                <div class="space-y-1">
                                    <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Tanggal:</label>
                                    <div class="relative">
                                        <i data-lucide="calendar" class="absolute left-3 top-3.5 w-4 h-4 text-gray-400"></i>
                                        <input type="date" id="filter-rp-tgl" class="w-full border border-gray-300 rounded-lg p-3 pl-10 text-gray-600 outline-none focus:ring-1 focus:ring-maroon transition">
                                    </div>
                                </div>
                                <div class="space-y-1">
                                    <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Status Histori:</label>
                                    <select id="filter-rp-status" class="w-full border border-gray-300 rounded-lg p-3 text-gray-600 outline-none focus:ring-1 focus:ring-maroon transition cursor-pointer">
                                        <option value="">Semua Status</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="belum_kembali">Belum Dikembalikan (Termasuk Menunggu/Disetujui)</option>
                                        <option value="menunggu_pengembalian">Menunggu Validasi</option>
                                        <option value="ditolak">Ditolak / Batal</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <button onclick="currentPageState.rp=1; renderRiwayat()" class="bg-maroon hover:bg-maroon-dark text-white font-bold py-3 rounded-xl flex-grow transition shadow-md">Cari Data</button>
                                <button onclick="resetFilterRiwayat()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 font-bold py-3 px-8 rounded-xl transition shadow-md">Reset</button>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center mb-4 text-xs text-gray-600">
                        <div>Show <select id="show-rp" onchange="currentPageState.rp=1; renderRiwayat()" class="border border-gray-200 rounded px-2 py-1 outline-none"><option>5</option><option>10</option><option>25</option></select> entries</div>
                        <div class="flex items-center">Search: <input type="text" id="search-rp" oninput="currentPageState.rp=1; renderRiwayat()" class="ml-2 border border-gray-200 rounded-lg px-3 py-1.5 outline-none focus:ring-1 focus:ring-maroon transition" placeholder="Cari peminjam/barang..."></div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse" id="tabel-riwayat">
                            <thead>
                                <tr class="text-[11px] text-gray-400 font-bold uppercase tracking-wider border-b-2 border-gray-100">
                                    <th class="py-4 px-2 w-12">NO.</th>
                                    <th class="py-4 min-w-[150px]">Nama Peminjam</th>
                                    <th class="py-4 min-w-[150px]">Barang</th>
                                    <th class="py-4 min-w-[120px]">Tanggal</th>
                                    <th class="py-4 min-w-[100px]">Jam Pinjam</th>
                                    <th class="py-4 min-w-[100px]">Jam Kembali</th>
                                    <th class="py-4 min-w-[170px]">Status</th>
                                    <th class="py-4 text-center min-w-[120px]">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-gray-700 font-medium" id="tbody-riwayat-peminjaman">
                                </tbody>
                        </table>
                    </div>
                    <div class="flex justify-between items-center mt-6 text-sm text-gray-500">
                        <span id="info-rp">Showing 0 entries</span>
                        <div class="flex space-x-1" id="pagination-rp"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- HALAMAN LAPORAN -->
        <!-- ======================= -->
        <div id="page-laporan" class="page-content bg-transparent">
            <div class="bg-white p-5 rounded-2xl card-shadow border border-gray-100 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                    <div class="space-y-1 md:col-span-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Periode</label>
                        <div class="relative">
                            <i data-lucide="calendar" class="w-4 h-4 absolute left-3 top-3 text-gray-400"></i>
                            <input type="date" id="lap-periode" class="w-full pl-9 pr-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm outline-none focus:border-maroon transition" placeholder="Pilih Tanggal">
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Jenis Laporan</label>
                        <select id="lap-jenis" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm outline-none focus:border-maroon transition appearance-none cursor-pointer"><option value="">Semua</option></select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Jenis Barang</label>
                        <select id="lap-barang" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm outline-none focus:border-maroon transition appearance-none cursor-pointer dynamic-komoditas-options"><option value="">Semua</option></select>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</label>
                        <select id="lap-status" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm outline-none focus:border-maroon transition appearance-none cursor-pointer">
                            <option value="">Semua</option>
                            <option value="selesai">Selesai</option>
                            <option value="disetujui">Sedang Dipinjam</option>
                            <option value="ditolak">Dibatalkan / Ditolak</option>
                        </select>
                    </div>
                    <div class="flex space-x-2 h-[42px]">
                        <button onclick="renderLaporanUI()" class="bg-maroon hover:bg-maroon-dark text-white px-6 rounded-xl text-sm font-bold shadow-md transition flex items-center justify-center flex-1"><i data-lucide="search" class="w-4 h-4 mr-2"></i> Cari</button>
                        <button onclick="resetLaporanFilter()" class="bg-white border border-gray-200 text-gray-600 px-4 rounded-xl text-sm font-bold hover:bg-gray-50 transition flex items-center justify-center"><i data-lucide="rotate-ccw" class="w-4 h-4 mr-2"></i> Reset</button>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="bg-white p-5 rounded-2xl card-shadow border border-gray-50 flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute right-4 top-4 bg-red-50 p-2.5 rounded-xl"><i data-lucide="calendar" class="w-5 h-5 text-red-400"></i></div>
                    <p class="text-[11px] font-bold text-gray-500 mb-1">Total Peminjaman</p>
                    <h3 class="text-3xl font-black text-gray-800" id="lap-total">0</h3>
                    <p class="text-[10px] text-gray-400 mt-1">Total seluruh peminjaman</p>
                </div>
                <div class="bg-white p-5 rounded-2xl card-shadow border border-gray-50 flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute right-4 top-4 bg-green-50 p-2.5 rounded-xl"><i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i></div>
                    <p class="text-[11px] font-bold text-gray-500 mb-1">Selesai</p>
                    <h3 class="text-3xl font-black text-gray-800" id="lap-selesai">0</h3>
                    <p class="text-[10px] text-gray-400 mt-1" id="lap-selesai-pct">0% dari total</p>
                </div>
                <div class="bg-white p-5 rounded-2xl card-shadow border border-gray-50 flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute right-4 top-4 bg-yellow-50 p-2.5 rounded-xl"><i data-lucide="clock" class="w-5 h-5 text-yellow-500"></i></div>
                    <p class="text-[11px] font-bold text-gray-500 mb-1">Sedang Dipinjam</p>
                    <h3 class="text-3xl font-black text-gray-800" id="lap-sedang">0</h3>
                    <p class="text-[10px] text-gray-400 mt-1" id="lap-sedang-pct">0% dari total</p>
                </div>
                <div class="bg-white p-5 rounded-2xl card-shadow border border-gray-50 flex flex-col justify-center relative overflow-hidden">
                    <div class="absolute right-4 top-4 bg-red-50 p-2.5 rounded-xl"><i data-lucide="x-circle" class="w-5 h-5 text-red-500"></i></div>
                    <p class="text-[11px] font-bold text-gray-500 mb-1">Dibatalkan / Ditolak</p>
                    <h3 class="text-3xl font-black text-gray-800" id="lap-batal">0</h3>
                    <p class="text-[10px] text-gray-400 mt-1" id="lap-batal-pct">0% dari total</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50 h-[380px] flex flex-col">
                    <h3 class="font-bold text-gray-800 mb-4 text-sm">Grafik Peminjaman per Bulan</h3>
                    <div class="flex-grow relative w-full h-full"><canvas id="lapBarChart"></canvas></div>
                </div>
                <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50 h-[380px] flex flex-col">
                    <h3 class="font-bold text-gray-800 mb-4 text-sm">Peminjaman per Jenis Barang</h3>
                    <div class="flex-grow flex items-center justify-between">
                        <div class="w-1/2 relative h-[250px]"><canvas id="lapDonutChart"></canvas></div>
                        <div class="w-1/2 pl-6 overflow-y-auto max-h-[250px] custom-scrollbar space-y-3" id="lap-donut-legend">
                            </div>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 text-xs text-gray-500">
                    <h4 class="font-bold text-gray-800 text-sm mb-4 sm:mb-0">Detail Laporan Peminjaman</h4>
                    <div class="flex space-x-4 items-center">
                        <button onclick="exportToExcel('tabel-laporan', 'Laporan_Peminjaman')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition shadow-sm">
                            <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                        </button>
                        <div>Show <select id="show-laporan" onchange="currentPageState.laporan=1; renderLaporanUI()" class="bg-gray-50 border border-gray-200 rounded-lg px-2 py-1 outline-none"><option>10</option><option>25</option><option>50</option></select></div>
                        <div class="flex items-center">Search: <input type="text" id="search-laporan" oninput="currentPageState.laporan=1; renderLaporanUI()" class="ml-2 bg-gray-50 border border-gray-200 rounded-lg px-3 py-1.5 outline-none focus:ring-1 focus:ring-maroon transition"></div>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="tabel-laporan">
                        <thead>
                            <tr class="text-[11px] text-gray-400 uppercase font-bold border-b-2 border-gray-100 tracking-wider">
                                <th class="py-4 px-2 w-16">NO.</th>
                                <th class="py-4">Nama User</th>
                                <th class="py-4">Komoditas</th>
                                <th class="py-4">Tanggal</th>
                                <th class="py-4">Waktu Pinjam</th>
                                <th class="py-4">Petugas Validasi</th>
                                <th class="py-4 text-center">Status Transaksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-600 font-medium" id="tbody-laporan">
                            </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center mt-6 text-sm text-gray-500">
                    <span id="info-laporan">Showing 0 entries</span>
                    <div class="flex space-x-1" id="pagination-laporan"></div>
                </div>
            </div>
        </div>

        <!-- ======================= -->
        <!-- HALAMAN PROFIL -->
        <!-- ======================= -->
        <div id="page-profil" class="page-content">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-800 tracking-tight">Pengaturan Profil</h2>
                <p class="text-gray-500 text-sm mt-1">Kelola informasi data diri dan keamanan akun Anda.</p>
            </div>
            <div class="bg-white rounded-3xl p-8 lg:p-10 card-shadow border border-gray-100/50 max-w-4xl">
                <div class="flex flex-col sm:flex-row items-center sm:items-start space-y-4 sm:space-y-0 sm:space-x-8 mb-10 pb-10 border-b border-gray-100">
                    <div class="w-32 h-32 bg-maroon rounded-full flex items-center justify-center text-white text-5xl font-black shadow-xl border-4 border-red-50 flex-shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="text-center sm:text-left mt-3">
                        <h3 class="text-3xl font-bold text-gray-800">{{ Auth::user()->name ?? 'Administrator' }}</h3>
                        <p class="text-gray-500 font-medium mb-4">{{ Auth::user()->email ?? 'admin@umbara.ac.id' }}</p>
                        <span class="bg-red-50 text-maroon font-bold px-4 py-1.5 rounded-lg text-xs uppercase tracking-wider border border-red-100">{{ Auth::user()->role ?? 'Admin' }}</span>
                    </div>
                </div>
                
                <form action="{{ Route::has('admin.profile.update') ? route('admin.profile.update') : '#' }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ Auth::user()->name ?? '' }}" class="w-full bg-gray-50 border border-gray-200 p-4 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition" required>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Email Address</label>
                            <input type="email" name="email" value="{{ Auth::user()->email ?? '' }}" class="w-full bg-gray-50 border border-gray-200 p-4 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition" required>
                        </div>
                        <div class="space-y-2 md:col-span-2 border-t border-gray-100 pt-6 mt-2">
                            <h4 class="font-bold text-gray-800 text-sm mb-4"><i data-lucide="lock" class="w-4 h-4 inline mr-2 text-maroon"></i>Ubah Kata Sandi (Opsional)</h4>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Password Baru</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full bg-gray-50 border border-gray-200 p-4 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-gray-500 uppercase tracking-wider block">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" placeholder="Kosongkan jika tidak diubah" class="w-full bg-gray-50 border border-gray-200 p-4 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition">
                        </div>
                    </div>
                    <div class="pt-8 flex justify-end">
                        <button type="submit" class="bg-maroon hover:bg-[#4a0a12] transition text-white px-10 py-4 rounded-xl text-sm font-bold shadow-xl w-full sm:w-auto">Simpan Perubahan Profil</button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <!-- FOOTER DASHBOARD -->
    <footer class="p-8 pt-4 border-t border-gray-100 text-[10px] text-gray-400 flex justify-between bg-white w-full">
        <p class="font-medium">© {{ date('Y') }} SmartInventory UMBARA. All rights reserved.</p>
        <p class="font-medium">Sistem Inventaris v2.0</p>
    </footer>
    </main>

    <!-- ======================= -->
    <!-- MODAL - MODAL APLIKASI  -->
    <!-- ======================= -->

    <div id="modal-logout" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm text-center p-8 border border-gray-100 animate-in fade-in zoom-in duration-200">
            <div class="w-20 h-20 bg-red-50 text-maroon rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner">
                <i data-lucide="log-out" class="w-10 h-10 ml-1"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2 tracking-tight">Konfirmasi Keluar</h3>
            <p class="text-sm text-gray-500 mb-8 leading-relaxed">Apakah Anda yakin ingin keluar dari sesi Dashboard SmartInventory ini?</p>
            <form method="POST" action="{{ route('logout') }}" class="flex space-x-3">
                @csrf
                <button type="button" onclick="closeModal('modal-logout')" class="px-6 py-3.5 bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-xl text-sm font-bold w-full transition border border-gray-200">Batal</button>
                <button type="submit" class="px-6 py-3.5 bg-maroon text-white hover:bg-[#4a0a12] rounded-xl text-sm font-bold w-full shadow-md transition">Ya, Keluar</button>
            </form>
        </div>
    </div>

    <div id="modal-konfirmasi-validasi" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-sm text-center p-8 animate-in fade-in zoom-in duration-200">
            <div class="w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-yellow-umbara bg-yellow-50 text-yellow-600">
                <i data-lucide="help-circle" class="w-10 h-10"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-2" id="modal-validasi-title">Setujui Peminjaman?</h3>
            <p class="text-sm text-gray-500 mb-8" id="modal-validasi-desc">Status peminjaman ini akan berubah sesuai dengan konfirmasi Anda.</p>
            <form id="form-validasi" action="#" method="POST" class="flex justify-center space-x-3">
                @csrf
                <button type="button" onclick="closeModal('modal-konfirmasi-validasi')" class="px-8 py-3.5 bg-gray-100 border border-gray-200 text-gray-700 hover:bg-gray-200 rounded-xl text-sm font-bold transition w-full">Batal</button>
                <button type="submit" class="px-8 py-3.5 bg-green-600 hover:bg-green-700 text-white rounded-xl text-sm font-bold shadow-md transition w-full flex justify-center items-center"><i data-lucide="check" class="w-4 h-4 mr-2"></i> Lanjutkan</button>
            </form>
        </div>
    </div>

    <div id="modal-tolak-peminjaman" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 border border-gray-100 animate-in fade-in zoom-in duration-200">
            <h3 class="text-xl font-bold text-gray-800 mb-2 tracking-tight">Tolak Peminjaman</h3>
            <p class="text-xs text-gray-500 mb-6">Silakan masukkan alasan penolakan. Pesan ini akan dilihat oleh pengguna di dashboard mereka.</p>
            <form id="form-tolak" action="#" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="ditolak">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Alasan Penolakan</label>
                    <textarea name="catatan_admin" rows="3" placeholder="Contoh: Barang sedang dalam perbaikan..." class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition" required></textarea>
                </div>
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeModal('modal-tolak-peminjaman')" class="text-sm font-bold px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 rounded-xl transition">Batal</button>
                    <button type="submit" class="text-sm font-bold px-6 py-3.5 bg-red-600 hover:bg-red-700 text-white rounded-xl shadow-md transition flex items-center"><i data-lucide="x-circle" class="w-4 h-4 mr-2"></i> Konfirmasi Tolak</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modals untuk Tambah Data Master -->
    <div id="modal-tambah-fakultas" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 border border-gray-100 animate-in fade-in zoom-in duration-200">
            <h3 class="text-xl font-bold text-gray-800 mb-6 tracking-tight">Tambah Fakultas</h3>
            <form action="/admin/prodi/store" method="POST" class="space-y-5"> 
                @csrf
                <input type="hidden" name="nama_prodi" value="-">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Fakultas</label>
                    <input type="text" name="fakultas" placeholder="Contoh: Fakultas Teknik" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition" required>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeModal('modal-tambah-fakultas')" class="text-sm font-bold px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 rounded-xl transition">Batal</button>
                    <button type="submit" class="text-sm font-bold px-6 py-3.5 bg-maroon hover:bg-[#4a0a12] text-white rounded-xl shadow-md transition flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i> Simpan Fakultas</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-tambah-prodi" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 border border-gray-100 animate-in fade-in zoom-in duration-200">
            <h3 class="text-xl font-bold text-gray-800 mb-6 tracking-tight">Tambah Program Studi</h3>
            <form action="/admin/prodi/store" method="POST" class="space-y-5"> 
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Pilih Fakultas</label>
                    <div class="relative">
                        <select name="fakultas" id="modal-select-fakultas" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition appearance-none cursor-pointer" required>
                            <option value="">-- Pilih Fakultas --</option>
                        </select>
                        <i data-lucide="chevron-down" class="absolute right-4 top-4 w-4 h-4 text-gray-400 pointer-events-none"></i>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Program Studi</label>
                    <input type="text" name="nama_prodi" placeholder="Contoh: Ilmu Komputer" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition" required>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeModal('modal-tambah-prodi')" class="text-sm font-bold px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 rounded-xl transition">Batal</button>
                    <button type="submit" class="text-sm font-bold px-6 py-3.5 bg-maroon hover:bg-[#4a0a12] text-white rounded-xl shadow-md transition flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i> Simpan Prodi</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-tambah-komoditas" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 border border-gray-100 animate-in fade-in zoom-in duration-200">
            <h3 class="text-xl font-bold text-gray-800 mb-6 tracking-tight">Tambah Komoditas</h3>
            <form action="/admin/komoditas/store" method="POST" class="space-y-5"> 
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Komoditas / Barang</label>
                    <input type="text" name="nama_komoditas" placeholder="Contoh: Proyektor Epson" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition" required>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeModal('modal-tambah-komoditas')" class="text-sm font-bold px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 rounded-xl transition">Batal</button>
                    <button type="submit" class="text-sm font-bold px-6 py-3.5 bg-maroon hover:bg-[#4a0a12] text-white rounded-xl shadow-md transition flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-tambah-kelas" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-md p-8 border border-gray-100 animate-in fade-in zoom-in duration-200">
            <h3 class="text-xl font-bold text-gray-800 mb-6 tracking-tight">Tambah Semester</h3>
            <form action="/admin/kelas/store" method="POST" class="space-y-5"> 
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Semester (1-8)</label>
                    <div class="relative">
                        <select name="nama_kelas" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 focus:border-maroon transition appearance-none cursor-pointer" required>
                            <option value="">Pilih Semester</option>
                            <option value="Semester 1">Semester 1</option>
                            <option value="Semester 2">Semester 2</option>
                            <option value="Semester 3">Semester 3</option>
                            <option value="Semester 4">Semester 4</option>
                            <option value="Semester 5">Semester 5</option>
                            <option value="Semester 6">Semester 6</option>
                            <option value="Semester 7">Semester 7</option>
                            <option value="Semester 8">Semester 8</option>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 absolute right-4 top-4 pointer-events-none"></i>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-4">
                    <button type="button" onclick="closeModal('modal-tambah-kelas')" class="text-sm font-bold px-6 py-3.5 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 rounded-xl transition">Batal</button>
                    <button type="submit" class="text-sm font-bold px-6 py-3.5 bg-maroon hover:bg-[#4a0a12] text-white rounded-xl shadow-md transition flex items-center"><i data-lucide="save" class="w-4 h-4 mr-2"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-tambah-user" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg p-8 border border-gray-100 animate-in fade-in zoom-in duration-200">
            <h3 class="text-xl font-bold text-gray-800 mb-6 tracking-tight">Tambah Pengguna Baru</h3>
            <form action="/admin/users/store" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="John Doe" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 transition" required>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">NIM / Identifier (Mahasiswa)</label>
                        <input type="text" name="identifier" placeholder="123456789" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 transition">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Email Address</label>
                        <input type="email" name="email" placeholder="john@umbara.ac.id" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 transition" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Password Login</label>
                        <input type="password" name="password" placeholder="Minimal 6 Karakter" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 transition" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2">Role Akses</label>
                        <div class="relative">
                            <select name="role" class="w-full bg-gray-50 border border-gray-200 p-3.5 rounded-xl text-sm outline-none focus:ring-2 focus:ring-maroon/20 transition cursor-pointer appearance-none" required>
                                <option value="user">User Biasa</option>
                                <option value="admin">Administrator (Akses Penuh)</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 absolute right-4 top-4 pointer-events-none"></i>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-50 mt-6">
                    <button type="button" onclick="closeModal('modal-tambah-user')" class="text-sm font-bold px-6 py-3.5 bg-gray-100 hover:bg-gray-200 border border-gray-200 text-gray-700 rounded-xl transition">Batal</button>
                    <button type="submit" class="text-sm font-bold px-6 py-3.5 bg-maroon hover:bg-[#4a0a12] text-white rounded-xl shadow-md transition flex items-center"><i data-lucide="user-plus" class="w-4 h-4 mr-2"></i> Buat Akun</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Impor Data Master -->
    <div id="modal-import" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="flex justify-between items-center p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800" id="import-title">Impor Excel</h3>
                <button onclick="closeModal('modal-import')" class="text-gray-400 hover:text-maroon transition"><i data-lucide="x"></i></button>
            </div>
            <form action="/admin/import/excel" method="POST" enctype="multipart/form-data" class="p-8">
                @csrf
                <input type="hidden" name="jenis_data" id="import-type">
                <div class="bg-yellow-umbara/90 text-yellow-900 p-5 rounded-xl mb-6 shadow-sm border border-yellow-500">
                    <h5 class="font-bold text-sm mb-2 flex items-center"><i data-lucide="alert-triangle" class="w-4 h-4 mr-2"></i> Perhatian!</h5>
                    <p class="text-xs leading-relaxed font-medium">Sistem akan otomatis menghiraukan data duplikat. Pastikan format kolom sesuai dengan standar sistem. <a href="#" class="underline font-bold hover:text-white transition">Unduh Template Disini</a></p>
                </div>
                <div class="space-y-3 mb-8">
                    <label class="text-xs font-bold text-gray-500 uppercase tracking-wider">Pilih File Excel (.xlsx, .csv)</label>
                    <div class="flex border-2 border-dashed border-gray-200 rounded-xl overflow-hidden bg-gray-50 hover:bg-gray-100 transition cursor-pointer relative">
                        <input type="file" name="file_excel" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept=".xlsx, .xls, .csv" required>
                        <div class="px-6 py-6 w-full text-center flex flex-col items-center justify-center pointer-events-none">
                            <i data-lucide="upload-cloud" class="w-8 h-8 text-gray-400 mb-2"></i>
                            <span class="text-sm text-gray-500 font-bold">Klik atau drag file ke sini</span>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('modal-import')" class="px-6 py-3 bg-gray-100 text-gray-700 rounded-xl text-sm font-bold hover:bg-gray-200 border border-gray-200 transition">Batal</button>
                    <button type="submit" class="px-6 py-3 bg-green-700 text-white rounded-xl text-sm font-bold hover:bg-green-800 shadow-md transition flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2"></i> Proses Impor</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Detail Peminjaman (Read Only) -->
    <div id="modal-detail-peminjaman" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-y-auto custom-scrollbar animate-in fade-in zoom-in duration-200">
            <div class="flex justify-between items-center p-5 border-b border-gray-100 sticky top-0 bg-white z-10">
                <h3 class="text-lg font-bold text-gray-800 tracking-tight">Detail Peminjaman</h3>
                <button type="button" onclick="closeModal('modal-detail-peminjaman')" class="text-gray-400 hover:text-maroon transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    
                    <div class="space-y-5">
                        <div class="header-detail-merah shadow-sm">
                            <i data-lucide="user" class="w-4 h-4 mr-2"></i> Data Mahasiswa Peminjam
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-gray-500">Nomor Identitas (NIM)</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="hash"></i>
                                <input type="text" id="det-mhs-nim" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-gray-500">Nama Lengkap Mahasiswa</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="user"></i>
                                <input type="text" id="det-mhs-nama" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-gray-500">Program Studi</label>
                                <div class="input-icon-wrapper">
                                    <i data-lucide="book-open"></i>
                                    <input type="text" id="det-mhs-prodi" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-gray-500">Semester</label>
                                <div class="input-icon-wrapper">
                                    <i data-lucide="building-2"></i>
                                    <input type="text" id="det-mhs-semester" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-gray-500">Nomor Handphone (WhatsApp)</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="phone"></i>
                                <input type="text" id="det-mhs-hp" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-5">
                        <div class="header-detail-merah shadow-sm bg-[#b45309]">
                            <i data-lucide="file-text" class="w-4 h-4 mr-2"></i> Data Transaksi
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-gray-500">Nama Komoditas / Barang</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="package"></i>
                                <input type="text" id="det-pinjam-brg" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-gray-500">Tanggal Transaksi</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="calendar"></i>
                                <input type="text" id="det-pinjam-tgl" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-gray-500">Jam Pinjam</label>
                                <div class="input-icon-wrapper">
                                    <i data-lucide="clock"></i>
                                    <input type="text" id="det-pinjam-mulai" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                                </div>
                            </div>
                            <div class="space-y-1">
                                <label class="text-[11px] font-bold text-gray-500">Jam Kembali</label>
                                <div class="input-icon-wrapper">
                                    <i data-lucide="clock"></i>
                                    <input type="text" id="det-pinjam-selesai" class="input-with-icon font-semibold bg-gray-100 cursor-not-allowed" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-gray-500">Status Saat Ini</label>
                            <div class="input-icon-wrapper">
                                <i data-lucide="info"></i>
                                <input type="text" id="det-pinjam-status" class="input-with-icon font-bold bg-gray-100 cursor-not-allowed uppercase text-maroon" readonly>
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="text-[11px] font-bold text-gray-500">Catatan Admin / Peminjam</label>
                            <textarea id="det-pinjam-catatan" rows="2" class="w-full bg-gray-100 border border-[#f3f4f6] rounded-lg p-3 text-[13px] outline-none cursor-not-allowed font-medium text-gray-600" readonly></textarea>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Bagian ini akan diisi tombol aksi dinamis via JS -->
            <div id="modal-detail-footer" class="p-5 border-t border-gray-100 flex justify-end items-center sticky bottom-0 bg-gray-50 z-10 space-x-3">
                <button type="button" onclick="closeModal('modal-detail-peminjaman')" class="px-6 py-2.5 text-sm text-gray-700 bg-white border border-gray-200 hover:bg-gray-100 rounded-lg font-bold transition">Tutup</button>
                <div id="modal-dynamic-actions" class="flex space-x-2"></div>
            </div>
        </div>
    </div>


    <!-- ======================= -->
    <!-- SCRIPT INJECTION DATA   -->
    <!-- ======================= -->
    <script type="application/json" id="data-komoditas">{!! json_encode($komoditas ?? []) !!}</script>
    <script type="application/json" id="data-kelas">{!! json_encode($kelas ?? []) !!}</script>
    <script type="application/json" id="data-prodi">{!! json_encode($prodi ?? []) !!}</script>
    <script type="application/json" id="data-users">{!! json_encode($users ?? []) !!}</script>
    <script type="application/json" id="data-peminjaman">{!! json_encode($peminjaman ?? []) !!}</script>

    <!-- ======================= -->
    <!-- JS LOGIC ADMIN FULL     -->
    <!-- ======================= -->
    <script>
        // Logika Notifikasi Hilang dalam 3 Detik
        document.addEventListener("DOMContentLoaded", function() {
            setTimeout(function() {
                let toasts = document.querySelectorAll('.toast-alert');
                toasts.forEach(function(toast) {
                    toast.classList.add('opacity-0');
                    setTimeout(() => { toast.remove(); }, 500);
                });
            }, 3000);
        });

        // Deklarasi Global Chart Instances
        let peminjamanChartInstance = null;
        let laporanBarChartInstance = null;
        let laporanPieChartInstance = null;

        // FUNGSI GET SAFEDATA (ANTI JSON ERROR BLADE)
        function getSafeData(id) {
            try {
                let el = document.getElementById(id);
                if (!el) return [];
                let content = el.textContent.trim();
                if (!content || content.includes('{' + '!!') || content.includes('{' + '{') || content.startsWith('<' + '?php')) return [];
                return JSON.parse(content);
            } catch (e) {
                console.error('Parse error on ' + id, e);
                return [];
            }
        }

        const serverData = {
            komoditas: getSafeData('data-komoditas'),
            kelas: getSafeData('data-kelas'),
            prodi: getSafeData('data-prodi'),
            users: getSafeData('data-users'),
            peminjaman: getSafeData('data-peminjaman')
        };
console.log(serverData);
        // State Manajemen Halaman & Paginasi
        let currentPageState = {
            komoditas: 1, kelas: 1, prodi: 1, users: 1,
            phi: 1, rp: 1, laporan: 1
        };

        // Format Tampilan Waktu UI
        function formatFullDate(dateStr) {
            if(!dateStr) return '-';
            const date = new Date(dateStr);
            if(isNaN(date)) return dateStr;
            const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            return `${days[date.getDay()]}, ${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
        }
        
        function formatJamWBadge(jam) {
            if(!jam || jam === '-' || jam === 'null') return '<span class="text-gray-400 font-bold">-</span>';
            return `<span class="bg-gray-100 text-gray-700 px-2 py-1 rounded text-xs font-bold inline-flex items-center border border-gray-200"><i data-lucide="clock" class="w-3 h-3 mr-1"></i> ${jam}</span>`;
        }

        // ============================================
        // LOGIC PENENTUAN STATUS DINAMIS (STATE MACHINE)
        // ============================================
        function determineState(p) {
            let st = p.status ? p.status.toLowerCase() : '';
            let val = p.status_validasi ? p.status_validasi.toLowerCase() : '';
            
            if (val === 'ditolak' || st === 'ditolak') return 'ditolak';

            // Tahap 1: Belum Diapa-apain
            if (val === 'belum divalidasi' && st === 'belum dikembalikan') return 'menunggu';
            // Tahap 1 Selesai: Admin Setujui
            if (val === 'sudah divalidasi' && st === 'belum dikembalikan') return 'disetujui';
            // Tahap 2: Mhs Kembalikan, Menunggu Admin ngecek
            if (st === 'akan kembali' || (val === 'belum divalidasi' && st === 'sudah dikembalikan')) return 'menunggu_pengembalian';
            // Tahap 2 Selesai: Admin Cek dan Validasi Pengembalian
            if (val === 'sudah divalidasi' && (st === 'sudah dikembalikan' || st === 'selesai')) return 'selesai';
            
            // Fallbacks Backup
            if (st.includes('belum') && !val.includes('sudah')) return 'menunggu';
            if (st.includes('belum') && val.includes('sudah')) return 'disetujui';
            if (st.includes('akan') || st.includes('menunggu')) return 'menunggu_pengembalian';
            if (st.includes('sudah dikembalikan') || st.includes('selesai')) return 'selesai';
            
            return 'menunggu'; 
        }

        function getStatusUI(p) {
            let state = determineState(p);
            if (state === 'menunggu') {
                return { 
                    state: 'menunggu', 
                    badge: '<span class="inline-flex items-center bg-yellow-100 text-yellow-700 font-bold px-3 py-1 rounded-full text-[10px] tracking-wider border border-yellow-200 shadow-sm whitespace-nowrap"><i data-lucide="clock" class="w-3 h-3 mr-1.5"></i> Menunggu</span>'
                };
            } else if (state === 'disetujui') {
                return { 
                    state: 'disetujui', 
                    badge: '<span class="inline-flex items-center bg-green-100 text-green-700 font-bold px-3 py-1 rounded-full text-[10px] tracking-wider border border-green-200 shadow-sm whitespace-nowrap"><i data-lucide="check" class="w-3 h-3 mr-1.5"></i> Disetujui (Sedang Dipinjam)</span>'
                };
            } else if (state === 'menunggu_pengembalian') {
                return { 
                    state: 'menunggu_pengembalian', 
                    badge: '<span class="inline-flex items-center bg-blue-100 text-blue-700 font-bold px-3 py-1 rounded-full text-[10px] tracking-wider border border-blue-200 shadow-sm whitespace-nowrap"><i data-lucide="refresh-cw" class="w-3 h-3 mr-1.5"></i> Menunggu Pengembalian</span>'
                };
            } else if (state === 'ditolak') {
                return {
                    state: 'ditolak',
                    badge: '<span class="inline-flex items-center bg-red-100 text-red-700 font-bold px-3 py-1 rounded-full text-[10px] tracking-wider border border-red-200 shadow-sm whitespace-nowrap"><i data-lucide="x-circle" class="w-3 h-3 mr-1.5"></i> Ditolak</span>'
                }
            } else {
                return { 
                    state: 'selesai', 
                    badge: '<span class="inline-flex items-center bg-gray-100 text-gray-700 font-bold px-3 py-1 rounded-full text-[10px] tracking-wider border border-gray-300 shadow-sm whitespace-nowrap"><i data-lucide="check-circle" class="w-3 h-3 mr-1.5"></i> Selesai</span>'
                };
            }
        }

        // --- EXCEL EXPORT ---
        function exportToExcel(tableId, filename) {
            let table = document.getElementById(tableId);
            if (!table) return alert("Tabel tidak ditemukan!");
            let rows = table.querySelectorAll('tr');
            let csv = [];
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll('td, th');
                let len = cols.length;
                if(cols[len-1] && cols[len-1].innerText.toLowerCase().includes("aksi")) len = len - 1; 
                for (let j = 0; j < len; j++) { row.push('"' + cols[j].innerText.trim().replace(/"/g, '""') + '"'); }
                csv.push(row.join(','));
            }
            let csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
            let downloadLink = document.createElement('a');
            downloadLink.download = filename + '_' + new Date().getTime() + '.csv';
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            alert("File CSV (Excel) berhasil diunduh!");
        }

        function openImportModal(type) {
            document.getElementById('import-type').value = type;
            document.getElementById('import-title').innerText = 'Impor Excel ke Data ' + type.toUpperCase();
            openModal('modal-import');
        }

        // --- RENDER LOGIC Paginasi ---
        function renderPaginationUI(totalItems, limit, currentPage, table) {
            let totalPages = Math.ceil(totalItems / limit) || 1;
            let prevDisabled = currentPage === 1 ? 'cursor-not-allowed opacity-50 bg-gray-50' : 'hover:bg-gray-100 text-gray-700 bg-white';
            let nextDisabled = currentPage === totalPages ? 'cursor-not-allowed opacity-50 bg-gray-50' : 'hover:bg-gray-100 text-gray-700 bg-white';
            return `
                <button onclick="changePage('${table}', ${currentPage > 1 ? currentPage - 1 : 1})" class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs font-bold transition shadow-sm ${prevDisabled}" ${currentPage === 1 ? 'disabled' : ''}>Prev</button>
                <button class="px-3 py-1.5 bg-maroon text-white rounded-lg text-xs font-bold shadow-sm">${currentPage}</button>
                <button onclick="changePage('${table}', ${currentPage < totalPages ? currentPage + 1 : totalPages})" class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs font-bold transition shadow-sm ${nextDisabled}" ${currentPage === totalPages ? 'disabled' : ''}>Next</button>
            `;
        }
        
        function changePage(table, page) {
            currentPageState[table] = page;
            if(table === 'komoditas') renderKomoditas();
            if(table === 'kelas') renderKelas();
            if(table === 'prodi') renderProdi();
            if(table === 'users') renderUsers();
            if(table === 'phi') renderPeminjamanHariIni();
            if(table === 'rp') renderRiwayat();
            if(table === 'laporan') renderLaporanUI();
        }

        // ==== RENDER DATA MASTER ====
        function renderKomoditas() {
            let tbody = document.getElementById('tbody-komoditas');
            let search = document.getElementById('search-komoditas').value.toLowerCase();
            let limit = parseInt(document.getElementById('show-komoditas').value);
            let page = currentPageState.komoditas;
            
            let filtered = serverData.komoditas.filter(k => k.nama_komoditas && k.nama_komoditas.toLowerCase().includes(search));
            let start = (page - 1) * limit;
            let paginated = filtered.slice(start, start + limit);
            
            tbody.innerHTML = paginated.map((k, i) => `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                    <td class="py-4 px-2 font-medium text-gray-500">${start + i + 1}</td>
                    <td class="py-4 px-2 font-bold text-gray-800">${k.nama_komoditas}</td>
                    <td class="py-4 px-2 text-center">
                        <form action="/admin/komoditas/destroy/${k.id}" method="POST" class="inline" onsubmit="return confirm('Hapus komoditas?');">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-[11px] font-bold hover:bg-red-100 transition shadow-sm"><i data-lucide="trash-2" class="w-3.5 h-3.5 mr-1"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            `).join('');

            if(paginated.length === 0) tbody.innerHTML = `<tr><td colspan="3" class="text-center py-12 text-gray-400 italic text-sm">Belum ada data komoditas.</td></tr>`;

            let end = start + paginated.length;
            document.getElementById('info-komoditas').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${end} of ${filtered.length} entries` : 'Showing 0 entries';
            document.getElementById('pagination-komoditas').innerHTML = renderPaginationUI(filtered.length, limit, page, 'komoditas');
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        function renderProdi() {
            let tbody = document.getElementById('tbody-prodi');
            let search = document.getElementById('search-prodi').value.toLowerCase();
            let limit = parseInt(document.getElementById('show-prodi').value);
            let page = currentPageState.prodi;
            
            let filtered = serverData.prodi.filter(k => k.nama_prodi && k.nama_prodi.toLowerCase().includes(search));
            let start = (page - 1) * limit;
            let paginated = filtered.slice(start, start + limit);
            
            tbody.innerHTML = paginated.map((k, i) => `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                    <td class="py-4 px-2 font-medium text-gray-500">${start + i + 1}</td>
                    <td class="py-4 px-2 font-medium text-gray-700">${k.fakultas || '-'}</td>
                    <td class="py-4 px-2 font-bold text-gray-800">${k.nama_prodi}</td>
                    <td class="py-4 px-2 text-center">
                        <form action="/admin/prodi/destroy/${k.id}" method="POST" class="inline" onsubmit="return confirm('Hapus prodi?');">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-[11px] font-bold hover:bg-red-100 transition shadow-sm"><i data-lucide="trash-2" class="w-3.5 h-3.5 mr-1"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            `).join('');

            if(paginated.length === 0) tbody.innerHTML = `<tr><td colspan="4" class="text-center py-12 text-gray-400 italic text-sm">Belum ada data prodi.</td></tr>`;

            document.getElementById('info-prodi').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${start + paginated.length} of ${filtered.length} entries` : 'Showing 0 entries';
            document.getElementById('pagination-prodi').innerHTML = renderPaginationUI(filtered.length, limit, page, 'prodi');
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        function renderKelas() {
            let tbody = document.getElementById('tbody-kelas');
            let search = document.getElementById('search-kelas').value.toLowerCase();
            let limit = parseInt(document.getElementById('show-kelas').value);
            let page = currentPageState.kelas;
            
            let filtered = serverData.kelas.filter(k => k.nama_kelas && k.nama_kelas.toLowerCase().includes(search));
            let start = (page - 1) * limit;
            let paginated = filtered.slice(start, start + limit);
            
            tbody.innerHTML = paginated.map((k, i) => `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                    <td class="py-4 px-2 font-medium text-gray-500">${start + i + 1}</td>
                    <td class="py-4 px-2 font-bold text-gray-800">${k.nama_kelas}</td>
                    <td class="py-4 px-2 text-center">
                        <form action="/admin/kelas/destroy/${k.id}" method="POST" class="inline" onsubmit="return confirm('Hapus semester?');">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-[11px] font-bold hover:bg-red-100 transition shadow-sm"><i data-lucide="trash-2" class="w-3.5 h-3.5 mr-1"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            `).join('');

            if(paginated.length === 0) tbody.innerHTML = `<tr><td colspan="3" class="text-center py-12 text-gray-400 italic text-sm">Belum ada data semester.</td></tr>`;

            document.getElementById('info-kelas').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${start + paginated.length} of ${filtered.length} entries` : 'Showing 0 entries';
            document.getElementById('pagination-kelas').innerHTML = renderPaginationUI(filtered.length, limit, page, 'kelas');
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        function renderUsers() {
            let tbody = document.getElementById('tbody-users');
            let search = document.getElementById('search-users').value.toLowerCase();
            let roleFilter = document.getElementById('filter-role').value;
            let limit = parseInt(document.getElementById('show-users').value);
            let page = currentPageState.users;

            let filtered = serverData.users.filter(u => u.name && u.name.toLowerCase().includes(search) || u.email.toLowerCase().includes(search) || (u.identifier && u.identifier.includes(search)));
            if(roleFilter) filtered = filtered.filter(u => u.role === roleFilter);

            let start = (page - 1) * limit;
            let paginated = filtered.slice(start, start + limit);
            
            tbody.innerHTML = paginated.map((u, i) => {
                let roleBadge = u.role === 'admin' 
                    ? '<span class="inline-flex items-center bg-red-50 text-maroon font-bold px-3 py-1 rounded-full text-[10px] uppercase tracking-wider border border-red-200 shadow-sm"><i data-lucide="shield" class="w-3 h-3 mr-1.5"></i> Admin</span>' 
                    : '<span class="inline-flex items-center bg-blue-50 text-blue-700 font-bold px-3 py-1 rounded-full text-[10px] uppercase tracking-wider border border-blue-200 shadow-sm"><i data-lucide="user" class="w-3 h-3 mr-1.5"></i> User</span>';
                
                return `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                    <td class="py-4 px-2 font-medium text-gray-500">${start + i + 1}</td>
                    <td class="py-4 px-2 font-bold text-gray-700">${u.identifier || '-'}</td>
                    <td class="py-4 px-2 font-bold text-gray-800">${u.name}</td>
                    <td class="py-4 px-2 text-gray-600">${u.email}</td>
                    <td class="py-4 px-2 text-center">${roleBadge}</td>
                    <td class="py-4 px-2 text-center">
                        <form action="/admin/users/destroy/${u.id}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?');">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="inline-flex items-center px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-[11px] font-bold hover:bg-red-100 transition shadow-sm"><i data-lucide="trash-2" class="w-3.5 h-3.5 mr-1.5"></i> Hapus</button>
                        </form>
                    </td>
                </tr>
            `}).join('');

            if(paginated.length === 0) tbody.innerHTML = `<tr><td colspan="6" class="text-center py-12 text-gray-400 italic text-sm">Data pengguna kosong.</td></tr>`;

            document.getElementById('info-users').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${start + paginated.length} of ${filtered.length} entries` : 'Showing 0 entries';
            document.getElementById('pagination-users').innerHTML = renderPaginationUI(filtered.length, limit, page, 'users');
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        // ====== LOGIKA PEMINJAMAN ====== 
        function resetFilterHariIni() {
            document.getElementById('filter-phi-user').value = '';
            document.getElementById('filter-phi-komoditas').value = '';
            document.getElementById('filter-phi-status').value = '';
            document.getElementById('search-phi').value = '';
            currentPageState.phi = 1;
            renderPeminjamanHariIni();
        }

        function resetFilterRiwayat() {
            document.getElementById('filter-rp-tgl').value = '';
            document.getElementById('filter-rp-status').value = '';
            document.getElementById('search-rp').value = '';
            currentPageState.rp = 1;
            renderRiwayat();
        }

        function openModalValidasi(id, type) {
            const form = document.getElementById('form-validasi');
            // Menambah ?action= sesuai di web.php untuk tahap validasi yang benar
            form.action = `/admin/peminjaman/validasi/${id}?action=${type}`; 
            
            const title = document.getElementById('modal-validasi-title');
            const desc = document.getElementById('modal-validasi-desc');
            
            if(type === 'setujui') {
                title.innerText = 'Setujui Peminjaman?';
                desc.innerText = 'Status barang akan berubah menjadi disetujui untuk dipinjam.';
            } else {
                title.innerText = 'Validasi Pengembalian?';
                desc.innerText = 'Peminjam telah mengembalikan barang. Pastikan kondisi fisik barang dalam keadaan baik sebelum memvalidasi.';
            }
            openModal('modal-konfirmasi-validasi');
        }

        function openModalTolak(id) {
            const form = document.getElementById('form-tolak');
            form.action = `/admin/peminjaman/update/${id}`;
            openModal('modal-tolak-peminjaman');
        }

        // ====== FUNGSI UNTUK MEMBUKA MODAL EDIT/DETAIL ======
        function openDetailPeminjaman(id) {
            const p = serverData.peminjaman.find(item => item.id == id);
            if (!p) return alert('Data peminjaman tidak ditemukan!');

            let ui = getStatusUI(p);
            
            // Mapping Data Mahasiswa
            document.getElementById('det-mhs-nim').value = p.user ? (p.user.identifier || p.user.email) : '-';
            document.getElementById('det-mhs-nama').value = p.user ? p.user.name : '-';
            document.getElementById('det-mhs-prodi').value = p.user ? (p.user.prodi || '-') : '-';
            document.getElementById('det-mhs-semester').value = p.user ? (p.user.semester || '-') : '-';
            document.getElementById('det-mhs-hp').value = p.user ? (p.user.whatsapp || '-') : '-';
            
            // Mapping Data Transaksi (Read Only)
            document.getElementById('det-pinjam-brg').value = p.komoditas ? p.komoditas.nama_komoditas : '-';
            document.getElementById('det-pinjam-tgl').value = formatFullDate(p.tanggal_pinjam);
            document.getElementById('det-pinjam-mulai').value = p.jam_pinjam || '-';
            document.getElementById('det-pinjam-selesai').value = p.jam_kembali || '-';
            
            // Text Status dan Catatan
            let rawStatusText = ui.badge.replace(/<[^>]*>?/gm, '').trim(); // Buang tag HTML dari badge
            document.getElementById('det-pinjam-status').value = rawStatusText;
            document.getElementById('det-pinjam-catatan').value = p.catatan || 'Tidak ada catatan.';
            
            // Injeksi Tombol Aksi Dinamis ke dalam Modal Footer
            let dynamicActions = '';
            if(ui.state === 'menunggu') {
                dynamicActions = `
                    <button type="button" onclick="closeModal('modal-detail-peminjaman'); openModalTolak(${p.id})" class="px-5 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-bold shadow-sm transition flex items-center"><i data-lucide="x" class="w-4 h-4 mr-2"></i> Tolak</button>
                    <button type="button" onclick="closeModal('modal-detail-peminjaman'); openModalValidasi(${p.id}, 'setujui')" class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-bold shadow-sm transition flex items-center"><i data-lucide="check" class="w-4 h-4 mr-2"></i> Setujui</button>
                `;
            } else if(ui.state === 'menunggu_pengembalian') {
                dynamicActions = `
                    <button type="button" onclick="closeModal('modal-detail-peminjaman'); openModalValidasi(${p.id}, 'kembali')" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-bold shadow-sm transition flex items-center"><i data-lucide="check-circle" class="w-4 h-4 mr-2"></i> Validasi Pengembalian</button>
                `;
            }
            document.getElementById('modal-dynamic-actions').innerHTML = dynamicActions;

            openModal('modal-detail-peminjaman');
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        // --- RENDER TABEL PEMINJAMAN HARI INI (VALIDASI 2 TAHAP) ---
        function renderPeminjamanHariIni() { 
            let tbody = document.getElementById('tbody-peminjaman-hari-ini');
            let search = document.getElementById('search-phi').value.toLowerCase();
            let limit = parseInt(document.getElementById('show-phi').value);
            let page = currentPageState.phi;

            let filtered = serverData.peminjaman;
            let fUser = document.getElementById('filter-phi-user').value;
            let fKom = document.getElementById('filter-phi-komoditas').value;
            let fStatus = document.getElementById('filter-phi-status').value;
            
            if(fUser) filtered = filtered.filter(p => p.user_id == fUser);
            if(fKom) filtered = filtered.filter(p => p.komoditas_id == fKom);
            if(fStatus) filtered = filtered.filter(p => determineState(p) === fStatus);

            if(search) {
                filtered = filtered.filter(p => {
                    let uName = p.user ? p.user.name.toLowerCase() : '';
                    let kName = p.komoditas ? p.komoditas.nama_komoditas.toLowerCase() : '';
                    return uName.includes(search) || kName.includes(search);
                });
            }

            let start = (page - 1) * limit;
            let paginated = filtered.slice(start, start + limit);

            tbody.innerHTML = paginated.map((p, i) => {
                let uName = p.user ? p.user.name : 'Unknown User';
                let kName = p.komoditas ? p.komoditas.nama_komoditas : 'Unknown Barang';
                let ui = getStatusUI(p);

                // DYNAMIC ACTIONS SESUAI STATUS (SELALU ADA TOMBOL DETAIL)
                let actBtns = `<button onclick="openDetailPeminjaman(${p.id})" class="inline-flex items-center px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 border border-gray-200 rounded-lg text-[10px] font-bold shadow-sm transition mr-1" title="Lihat Detail"><i data-lucide="eye" class="w-3.5 h-3.5 mr-1"></i> Detail</button>`;

                if(ui.state === 'menunggu') {
                    actBtns += `
                        <button onclick="openModalValidasi(${p.id}, 'setujui')" class="inline-flex items-center px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-[10px] font-bold shadow-sm transition mr-1" title="Setujui"><i data-lucide="check" class="w-3.5 h-3.5"></i></button>
                        <button onclick="openModalTolak(${p.id})" class="inline-flex items-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-[10px] font-bold shadow-sm transition" title="Tolak"><i data-lucide="x" class="w-3.5 h-3.5"></i></button>
                    `;
                } else if(ui.state === 'menunggu_pengembalian') {
                    actBtns += `
                        <button onclick="openModalValidasi(${p.id}, 'kembali')" class="inline-flex items-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-[10px] font-bold shadow-sm transition" title="Validasi Pengembalian"><i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-1"></i> Validasi</button>
                    `;
                }
                
                // Menentukan Tampilan Jam Kembali (hanya jika sudah diserahkan/selesai)
                let displayJamKembali = (ui.state === 'menunggu_pengembalian' || ui.state === 'selesai') && p.jam_kembali ? formatJamWBadge(p.jam_kembali) : formatJamWBadge('-');

                return `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                    <td class="py-4 px-2 font-medium text-gray-500">${start + i + 1}</td>
                    <td class="py-4 px-2 font-bold text-gray-800">${uName}</td>
                    <td class="py-4 px-2 font-medium text-gray-700">${kName}</td>
                    <td class="py-4 px-2 text-gray-600 text-xs">${formatFullDate(p.tanggal_pinjam)}</td>
                    <td class="py-4 px-2">${formatJamWBadge(p.jam_pinjam)}</td>
                    <td class="py-4 px-2">${displayJamKembali}</td>
                    <td class="py-4 px-2">${ui.badge}</td>
                    <td class="py-4 px-2 text-center">
                        <div class="flex justify-center items-center gap-2 flex-wrap">${actBtns}</div>
                    </td>
                </tr>
            `}).join('');

            if(paginated.length === 0) tbody.innerHTML = `<tr><td colspan="8" class="text-center py-12 text-gray-400 italic text-sm">Tidak ada permohonan peminjaman hari ini.</td></tr>`;

            document.getElementById('info-phi').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${start + paginated.length} of ${filtered.length} entries` : 'Showing 0 entries';
            document.getElementById('pagination-phi').innerHTML = renderPaginationUI(filtered.length, limit, page, 'phi');
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        // --- RENDER TABEL RIWAYAT (READ ONLY) ---
        function renderRiwayat() { 
            let tbody = document.getElementById('tbody-riwayat-peminjaman');
            let search = document.getElementById('search-rp').value.toLowerCase();
            let limit = parseInt(document.getElementById('show-rp').value);
            let page = currentPageState.rp;

            let filtered = serverData.peminjaman;
            let fTgl = document.getElementById('filter-rp-tgl').value;
            let fStatus = document.getElementById('filter-rp-status').value;
            
            if(fTgl) filtered = filtered.filter(p => p.tanggal_pinjam === fTgl);
            if(fStatus) {
                filtered = filtered.filter(p => {
                    let state = determineState(p);
                    if(fStatus === 'selesai') return state === 'selesai';
                    if(fStatus === 'menunggu_pengembalian') return state === 'menunggu_pengembalian';
                    if(fStatus === 'ditolak') return state === 'ditolak';
                    if(fStatus === 'belum_kembali') return state !== 'selesai' && state !== 'menunggu_pengembalian' && state !== 'ditolak';
                    return true;
                });
            }

            if(search) {
                filtered = filtered.filter(p => {
                    let uName = p.user ? p.user.name.toLowerCase() : '';
                    let kName = p.komoditas ? p.komoditas.nama_komoditas.toLowerCase() : '';
                    return uName.includes(search) || kName.includes(search);
                });
            }

            let start = (page - 1) * limit;
            let paginated = filtered.slice(start, start + limit);

            tbody.innerHTML = paginated.map((p, i) => {
                let uName = p.user ? p.user.name : 'Unknown User';
                let kName = p.komoditas ? p.komoditas.nama_komoditas : 'Unknown Barang';
                let ui = getStatusUI(p);
                let state = ui.state;
                let displayJamKembali = (state === 'menunggu_pengembalian' || state === 'selesai') && p.jam_kembali ? formatJamWBadge(p.jam_kembali) : formatJamWBadge('-');

                return `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition">
                    <td class="py-4 px-2 font-medium text-gray-500">${start + i + 1}</td>
                    <td class="py-4 px-2 font-bold text-gray-800">${uName}</td>
                    <td class="py-4 px-2 font-medium text-gray-700">${kName}</td>
                    <td class="py-4 px-2 text-gray-600 text-xs">${formatFullDate(p.tanggal_pinjam)}</td>
                    <td class="py-4 px-2">${formatJamWBadge(p.jam_pinjam)}</td>
                    <td class="py-4 px-2">${displayJamKembali}</td>
                    <td class="py-4 px-2">${ui.badge}</td>
                    <td class="py-4 px-2 text-center">
                        <div class="flex justify-center items-center">
                            <!-- KIRIM ID KE MODAL DETAIL AGAR BERFUNGSI PENUH -->
                            <button onclick="openDetailPeminjaman(${p.id})" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-maroon hover:text-white border border-gray-200 hover:border-maroon text-gray-700 rounded-lg text-[10px] font-bold shadow-sm transition"><i data-lucide="eye" class="w-3.5 h-3.5 mr-1.5"></i> Detail Transaksi</button>
                        </div>
                    </td>
                </tr>
            `}).join('');

            if(paginated.length === 0) tbody.innerHTML = `<tr><td colspan="8" class="text-center py-12 text-gray-400 italic text-sm">Tidak ada histori riwayat peminjaman.</td></tr>`;

            document.getElementById('info-rp').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${start + paginated.length} of ${filtered.length} entries` : 'Showing 0 entries';
            document.getElementById('pagination-rp').innerHTML = renderPaginationUI(filtered.length, limit, page, 'rp');
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        // --- LOGIKA LAPORAN PENUH SESUAI GAMBAR ---
        function resetLaporanFilter() {
            document.getElementById('lap-periode').value = '';
            document.getElementById('lap-jenis').value = '';
            document.getElementById('lap-barang').value = '';
            document.getElementById('lap-status').value = '';
            document.getElementById('search-laporan').value = '';
            currentPageState.laporan = 1;
            renderLaporanUI();
        }

        function renderLaporanUI() {
            let fPeriode = document.getElementById('lap-periode').value;
            let fBrg = document.getElementById('lap-barang').value;
            let fStat = document.getElementById('lap-status').value;
            let search = document.getElementById('search-laporan').value.toLowerCase();
            
            let filtered = serverData.peminjaman;
            if(fPeriode) filtered = filtered.filter(p => p.tanggal_pinjam === fPeriode);
            if(fBrg) filtered = filtered.filter(p => p.komoditas_id == fBrg);
            if(fStat) {
                if(fStat === 'selesai') filtered = filtered.filter(p => determineState(p) === 'selesai');
                if(fStat === 'disetujui') filtered = filtered.filter(p => determineState(p) === 'disetujui' || determineState(p) === 'menunggu_pengembalian');
                if(fStat === 'ditolak') filtered = filtered.filter(p => determineState(p) === 'ditolak');
            }
            if(search) {
                filtered = filtered.filter(p => {
                    let uName = p.user ? p.user.name.toLowerCase() : '';
                    let kName = p.komoditas ? p.komoditas.nama_komoditas.toLowerCase() : '';
                    return uName.includes(search) || kName.includes(search);
                });
            }

            // Update Cards Summary
            let total = filtered.length;
            let selesai = filtered.filter(p => determineState(p) === 'selesai').length;
            let dipinjam = filtered.filter(p => determineState(p) === 'disetujui' || determineState(p) === 'menunggu_pengembalian').length;
            let batal = filtered.filter(p => determineState(p) === 'ditolak').length;

            document.getElementById('lap-total').innerText = total;
            document.getElementById('lap-selesai').innerText = selesai;
            document.getElementById('lap-sedang').innerText = dipinjam;
            document.getElementById('lap-batal').innerText = batal;
            
            if(total > 0) {
                document.getElementById('lap-selesai-pct').innerText = (selesai/total*100).toFixed(1)+'% dari total';
                document.getElementById('lap-sedang-pct').innerText = (dipinjam/total*100).toFixed(1)+'% dari total';
                document.getElementById('lap-batal-pct').innerText = (batal/total*100).toFixed(1)+'% dari total';
            } else {
                document.getElementById('lap-selesai-pct').innerText = '0%';
                document.getElementById('lap-sedang-pct').innerText = '0%';
                document.getElementById('lap-batal-pct').innerText = '0%';
            }

            // Update Tabel Bawah
            let tbody = document.getElementById('tbody-laporan');
            let limit = parseInt(document.getElementById('show-laporan').value);
            let page = currentPageState.laporan;
            let start = (page - 1) * limit;
            let paginated = filtered.slice(start, start + limit);

            tbody.innerHTML = paginated.map((p,i) => {
                let ui = getStatusUI(p);
                let petugas = p.petugas ? `<span class="text-xs font-bold text-gray-700 bg-gray-100 px-2 py-1 rounded border border-gray-200"><i data-lucide="shield-check" class="w-3 h-3 inline mr-1 text-maroon"></i>${p.petugas}</span>` : '<span class="text-xs text-gray-400 italic">Belum divalidasi</span>';
                
                return `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50">
                    <td class="py-4 px-2 font-medium text-gray-500">${start + i + 1}</td>
                    <td class="py-4 px-2 font-bold text-gray-800">${p.user ? p.user.name : '-'}</td>
                    <td class="py-4 px-2 text-gray-700 font-medium">${p.komoditas ? p.komoditas.nama_komoditas : '-'}</td>
                    <td class="py-4 px-2 text-xs text-gray-600 font-bold">${formatFullDate(p.tanggal_pinjam)}</td>
                    <td class="py-4 px-2 text-xs">
                        <div class="flex items-center text-gray-500"><i data-lucide="arrow-up-right" class="w-3 h-3 text-red-500 mr-1"></i> ${p.jam_pinjam || '-'}</div>
                        <div class="flex items-center text-gray-500 mt-1"><i data-lucide="arrow-down-left" class="w-3 h-3 text-green-500 mr-1"></i> ${p.jam_kembali || '-'}</div>
                    </td>
                    <td class="py-4 px-2">${petugas}</td>
                    <td class="py-4 px-2 text-center">${ui.badge}</td>
                </tr>
            `}).join('');

            if(paginated.length===0) tbody.innerHTML = `<tr><td colspan="7" class="text-center py-12 text-gray-400 italic text-sm">Tidak ada data laporan ditemukan.</td></tr>`;

            document.getElementById('info-laporan').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${start+paginated.length} of ${filtered.length} entries` : 'Showing 0 entries';
            document.getElementById('pagination-laporan').innerHTML = renderPaginationUI(filtered.length, limit, page, 'laporan');

            renderLaporanCharts(filtered);
            if(typeof lucide !== 'undefined') lucide.createIcons();
        }

        // --- RENDER GRAFIK LAPORAN ---
        function renderLaporanCharts(dataArr) {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const colorsMap = ['#800000', '#cc0000', '#facc15', '#22c55e', '#64748b', '#3b82f6', '#0ea5e9', '#ec4899'];

            // === BAR CHART (BULAN) ===
            if(laporanBarChartInstance) laporanBarChartInstance.destroy();
            let dataBar = Array(12).fill(0);
            dataArr.forEach(p => { 
                if(p.tanggal_pinjam) { 
                    let m = parseInt(p.tanggal_pinjam.split('-')[1]) - 1; 
                    if(m>=0 && m<12) dataBar[m]++;
                } 
            });

            // Set ke 6 Bulan Terakhir berdasarkan Bulan Ini agar dinamis
            let currMonth = new Date().getMonth();
            let currYear = new Date().getFullYear().toString();
            let displayLabels = [];
            let displayData = [];
            for(let i=5; i>=0; i--) {
                let m = (currMonth - i + 12) % 12;
                displayLabels.push(months[m] + " '" + currYear.substring(2));
                displayData.push(dataBar[m]);
            }

            const ctxBar = document.getElementById('lapBarChart');
            if(ctxBar) {
                laporanBarChartInstance = new Chart(ctxBar.getContext('2d'), {
                    type: 'bar',
                    data: { labels: displayLabels, datasets: [{ data: displayData, backgroundColor: '#800000', borderRadius: 2, barThickness: 35 }] },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f3f4f6' } }, x: { grid: { display: false } } } }
                });
            }

            // === DONUT CHART (JENIS BARANG) ===
            if(laporanPieChartInstance) laporanPieChartInstance.destroy();
            let bMap = {};
            dataArr.forEach(p => { 
                let name = p.komoditas ? p.komoditas.nama_komoditas : 'Lainnya';
                bMap[name] = (bMap[name]||0)+1; 
            });
            let labelsD = Object.keys(bMap), dataD = Object.values(bMap);
            if(labelsD.length===0){ labelsD=['Belum ada data']; dataD=[1]; }

            const ctxPie = document.getElementById('lapDonutChart');
            if(ctxPie) {
                laporanPieChartInstance = new Chart(ctxPie.getContext('2d'), {
                    type: 'doughnut',
                    data: { labels: labelsD, datasets: [{ data: dataD, backgroundColor: colorsMap.slice(0, labelsD.length), borderWidth: 2 }] },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { display: false } } }
                });
            }

            // Legend Donut
            let totD = dataD.reduce((a,b)=>a+b,0);
            document.getElementById('lap-donut-legend').innerHTML = labelsD.map((l,i) => {
                if(l==='Belum ada data') return '';
                let pct = totD > 0 ? ((dataD[i]/totD)*100).toFixed(1) : 0;
                return `
                <div class="flex justify-between items-center text-xs p-2 hover:bg-gray-50 rounded-lg transition">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full mr-3 shadow-sm" style="background-color:${colorsMap[i%colorsMap.length]}"></div>
                        <span class="font-bold text-gray-700">${l}</span>
                    </div>
                    <span class="text-gray-500 font-medium">${dataD[i]} <span class="text-gray-400 ml-1">(${pct}%)</span></span>
                </div>`;
            }).join('');
        }

        function initBerandaChart() {
            const canvas = document.getElementById('peminjamanChart');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (peminjamanChartInstance) peminjamanChartInstance.destroy();
            
            let counts = Array(12).fill(0);
            let yr = document.getElementById('beranda-chart-year').value;
            serverData.peminjaman.forEach(p => {
                if(p.tanggal_pinjam && p.tanggal_pinjam.startsWith(yr)) {
                    let monthIdx = parseInt(p.tanggal_pinjam.split('-')[1]) - 1;
                    counts[monthIdx]++;
                }
            });

            peminjamanChartInstance = new Chart(ctx, {
                type: 'bar',
                data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], datasets: [{ label: 'Peminjaman', data: counts, backgroundColor: '#6b0f1a', borderRadius: 6, barThickness: 20 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: 10, grid: { borderDash: [5, 5], color: '#f1f1f1' } }, x: { grid: { display: false } } } }
            });
        }

        // UPDATE DASHBOARD STATS (BERANDA)
        function updateStats() {
            document.getElementById('stat-admin').innerText = serverData.users.filter(u => u.role === 'admin').length;
            document.getElementById('stat-user').innerText = serverData.users.length;
            document.getElementById('stat-brg').innerText = serverData.komoditas.length;
            document.getElementById('stat-pinjam').innerText = serverData.peminjaman.length;
        }

        function toggleSidebar() { document.getElementById('sidebar').classList.toggle('open'); }
        function toggleSubmenu(id) { document.getElementById(id).classList.toggle('hidden'); }
        function toggleElement(id) { document.getElementById(id).classList.toggle('hidden'); if(typeof lucide !== 'undefined') lucide.createIcons(); }
        function openModal(id) { document.getElementById(id).classList.remove('hidden'); document.body.style.overflow = 'hidden'; }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.style.overflow = 'auto'; }

        function switchPage(pageId) {
            document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
            document.getElementById('page-' + pageId).classList.add('active');
            
            document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
            const activeNav = document.getElementById('menu-' + pageId);
            if(activeNav) {
                if(activeNav.classList.contains('text-white/60')) {
                    document.querySelectorAll('#sub-peminjaman div').forEach(el => el.classList.replace('text-white', 'text-white/60'));
                    activeNav.classList.replace('text-white/60', 'text-white');
                } else {
                    activeNav.classList.add('active');
                }
            }
            
            // Logika Header Profil Khusus Beranda
            if(pageId === 'beranda') {
                document.getElementById('header-profil').style.display = 'flex';
            } else {
                document.getElementById('header-profil').style.display = 'none';
            }
            
            localStorage.setItem('activeTab', pageId);
            if(window.innerWidth < 1024) document.getElementById('sidebar').classList.remove('open');
            window.scrollTo(0,0);
            
            if(pageId === 'beranda') initBerandaChart();
            if(pageId === 'laporan') renderLaporanUI();
        }

        window.onload = function() {
            lucide.createIcons();
            
            // Populating Dropdowns Filter & Selects
            let usrOpts = '<option value="">Semua User..</option>' + serverData.users.map(u => `<option value="${u.id}">${u.name}</option>`).join('');
            document.getElementById('filter-phi-user').innerHTML = usrOpts;
            
            let komOpts = '<option value="">Semua Komoditas..</option>' + serverData.komoditas.map(k => `<option value="${k.id}">${k.nama_komoditas}</option>`).join('');
            document.getElementById('filter-phi-komoditas').innerHTML = komOpts;
            
            let detailKomOpts = serverData.komoditas.map(k => `<option value="${k.id}">${k.nama_komoditas}</option>`).join('');
            document.getElementById('det-pinjam-brg').innerHTML = detailKomOpts;
            
            let lapKomOpts = '<option value="">Semua</option>' + serverData.komoditas.map(k => `<option value="${k.id}">${k.nama_komoditas}</option>`).join('');
            document.querySelectorAll('.dynamic-komoditas-options').forEach(e => e.innerHTML = lapKomOpts);

            renderKomoditas(); renderKelas(); renderProdi(); renderUsers();
            renderPeminjamanHariIni(); renderRiwayat(); renderLaporanUI();
            updateStats();

            // SCRIPT UNTUK MODAL TAMBAH PRODI (AMBIL DARI FAKULTAS YANG ADA)
            let modalFakultasSelect = document.getElementById('modal-select-fakultas');
            if(modalFakultasSelect && serverData.prodi.length > 0) {
                let uniqueFak = [...new Set(serverData.prodi.map(item => item.fakultas).filter(Boolean))];
                uniqueFak.forEach(fak => {
                    let opt = document.createElement('option');
                    opt.value = fak;
                    opt.textContent = fak;
                    modalFakultasSelect.appendChild(opt);
                });
            }

            const savedTab = localStorage.getItem('activeTab');
            if(savedTab) { switchPage(savedTab); } else { switchPage('beranda'); }
        };
    </script>
</body>
</html>