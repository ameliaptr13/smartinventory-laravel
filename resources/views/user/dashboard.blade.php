@php
    date_default_timezone_set('Asia/Jakarta');
    $serverToday = date('Y-m-d');
    
    // Mengambil data dari database dengan pengaman ekstra
    $komoditas = [];
    $peminjaman = [];
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('komoditas')) {
            $komoditas = \App\Models\Komoditas::all();
        }
        
        if (\Illuminate\Support\Facades\Schema::hasTable('peminjamans')) {
            $query = \App\Models\Peminjaman::query();
            
            // Pengamanan cek foreign key dengan cakupan penamaan field yang lebih luas
            if (\Illuminate\Support\Facades\Schema::hasColumn('peminjamans', 'user_id')) {
                $query->where('user_id', auth()->id());
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('peminjamans', 'id_user')) {
                $query->where('id_user', auth()->id());
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('peminjamans', 'mahasiswa_id')) {
                $query->where('mahasiswa_id', auth()->id());
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('peminjamans', 'id_mahasiswa')) {
                $query->where('id_mahasiswa', auth()->id());
            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('peminjamans', 'nim') && auth()->check() && auth()->user()->nim) {
                $query->where('nim', auth()->user()->nim);
            }
            
            // Mengambil semua data peminjaman user ini
            // Jika ada query reject/filter di Laravel, kita panggil values() agar JS menerimanya sbg Array, bukan Object
            $peminjaman = $query->orderBy('created_at', 'desc')->get()->values();
        }
    } catch (\Exception $e) {
        // Abaikan dan lanjutkan (fallback aman ke array kosong)
    }
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - SmartInventory UMBARA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        maroon: {
                            50: '#fdf3f4', 100: '#fbe5e7', 500: '#a31b2c',
                            700: '#7B0B16', 800: '#5C0810', 900: '#4A060C',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        body { background-color: #f8f9fa; color: #333; }
        .sidebar { background-color: #5C0810; width: 280px; transition: all 0.3s ease; }
        .nav-section-title { color: rgba(255, 255, 255, 0.4); font-size: 0.65rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; padding: 1.5rem 1.5rem 0.5rem; }
        .nav-item { display: flex; align-items: center; padding: 0.8rem 1.5rem; color: rgba(255, 255, 255, 0.7); font-size: 0.875rem; font-weight: 500; cursor: pointer; transition: all 0.2s; position: relative; }
        .nav-item:hover { color: white; background-color: rgba(255, 255, 255, 0.05); }
        .nav-item.active { color: white; background-color: #7B0B16; border-radius: 0.5rem; margin: 0 1rem; padding: 0.8rem 1rem; }
        .submenu { padding-left: 3.5rem; position: relative; }
        .submenu-item { display: block; padding: 0.6rem 0; color: rgba(255, 255, 255, 0.6); font-size: 0.8rem; cursor: pointer; transition: all 0.2s; }
        .submenu-item:hover, .submenu-item.active { color: white; }
        .card-shadow { box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02); }
        .page-content { display: none; animation: fadeIn 0.3s ease-in-out; }
        .page-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
        .modal-overlay { background-color: rgba(0, 0, 0, 0.5); backdrop-filter: blur(3px); z-index: 1000; }
        .tab-btn.active { color: #7B0B16; border-bottom: 2px solid #7B0B16; font-weight: 600; }
    </style>
</head>
<body class="flex h-screen overflow-hidden">

    @if(session('success'))
        <div class="auto-hide-alert fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-xl z-[999] flex items-center font-medium transition-opacity duration-500">
            <i data-lucide="check-circle" class="w-5 h-5 mr-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="auto-hide-alert fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-xl z-[999] flex items-center font-medium transition-opacity duration-500">
            <i data-lucide="alert-circle" class="w-5 h-5 mr-2"></i> {{ session('error') }}
        </div>
    @endif

    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-[90] hidden transition-opacity md:hidden" onclick="toggleSidebarMobile()"></div>

    <aside id="sidebar" class="sidebar fixed md:relative inset-y-0 left-0 flex flex-col h-full z-[100] flex-shrink-0 transform -translate-x-full md:translate-x-0">
        <div class="p-6 flex items-center justify-between border-b border-white/10">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-10 object-contain" onerror="this.style.display='none'">
                <div class="text-white">
                    <h1 class="font-bold text-sm tracking-wide leading-tight">SMARTINVENTORY<br>UMBARA</h1>
                    <p class="text-[9px] opacity-70 mt-0.5">Universitas Muhammadiyah<br>Bogor Raya</p>
                </div>
            </div>
            <button class="text-white/70 hover:text-white md:hidden" onclick="toggleSidebarMobile()">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <nav class="flex-grow overflow-y-auto py-4">
            <div class="nav-section-title">MENU UTAMA</div>
            <div onclick="navigate('beranda')" id="nav-beranda" class="nav-item active">
                <i data-lucide="layout-grid" class="w-5 h-5 mr-3"></i> Beranda
            </div>

            <div class="nav-section-title">DAFTAR MENU</div>
            
            <div id="nav-peminjaman-parent" class="nav-item" onclick="toggleSubmenu()">
                <i data-lucide="layers" class="w-5 h-5 mr-3"></i> 
                <span class="flex-grow">Peminjaman</span>
                <i data-lucide="chevron-down" id="peminjaman-chevron" class="w-4 h-4 transition-transform duration-200 transform rotate-180"></i>
            </div>
            
            <div id="submenu-peminjaman" class="submenu block">
                <div onclick="navigate('hari-ini')" id="nav-hari-ini" class="submenu-item">
                    Peminjaman Hari Ini
                </div>
                <div onclick="navigate('riwayat')" id="nav-riwayat" class="submenu-item mt-2">
                    Riwayat Peminjaman
                </div>
            </div>

            <div class="nav-section-title mt-4">PENGATURAN</div>
            <div onclick="navigate('profil')" id="nav-profil" class="nav-item">
                <i data-lucide="settings" class="w-5 h-5 mr-3"></i> Pengaturan Profil
            </div>
            
            <div onclick="openModal('modal-logout')" class="nav-item mt-2 hover:bg-red-500/20 text-red-300 hover:text-white">
                <i data-lucide="log-out" class="w-5 h-5 mr-3"></i> Keluar
            </div>
        </nav>
    </aside>

    <div class="flex-grow flex flex-col min-w-0 h-screen overflow-hidden bg-[#F8F9FA]">
        
        <header class="bg-[#F8F9FA] px-6 md:px-8 py-5 flex justify-between items-center z-40 sticky top-0 border-b border-gray-200/50">
            <div class="flex items-center space-x-4">
                <button class="text-maroon-700 hover:bg-maroon-50 p-2 rounded-lg transition md:hidden" onclick="toggleSidebarMobile()">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>
                <div>
                    <h2 id="topbar-title" class="text-xl md:text-2xl font-bold text-gray-800 tracking-tight">
                        @php
                            $hour = date('H');
                            if ($hour >= 5 && $hour < 11) { $salam = 'Selamat Pagi'; } 
                            elseif ($hour >= 11 && $hour < 15) { $salam = 'Selamat Siang'; } 
                            elseif ($hour >= 15 && $hour < 18) { $salam = 'Selamat Sore'; } 
                            else { $salam = 'Selamat Malam'; }
                        @endphp
                        {{ $salam }}, {{ explode(' ', Auth::user()->name ?? 'User')[0] }}! 👋
                    </h2>
                    <p id="topbar-subtitle" class="text-[11px] md:text-sm text-gray-500 mt-0.5">
                        Senang melihatmu kembali. Mau pinjam apa hari ini?
                    </p>
                </div>
            </div>
            
            <div id="top-profile-section" class="flex items-center space-x-3 cursor-pointer hover:bg-gray-100 p-1.5 md:pr-3 rounded-xl transition" onclick="navigate('profil')">
                <div id="top-profile-pic" class="w-9 h-9 md:w-10 md:h-10 bg-maroon-800 rounded-full flex items-center justify-center text-white font-bold shadow-md bg-cover bg-center">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                </div>
                <div class="hidden md:block">
                    <p class="text-sm font-bold text-gray-800 leading-tight">{{ auth()->user()?->name ?? 'User' }}</p>
                    <p class="text-[11px] text-gray-500">{{ auth()->user()?->email ?? 'user@example.com' }}</p>
                </div>
            </div>
        </header>

        <main class="flex-grow overflow-y-auto p-4 md:p-8 custom-scrollbar relative">
            
            <div id="page-beranda" class="page-content active max-w-7xl mx-auto">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
                    <div class="bg-white p-5 md:p-6 rounded-2xl card-shadow border border-gray-100 flex flex-col">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-maroon-800 text-white rounded-xl flex items-center justify-center mb-4 shadow-md">
                            <i data-lucide="shopping-bag" class="w-5 h-5 md:w-6 md:h-6"></i>
                        </div>
                        <p class="text-xs md:text-sm text-gray-500 font-medium">Total<br>Peminjaman Saya</p>
                        <div class="mt-2 flex items-end justify-between">
                            <h3 class="text-2xl md:text-3xl font-bold text-gray-800" id="dash-total">0</h3>
                            <span class="text-[10px] md:text-xs text-gray-400 mb-1">Transaksi</span>
                        </div>
                    </div>
                    <div class="bg-white p-5 md:p-6 rounded-2xl card-shadow border border-gray-100 flex flex-col">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-maroon-800 text-white rounded-xl flex items-center justify-center mb-4 shadow-md">
                            <i data-lucide="check-circle" class="w-5 h-5 md:w-6 md:h-6"></i>
                        </div>
                        <p class="text-xs md:text-sm text-gray-500 font-medium">Peminjaman<br>Sudah Dikembalikan</p>
                        <div class="mt-2 flex items-end justify-between">
                            <h3 class="text-2xl md:text-3xl font-bold text-gray-800" id="dash-selesai">0</h3>
                            <span class="text-[10px] md:text-xs text-gray-400 mb-1">Transaksi</span>
                        </div>
                    </div>
                    <div class="bg-white p-5 md:p-6 rounded-2xl card-shadow border border-gray-100 flex flex-col">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-maroon-800 text-white rounded-xl flex items-center justify-center mb-4 shadow-md">
                            <i data-lucide="hourglass" class="w-5 h-5 md:w-6 md:h-6"></i>
                        </div>
                        <p class="text-xs md:text-sm text-gray-500 font-medium">Peminjaman<br>Belum Dikembalikan</p>
                        <div class="mt-2 flex items-end justify-between">
                            <h3 class="text-2xl md:text-3xl font-bold text-gray-800" id="dash-belum">0</h3>
                            <span class="text-[10px] md:text-xs text-gray-400 mb-1">Transaksi</span>
                        </div>
                    </div>
                    <div class="bg-white p-5 md:p-6 rounded-2xl card-shadow border border-gray-100 flex flex-col">
                        <div class="w-10 h-10 md:w-12 md:h-12 bg-maroon-800 text-white rounded-xl flex items-center justify-center mb-4 shadow-md">
                            <i data-lucide="calendar-clock" class="w-5 h-5 md:w-6 md:h-6"></i>
                        </div>
                        <p class="text-xs md:text-sm text-gray-500 font-medium">Peminjaman<br>Hari Ini</p>
                        <div class="mt-2 flex items-end justify-between">
                            <h3 class="text-2xl md:text-3xl font-bold text-gray-800" id="dash-hari-ini">0</h3>
                            <span class="text-[10px] md:text-xs text-gray-400 mb-1">Transaksi Hari Ini</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-5 md:p-8 card-shadow border border-gray-100">
                    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 md:mb-8 gap-4">
                        <h3 class="font-bold text-gray-800 flex items-center text-base md:text-lg">
                            <i data-lucide="bar-chart-2" class="w-5 h-5 md:w-6 md:h-6 mr-2 text-maroon-700"></i> 
                            Grafik Peminjaman
                        </h3>
                        <select id="beranda-chart-year" onchange="initBerandaChart()" class="border border-gray-200 text-gray-700 rounded-lg px-4 py-1.5 text-xs md:text-sm font-medium outline-none focus:ring-1 focus:ring-maroon-700 cursor-pointer w-full sm:w-auto">
                            <option value="2026">Tahun 2026</option>
                            <option value="2025">Tahun 2025</option>
                            <option value="2024">Tahun 2024</option>
                        </select>
                    </div>
                    <div class="h-[250px] md:h-[350px] w-full">
                        <canvas id="peminjamanChart"></canvas>
                    </div>
                </div>
            </div>

            <div id="page-hari-ini" class="page-content max-w-7xl mx-auto">
                <div class="bg-[#fdf3f4] border border-[#fbe5e7] text-maroon-800 p-4 md:p-5 rounded-xl mb-6 flex flex-col md:flex-row items-start text-sm shadow-sm gap-2">
                    <i data-lucide="info" class="w-5 h-5 flex-shrink-0 mt-0.5 text-maroon-700"></i>
                    <div>
                        <p class="mb-2 md:mb-3 font-medium text-[12px] md:text-[13px] leading-relaxed">! Data dibawah ini hanya akan tampil data peminjaman pada hari ini saja. Jika ingin melihat riwayat data peminjaman yang sudah anda pinjam bisa pergi ke menu riwayat peminjaman pada daftar menu.</p>
                        <p class="font-bold text-[12px] md:text-[13px] text-maroon-900">Diharapkan setiap peminjaman yang sudah selesai mohon lakukan pengubahan data pada tombol Pengembalian.</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 mb-6 sm:justify-end">
                    <button class="bg-maroon-800 hover:bg-maroon-900 text-white px-5 py-2.5 rounded-lg text-xs md:text-sm font-bold flex items-center justify-center transition shadow-sm w-full sm:w-auto" onclick="openModal('modal-komoditas'); initPagination('table-komoditas-data', 'komoditas');">
                        <i data-lucide="folder" class="w-4 h-4 mr-2"></i> Daftar Komoditas
                    </button>
                    <button class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-5 py-2.5 rounded-lg text-xs md:text-sm font-bold flex items-center justify-center transition shadow-sm w-full sm:w-auto" onclick="openModal('modal-tambah-peminjaman')">
                        <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Peminjaman
                    </button>
                </div>

                <div class="bg-white rounded-2xl p-4 md:p-6 card-shadow border border-gray-100">
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                        <div class="text-xs md:text-sm text-gray-500 w-full sm:w-auto text-center sm:text-left">
                            Show 
                            <select id="limit-hari-ini" onchange="changeLimit('hariIni', this.value)" class="border border-gray-200 rounded px-2 py-1 outline-none mx-1 bg-gray-50 cursor-pointer">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                            </select> 
                            entries
                        </div>
                        <div class="relative w-full sm:w-auto">
                            <span class="mr-2 text-xs md:text-sm text-gray-500 hidden sm:inline">Search:</span>
                            <input type="text" id="search-hari-ini" onkeyup="handleSearch('hariIni', this.value)" class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none focus:border-maroon-700 w-full sm:w-48 bg-white" placeholder="Ketik pencarian...">
                        </div>
                    </div>

                    <div class="overflow-x-auto custom-scrollbar">
                        <table class="w-full text-left border-collapse whitespace-nowrap" id="table-hari-ini">
                            <thead>
                                <tr class="bg-white text-gray-500 text-[12px] md:text-[13px] border-b border-gray-100">
                                    <th class="py-3 px-4 font-semibold">No</th>
                                    <th class="py-3 px-4 font-semibold">Nama Mahasiswa</th>
                                    <th class="py-3 px-4 font-semibold">Komoditas</th>
                                    <th class="py-3 px-4 font-semibold">Tanggal Pinjam</th>
                                    <th class="py-3 px-4 font-semibold">Jam Pinjam</th>
                                    <th class="py-3 px-4 font-semibold">Jam Kembali</th>
                                    <th class="py-3 px-4 font-semibold text-center">Status Validasi</th>
                                    <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-xs md:text-sm text-gray-600" id="tbody-hari-ini"></tbody>
                        </table>
                    </div>
                    
                    <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-xs md:text-sm text-gray-500">
                        <span id="info-hari-ini">Showing 0 entries</span>
                        <div class="flex space-x-1 mt-3 md:mt-0" id="pagination-hariIni"></div>
                    </div>
                </div>
            </div>

            <div id="page-riwayat" class="page-content max-w-7xl mx-auto">
                <div class="bg-maroon-700 text-white p-4 md:p-5 rounded-xl mb-4 text-xs md:text-sm font-medium shadow-sm leading-relaxed">
                    Tabel di bawah adalah daftar riwayat peminjaman yang sudah dilakukan oleh Anda.
                </div>

                <div class="bg-white rounded-xl card-shadow border border-gray-200 mb-6 overflow-hidden">
                    <div class="bg-gray-50 p-4 border-b border-gray-200 flex justify-between items-center cursor-pointer hover:bg-gray-100 transition" onclick="toggleFilterRiwayat()">
                        <div class="flex items-center text-xs md:text-sm font-medium text-gray-600">
                            <i data-lucide="filter" class="w-4 h-4 mr-2"></i> Filter Pencarian
                        </div>
                        <i data-lucide="chevron-up" id="icon-filter-riwayat" class="w-4 h-4 text-gray-500 transition-transform"></i>
                    </div>
                    <div id="body-filter-riwayat" class="p-4 md:p-6 block">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 md:gap-6 mb-5">
                            <div class="space-y-2">
                                <label class="text-xs md:text-sm text-gray-600 font-medium">Tanggal:</label>
                                <div class="relative">
                                    <i data-lucide="calendar" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                    <input type="date" id="filter-date-riwayat" class="w-full border border-gray-200 rounded-lg py-2.5 pl-10 pr-3 text-sm outline-none focus:border-maroon-700 bg-white">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs md:text-sm text-gray-600 font-medium">Status pengembalian:</label>
                                <div class="relative">
                                    <select id="filter-status-riwayat" class="w-full border border-gray-200 rounded-lg py-2.5 px-3 text-sm outline-none focus:border-maroon-700 bg-white appearance-none text-gray-700 cursor-pointer">
                                        <option value="">Semua status pengembalian..</option>
                                        <option value="Selesai">Sudah Dikembalikan (Selesai)</option>
                                        <option value="Belum dikembalikan">Belum Dikembalikan / Terlambat</option>
                                        <option value="Akan kembali">Sedang Diproses Pengembalian</option>
                                    </select>
                                    <i data-lucide="chevron-down" class="absolute right-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button onclick="applyFilterRiwayat()" class="bg-maroon-800 hover:bg-maroon-900 text-white py-2.5 px-4 rounded-lg text-sm font-bold transition shadow-sm flex-grow text-center justify-center">Cari Data</button>
                            <button onclick="resetFilterRiwayat()" class="bg-[#F0C94C] hover:bg-yellow-500 text-gray-800 py-2.5 px-6 rounded-lg text-sm font-bold transition shadow-sm whitespace-nowrap">Reset filter</button>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-4 md:p-6 rounded-2xl card-shadow border border-gray-100">
                    <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                        <div class="text-xs md:text-sm text-gray-500 w-full sm:w-auto text-center sm:text-left">
                            Show 
                            <select id="limit-riwayat" onchange="changeLimit('riwayat', this.value)" class="border border-gray-200 rounded px-2 py-1 outline-none mx-1 bg-gray-50 cursor-pointer">
                                <option value="5">5</option>
                                <option value="10">10</option>
                                <option value="25">25</option>
                            </select> 
                            entries
                        </div>
                        <div class="relative w-full sm:w-auto">
                            <input type="text" id="search-riwayat" onkeyup="handleSearch('riwayat', this.value)" placeholder="Ketik pencarian..." class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm outline-none focus:border-maroon-700 w-full sm:w-48 bg-white">
                        </div>
                    </div>

                    <div class="overflow-x-auto custom-scrollbar">
                        <table class="w-full text-left border-collapse whitespace-nowrap" id="table-riwayat">
                            <thead>
                                <tr class="bg-white text-gray-500 text-[12px] md:text-[13px] border-b border-gray-100">
                                    <th class="py-3 px-4 font-semibold">No</th>
                                    <th class="py-3 px-4 font-semibold">Komoditas</th>
                                    <th class="py-3 px-4 font-semibold">Tanggal Pinjam</th>
                                    <th class="py-3 px-4 font-semibold">Tanggal Kembali</th>
                                    <th class="py-3 px-4 font-semibold text-center">Status</th>
                                    <th class="py-3 px-4 font-semibold text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-xs md:text-sm text-gray-600" id="tbody-riwayat"></tbody>
                        </table>
                    </div>
                    
                    <div class="flex flex-col md:flex-row justify-between items-center mt-6 text-xs md:text-sm text-gray-500">
                        <span id="info-riwayat">Showing 0 entries</span>
                        <div class="flex space-x-1 mt-3 md:mt-0" id="pagination-riwayat"></div>
                    </div>
                </div>
            </div>

            <div id="page-profil" class="page-content max-w-7xl mx-auto">
                <div class="flex space-x-4 md:space-x-8 border-b border-gray-200 mb-6 overflow-x-auto">
                    <button class="tab-btn active pb-3 text-xs md:text-sm flex items-center transition whitespace-nowrap" onclick="switchProfileTab(this, 'form-profil-data')">
                        <i data-lucide="user" class="w-4 h-4 mr-2"></i> Informasi Profil
                    </button>
                    <button class="tab-btn pb-3 text-xs md:text-sm text-gray-500 hover:text-gray-800 flex items-center transition whitespace-nowrap" onclick="switchProfileTab(this, 'form-password-data')">
                        <i data-lucide="lock" class="w-4 h-4 mr-2"></i> Ubah Password
                    </button>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white rounded-2xl p-6 md:p-8 card-shadow border border-gray-100">
                        
                        <div id="form-profil-data" class="tab-content block">
                            <div class="flex items-center space-x-3 mb-6">
                                <i data-lucide="user" class="w-5 h-5 text-gray-500"></i>
                                <div>
                                    <h3 class="font-bold text-gray-800 text-sm md:text-base">Informasi Profil</h3>
                                    <p class="text-[11px] md:text-xs text-gray-500">Informasi profil yang terdaftar pada sistem.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6">
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Nama Lengkap</label>
                                    <input type="text" value="{{ auth()->user()?->name ?? 'User' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Username</label>
                                    <input type="text" value="{{ auth()->user()?->username ?? auth()->user()?->name ?? 'username' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Email</label>
                                    <input type="email" value="{{ auth()->user()?->email ?? 'user@example.com' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Nomor Telepon / WA</label>
                                    <input type="text" value="{{ auth()->user()?->phone ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">NIM / NIP</label>
                                    <input type="text" value="{{ auth()->user()?->nim ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Role</label>
                                    <input type="text" value="{{ auth()->user()?->role ?? 'Mahasiswa' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 uppercase outline-none cursor-not-allowed" readonly>
                                </div>
                                <!-- TAMBAHAN FIELD FAKULTAS, PRODI, SEMESTER -->
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Fakultas</label>
                                    <input type="text" value="{{ auth()->user()?->fakultas ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Program Studi</label>
                                    <input type="text" value="{{ auth()->user()?->program_studi ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Semester</label>
                                    <input type="text" value="{{ auth()->user()?->semester ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-600 outline-none cursor-not-allowed" readonly>
                                </div>
                            </div>
                        </div>

                        <form id="form-password-data" class="tab-content hidden" method="POST" action="/user/password/update">
                            @csrf
                            @method('PUT')
                            <div class="flex items-center space-x-3 mb-6">
                                <i data-lucide="lock" class="w-5 h-5 text-gray-500"></i>
                                <div>
                                    <h3 class="font-bold text-gray-800 text-sm md:text-base">Ubah Password</h3>
                                    <p class="text-[11px] md:text-xs text-gray-500">Pastikan akun Anda menggunakan password yang kuat.</p>
                                </div>
                            </div>

                            <div class="space-y-4 md:space-y-5 max-w-md">
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Password Lama</label>
                                    <input type="password" name="current_password" placeholder="Masukkan password lama..." class="w-full border border-gray-200 rounded-lg p-2.5 text-sm outline-none focus:border-maroon-700 bg-white" required>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Password Baru</label>
                                    <input type="password" name="password" placeholder="Minimal 6 karakter..." class="w-full border border-gray-200 rounded-lg p-2.5 text-sm outline-none focus:border-maroon-700 bg-white" required>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="text-[11px] md:text-xs font-semibold text-gray-700">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" placeholder="Ulangi password baru..." class="w-full border border-gray-200 rounded-lg p-2.5 text-sm outline-none focus:border-maroon-700 bg-white" required>
                                </div>
                                <div class="pt-4">
                                    <button type="submit" class="bg-maroon-800 hover:bg-maroon-900 text-white px-6 py-2.5 rounded-lg text-sm font-bold flex items-center justify-center transition shadow-sm w-full md:w-auto">
                                        <i data-lucide="save" class="w-4 h-4 mr-2"></i> Perbarui Password
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl p-6 md:p-8 card-shadow border border-gray-100 flex flex-col items-center text-center">
                            <div class="w-full flex items-center justify-center space-x-2 mb-6">
                                <i data-lucide="camera" class="w-5 h-5 text-gray-500"></i>
                                <div class="text-left">
                                    <h3 class="font-bold text-gray-800 text-sm">Foto Profil</h3>
                                    <p class="text-[11px] text-gray-500">Unggah foto profil Anda.</p>
                                </div>
                            </div>
                            <div id="preview-foto" class="w-24 h-24 md:w-28 md:h-28 bg-maroon-800 text-white rounded-full flex items-center justify-center text-3xl md:text-4xl font-bold shadow-lg mb-6 ring-4 ring-red-50 bg-cover bg-center">
                                <span>{{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}</span>
                            </div>
                            <input type="file" id="input-foto" class="hidden" accept="image/*" onchange="previewImage(event)">
                            <button onclick="document.getElementById('input-foto').click()" class="border border-maroon-800 text-maroon-800 hover:bg-maroon-50 px-5 py-2 rounded-lg text-xs font-bold flex items-center transition bg-white w-full justify-center mb-2">
                                <i data-lucide="upload" class="w-3 h-3 mr-2"></i> Ubah Foto
                            </button>
                            <p class="text-[10px] text-gray-400">PNG, JPG atau JPEG. Maks. 2MB</p>
                        </div>

                        <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-100">
                            <div class="flex items-center space-x-2 mb-6">
                                <i data-lucide="activity" class="w-5 h-5 text-gray-500"></i>
                                <div>
                                    <h3 class="font-bold text-gray-800 text-sm">Aktivitas Akun</h3>
                                    <p class="text-[11px] text-gray-500">Informasi ringkas akun Anda.</p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                                    <div class="flex items-center text-gray-500 text-xs"><i data-lucide="calendar" class="w-3.5 h-3.5 mr-2"></i> Akun dibuat</div>
                                    <span class="text-xs text-gray-800">{{ auth()->user()?->created_at?->format('d F Y') ?? 'N/A' }}</span>
                                </div>
                                <div class="flex justify-between items-center border-b border-gray-50 pb-2">
                                    <div class="flex items-center text-gray-500 text-xs"><i data-lucide="user" class="w-3.5 h-3.5 mr-2"></i> Status akun</div>
                                    <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded text-[10px] font-bold">Aktif</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- MODAL KOMODITAS -->
    <div id="modal-komoditas" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl overflow-hidden animate-in fade-in zoom-in duration-200 flex flex-col max-h-[90vh]">
            <div class="flex justify-between items-center p-4 md:p-5 border-b border-gray-100">
                <h3 class="text-base md:text-lg font-bold text-gray-800">Daftar Komoditas Yang Tersedia</h3>
                <button onclick="closeModal('modal-komoditas')" class="text-gray-400 hover:text-maroon-700 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-4 md:p-6 overflow-y-auto custom-scrollbar flex-grow">
                <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                    <div class="text-xs md:text-sm text-gray-500">
                        Show 
                        <select id="limit-komoditas" onchange="changeLimit('komoditas', this.value)" class="border border-gray-200 rounded px-2 py-1 outline-none mx-1 bg-gray-50 cursor-pointer">
                            <option value="5">5</option>
                            <option value="10">10</option>
                        </select> 
                        entries
                    </div>
                    <div class="relative w-full sm:w-auto">
                        <input type="text" id="search-komoditas" onkeyup="handleSearch('komoditas', this.value)" placeholder="Ketik pencarian..." class="border border-gray-200 rounded-lg pl-3 pr-8 py-1.5 text-sm outline-none focus:border-maroon-700 w-full sm:w-48 bg-white">
                        <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute right-3 top-2.5"></i>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse" id="table-komoditas-data">
                        <thead>
                            <tr class="bg-white text-gray-500 text-[12px] md:text-[13px] border-b border-gray-100">
                                <th class="py-3 px-4 font-semibold w-16 md:w-24">No</th>
                                <th class="py-3 px-4 font-semibold">Nama Komoditas</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs md:text-sm text-gray-600" id="tbody-komoditas"></tbody>
                    </table>
                </div>
                <div class="flex flex-col sm:flex-row justify-between items-center mt-6 text-xs md:text-sm text-gray-500">
                    <span id="info-komoditas">Showing 0 entries</span>
                    <div class="flex space-x-1 mt-3 sm:mt-0" id="pagination-komoditas"></div>
                </div>
            </div>
            <div class="p-4 md:p-5 border-t border-gray-100 flex justify-end">
                <button onclick="closeModal('modal-komoditas')" class="px-6 py-2.5 bg-gray-500 text-white hover:bg-gray-600 rounded-lg text-sm font-bold transition shadow-sm">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH PEMINJAMAN -->
    <div id="modal-tambah-peminjaman" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-xl overflow-hidden animate-in fade-in zoom-in duration-200 flex flex-col max-h-[90vh]">
            <div class="flex justify-between items-center p-4 md:p-5 border-b border-gray-100">
                <h3 class="text-base md:text-lg font-bold text-gray-800">Tambah Peminjaman</h3>
                <button onclick="closeModal('modal-tambah-peminjaman')" class="text-gray-400 hover:text-maroon-700 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            <div class="p-4 md:p-6 overflow-y-auto custom-scrollbar flex-grow">
                <form method="POST" action="/user/peminjaman/store" class="space-y-4 md:space-y-5">
                    @csrf
                    <div class="space-y-1.5">
                        <label class="text-xs md:text-sm font-bold text-gray-700">Komoditas</label>
                        <div class="relative">
                            <select name="komoditas_id" required class="w-full border border-gray-300 rounded-lg p-2.5 md:p-3 text-sm outline-none focus:border-maroon-700 bg-white appearance-none cursor-pointer">
                                <option value="">Pilih komoditas</option>
                                @foreach($komoditas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_komoditas }}</option>
                                @endforeach
                            </select>
                            <i data-lucide="chevron-down" class="absolute right-3 top-3 md:top-3.5 w-4 h-4 text-gray-400 pointer-events-none"></i>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs md:text-sm font-bold text-gray-700">Tanggal Pinjam</label>
                            <div class="relative">
                                <input type="date" name="tanggal_pinjam" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-maroon-700 bg-white text-gray-600">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs md:text-sm font-bold text-gray-700">Jam Pinjam</label>
                            <div class="relative">
                                <input type="time" name="jam_pinjam" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-maroon-700 bg-white text-gray-600">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs md:text-sm font-bold text-gray-700">Tanggal Kembali (Rencana)</label>
                            <div class="relative">
                                <input type="date" name="tanggal_kembali" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-maroon-700 bg-white text-gray-600">
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs md:text-sm font-bold text-gray-700">Jam Kembali (Rencana)</label>
                            <div class="relative">
                                <input type="time" name="jam_kembali" required class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none focus:border-maroon-700 bg-white text-gray-600">
                            </div>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-100 p-3 md:p-4 rounded-lg flex items-start">
                        <i data-lucide="info" class="w-4 h-4 md:w-5 md:h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0"></i>
                        <div>
                            <h4 class="font-bold text-blue-800 text-[13px] md:text-sm mb-1">Informasi</h4>
                            <p class="text-[11px] md:text-[13px] text-blue-700 leading-relaxed">Tanggal dan jam kembali adalah rencana pengembalian barang. Pastikan sesuai kesepakatan dengan peminjam.</p>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-xs md:text-sm font-bold text-gray-700">Catatan (Opsional)</label>
                        <textarea name="catatan" placeholder="Tulis catatan tambahan..." class="w-full border border-gray-300 rounded-lg p-2.5 md:p-3 text-sm outline-none focus:border-maroon-700 bg-white resize-none h-20 md:h-24"></textarea>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-end gap-3 pt-2">
                        <button type="button" onclick="closeModal('modal-tambah-peminjaman')" class="px-6 py-2.5 bg-gray-100 text-gray-600 hover:bg-gray-200 rounded-lg text-sm font-bold transition order-2 sm:order-1">Batal</button>
                        <button type="submit" class="px-6 py-2.5 bg-maroon-800 text-white hover:bg-maroon-900 rounded-lg text-sm font-bold transition shadow-sm flex items-center justify-center order-1 sm:order-2">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL UBAH PEMINJAMAN -->
    <div id="modal-ubah-peminjaman" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden animate-in fade-in zoom-in duration-200 flex flex-col max-h-[95vh]">
            <div class="flex justify-between items-center p-4 md:p-5 border-b border-gray-100">
                <h3 class="text-base md:text-lg font-bold text-gray-800">Ubah Peminjaman</h3>
                <button onclick="closeModal('modal-ubah-peminjaman')" class="text-gray-400 hover:text-maroon-700 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            
            <form method="POST" action="/user/peminjaman/update" class="flex flex-col flex-grow overflow-hidden">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit-id" name="id">
                
                <div class="p-4 md:p-6 overflow-y-auto custom-scrollbar flex-grow grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                    <div class="space-y-4 md:space-y-5">
                        <div class="bg-maroon-800 text-white p-3 rounded flex items-center text-xs md:text-sm font-medium shadow-sm">
                            <i data-lucide="info" class="w-4 h-4 mr-2 hidden sm:block"></i> Data di bawah adalah detail data mahasiswa.
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Nomor Identitas Mahasiswa</label>
                                <input type="text" value="{{ auth()->user()?->nim ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-700" readonly>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Nama Mahasiswa</label>
                                <input type="text" value="{{ auth()->user()?->name ?? 'User' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-700" readonly>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Fakultas</label>
                                <input type="text" value="{{ auth()->user()?->fakultas ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-700" readonly>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Program Studi</label>
                                <input type="text" value="{{ auth()->user()?->program_studi ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-700" readonly>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Semester</label>
                                <input type="text" value="{{ auth()->user()?->semester ?? '-' }}" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-700" readonly>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Nomor Handphone / WA</label>
                                <div class="relative">
                                    <i data-lucide="phone" class="absolute left-3 top-2.5 w-4 h-4 text-red-500"></i>
                                    <input type="text" value="{{ auth()->user()?->phone ?? '-' }}" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700" readonly>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4 md:space-y-5">
                        <div class="bg-maroon-800 text-white p-3 rounded flex items-center text-xs md:text-sm font-medium shadow-sm">
                            <i data-lucide="info" class="w-4 h-4 mr-2 hidden sm:block"></i> Data di bawah adalah detail data peminjaman.
                        </div>
                        
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Nama Komoditas</label>
                            <div class="relative">
                                <select id="edit-komoditas" name="komoditas_id" class="w-full border border-gray-300 rounded-lg p-2.5 text-sm outline-none appearance-none bg-white">
                                    <option value="">Pilih komoditas</option>
                                    @foreach($komoditas as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_komoditas }}</option>
                                    @endforeach
                                </select>
                                <i data-lucide="chevron-down" class="absolute right-3 top-3 w-4 h-4 text-gray-400 pointer-events-none"></i>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Jam Pinjam</label>
                                <div class="relative">
                                    <i data-lucide="clock" class="absolute left-3 top-2.5 w-4 h-4 text-red-500"></i>
                                    <input type="time" id="edit-jampinjam" name="jam_pinjam" class="w-full border border-gray-300 rounded-lg py-2.5 pl-9 pr-3 text-sm outline-none bg-white">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-semibold text-gray-600">Jam Kembali</label>
                                <div class="relative">
                                    <i data-lucide="clock" class="absolute left-3 top-2.5 w-4 h-4 text-red-500"></i>
                                    <input type="time" id="edit-jamkembali" name="jam_kembali" class="w-full border border-gray-300 rounded-lg py-2.5 pl-9 pr-3 text-sm outline-none bg-white text-gray-600">
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Status</label>
                            <input type="text" id="edit-status" value="Belum dikembalikan!" class="w-full border border-gray-200 rounded-lg p-2.5 text-sm bg-gray-50 text-gray-500" readonly>
                        </div>
                    </div>
                </div>
                
                <div class="p-4 md:p-5 border-t border-gray-100 flex flex-col sm:flex-row justify-end gap-3">
                    <button type="button" onclick="closeModal('modal-ubah-peminjaman')" class="px-8 py-2.5 bg-gray-500 text-white hover:bg-gray-600 rounded-lg text-sm font-bold transition shadow-sm order-2 sm:order-1">Tutup</button>
                    <button type="submit" class="px-8 py-2.5 bg-green-700 text-white hover:bg-green-800 rounded-lg text-sm font-bold transition shadow-sm order-1 sm:order-2">Ubah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DETAIL PEMINJAMAN -->
    <div id="modal-detail-peminjaman" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl overflow-hidden animate-in fade-in zoom-in duration-200 flex flex-col max-h-[95vh]">
            <div class="flex justify-between items-center p-4 md:p-5 border-b border-gray-100">
                <h3 class="text-base md:text-lg font-bold text-gray-800">Detail Peminjaman</h3>
                <button onclick="closeModal('modal-detail-peminjaman')" class="text-gray-400 hover:text-maroon-700 transition"><i data-lucide="x" class="w-5 h-5"></i></button>
            </div>
            
            <div class="p-4 md:p-6 overflow-y-auto custom-scrollbar flex-grow grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                
                <div class="space-y-4 md:space-y-5">
                    <div class="bg-maroon-800 text-white p-3 rounded flex items-center text-xs md:text-sm font-medium shadow-sm">
                        <i data-lucide="info" class="w-4 h-4 mr-2 hidden sm:block"></i> Data di bawah adalah detail data mahasiswa.
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Nomor Identitas Mahasiswa</label>
                            <div class="relative">
                                <i data-lucide="user" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-nim" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Nama Mahasiswa</label>
                            <div class="relative">
                                <i data-lucide="user" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-nama" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Fakultas</label>
                            <div class="relative">
                                <i data-lucide="building" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-fakultas" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Program Studi</label>
                            <div class="relative">
                                <i data-lucide="layout" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-prodi" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Semester</label>
                            <div class="relative">
                                <i data-lucide="layers" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-semester" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Nomor Handphone / WA</label>
                            <div class="relative">
                                <i data-lucide="phone" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-phone" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 md:space-y-5">
                    <div class="bg-maroon-800 text-white p-3 rounded flex items-center text-xs md:text-sm font-medium shadow-sm">
                        <i data-lucide="info" class="w-4 h-4 mr-2 hidden sm:block"></i> Data di bawah adalah detail data peminjaman.
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-600">Nama Komoditas</label>
                        <div class="relative">
                            <i data-lucide="package" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                            <input type="text" id="det-komoditas" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Tanggal Pinjam</label>
                            <div class="relative">
                                <i data-lucide="calendar" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-tglpinjam" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Jam Pinjam</label>
                            <div class="relative">
                                <i data-lucide="clock" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-jampinjam" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Tanggal Pengembalian</label>
                            <div class="relative">
                                <i data-lucide="calendar-check" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-tglkembali" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-xs font-semibold text-gray-600">Jam Pengembalian</label>
                            <div class="relative">
                                <i data-lucide="history" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                                <input type="text" id="det-jamkembali" class="w-full border border-gray-200 rounded-lg py-2.5 pl-9 pr-3 text-sm bg-gray-50 text-gray-700 outline-none" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-gray-600">Status</label>
                        <div id="det-status-container" class="w-full rounded-lg p-2.5 text-sm flex items-center font-medium">
                            <i id="det-status-icon" data-lucide="info" class="w-4 h-4 mr-2"></i>
                            <span id="det-status-text">Belum dikembalikan!</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-4 md:p-5 border-t border-gray-100 flex justify-end">
                <button onclick="closeModal('modal-detail-peminjaman')" class="w-full sm:w-auto px-8 py-2.5 bg-maroon-800 text-white hover:bg-maroon-900 rounded-lg text-sm font-bold transition shadow-sm">Tutup</button>
            </div>
        </div>
    </div>

    <!-- MODAL KEMBALIKAN -->
    <div id="modal-kembalikan" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm overflow-hidden animate-in fade-in zoom-in duration-200 relative text-center p-8">
            <div class="w-20 h-20 border-4 border-orange-400 text-orange-400 rounded-full flex items-center justify-center mx-auto mb-5">
                <i data-lucide="alert-circle" class="w-10 h-10"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Kembalikan?</h3>
            <p class="text-sm text-gray-500 mb-8 px-4 leading-relaxed">Peminjaman ini akan ditandai untuk dikembalikan dan sedang menunggu validasi Admin.</p>
            
            <form id="form-kembalikan" method="POST" action="">
                @csrf
                <div class="flex flex-col sm:flex-row justify-center gap-3">
                    <button type="button" onclick="closeModal('modal-kembalikan')" class="px-8 py-2.5 border border-maroon-800 text-maroon-800 hover:bg-maroon-50 rounded-lg text-sm font-bold transition w-full">Tidak</button>
                    <button type="submit" class="px-8 py-2.5 bg-maroon-800 hover:bg-maroon-900 text-white rounded-lg text-sm font-bold transition flex items-center justify-center w-full shadow-sm">
                        Ya, Kembalikan!
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL LOGOUT -->
    <div id="modal-logout" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm animate-in fade-in zoom-in duration-200 text-center p-8">
            <div class="w-16 h-16 bg-red-50 text-maroon-700 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="log-out" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Konfirmasi Keluar</h3>
            <p class="text-sm text-gray-500 mb-8">Apakah Anda yakin ingin keluar dari sesi Dashboard SmartInventory ini?</p>
            <div class="flex flex-col sm:flex-row justify-center gap-3">
                <button onclick="closeModal('modal-logout')" class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-lg text-sm font-bold transition hover:bg-gray-200 w-full order-2 sm:order-1">Batal</button>
                <form action="{{ route('logout') }}" method="POST" class="w-full order-1 sm:order-2">
                    @csrf
                    <button type="submit" class="w-full px-6 py-2.5 bg-maroon-800 text-white rounded-lg text-sm font-bold transition hover:bg-maroon-900">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>

    <script type="application/json" id="data-komoditas">
        {!! json_encode($komoditas ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}
    </script>
    <script type="application/json" id="data-peminjaman">
        {!! json_encode($peminjaman ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) !!}
    </script>

    <script>
        const userName = "{{ auth()->user()?->name ?? 'User' }}";
        const userNim = "{{ auth()->user()?->nim ?? '-' }}";
        const userFakultas = "{{ auth()->user()?->fakultas ?? '-' }}";
        const userProdi = "{{ auth()->user()?->program_studi ?? '-' }}";
        const userSemester = "{{ auth()->user()?->semester ?? '-' }}";
        const userPhone = "{{ auth()->user()?->phone ?? '-' }}";
        const SERVER_TODAY = "{{ $serverToday }}";
        
        lucide.createIcons();

        function getSafeData(id) {
            try {
                let el = document.getElementById(id);
                if (!el) return [];
                let content = el.textContent.trim();
                if (content === '' || content.includes('{!!')) return [];
                
                let parsed = JSON.parse(content);
                if (parsed !== null && typeof parsed === 'object' && !Array.isArray(parsed)) {
                    return Object.values(parsed);
                }
                return Array.isArray(parsed) ? parsed : [];
            } catch (e) {
                console.error("Error parsing JSON dari id:", id, e);
                return [];
            }
        }
        
        let serverKomoditas = getSafeData('data-komoditas');
        let dbData = getSafeData('data-peminjaman');

        function normalizeDate(dateStr) {
            if (!dateStr) return '';
            let str = String(dateStr).trim();
            // Cek manual jika sudah format awalan tahun YYYY-MM-DD
            if (str.length >= 10) {
                let sub = str.substring(0, 10);
                if (sub.match(/^\d{4}-\d{2}-\d{2}$/)) return sub;
            }
            
            let matchYMD = str.match(/^(\d{4})[\/\-](\d{1,2})[\/\-](\d{1,2})/);
            if (matchYMD) return `${matchYMD[1]}-${matchYMD[2].padStart(2, '0')}-${matchYMD[3].padStart(2, '0')}`;
            let matchDMY = str.match(/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})/);
            if (matchDMY) return `${matchDMY[3]}-${matchDMY[2].padStart(2, '0')}-${matchDMY[1].padStart(2, '0')}`;
            if (str.includes('T')) {
                let parts = str.split('T')[0].split('-');
                if(parts.length === 3) return `${parts[0]}-${parts[1].padStart(2, '0')}-${parts[2].padStart(2, '0')}`;
            }
            
            return str;
        }

        let appData = {
            komoditas: serverKomoditas,
            peminjaman: dbData.map(p => {
                let komInfo = serverKomoditas.find(k => k.id == p.komoditas_id);
                let pKom = p.komoditas ? (typeof p.komoditas === 'object' ? p.komoditas.nama_komoditas : p.komoditas) : null;
                let namaKom = komInfo ? komInfo.nama_komoditas : (pKom || p.nama_komoditas || p.barang || 'Barang Dihapus');
                
                // Pengecekan property tanggal yang diperluas
                let tglVal = p.tanggal_pinjam || p.tanggalPinjam || p.tgl_pinjam || p.tglPinjam || p.tgl_peminjaman || p.tanggal || p.tgl || p.created_at || p.createdAt || '';
                let tglF = normalizeDate(tglVal); 
                
                let tglK = p.tanggal_kembali || p.tanggalKembali || p.tgl_kembali || p.tglKembali || p.tgl_pengembalian || p.tanggal_pengembalian || '';
                let tglKembaliF = normalizeDate(tglK);
                
                let createdVal = p.created_at || p.createdAt || tglVal;
                let createdF = normalizeDate(createdVal);
                
                let jamP = p.jam_pinjam || p.jamPinjam || p.waktu_pinjam || p.waktuPinjam || '-';
                let jamK = p.jam_kembali || p.jamKembali || p.waktu_kembali || p.waktuKembali || '-';
                
                return {
                    id: p.id,
                    komoditas: namaKom,
                    komoditas_id: p.komoditas_id,
                    tgl: tglF, 
                    tglKembali: tglKembaliF,
                    createdF: createdF,
                    jamPinjam: String(jamP).substring(0, 5),
                    jamKembali: String(jamK).substring(0, 5),
                    statusPengembalian: p.status || p.status_pengembalian || p.statusPengembalian || p.status_peminjaman || 'Belum dikembalikan',
                    statusValidasi: p.status_validasi || p.statusValidasi || p.status_persetujuan || p.validasi || 'Menunggu',
                    catatan: p.catatan || '-',
                    _raw: JSON.stringify(p) // Menyimpan raw object string untuk pencarian brutal
                };
            })
        };

        const pages = {
            'beranda': { title: 'Beranda.', subtitle: 'Halaman Beranda.' },
            'hari-ini': { title: 'Peminjaman Hari Ini', subtitle: 'Daftar pengajuan peminjaman sarana untuk hari ini' },
            'riwayat': { title: 'Riwayat Peminjaman', subtitle: 'Lihat riwayat semua peminjaman yang pernah Anda lakukan.' },
            'profil': { title: 'Pengaturan Profil', subtitle: 'Informasi dan pengaturan keamanan akun Anda.' }
        };

        const tableStates = {
            'hariIni': { tbodyId: 'tbody-hari-ini', limit: 5, currentPage: 1, searchQuery: '' },
            'riwayat': { tbodyId: 'tbody-riwayat', limit: 5, currentPage: 1, searchQuery: '', filterDate: '', filterStatus: '' },
            'komoditas': { tbodyId: 'tbody-komoditas', limit: 5, currentPage: 1, searchQuery: '' }
        };

        function getTodayDate() {
            if (typeof SERVER_TODAY !== 'undefined' && SERVER_TODAY) return SERVER_TODAY.trim();
            const date = new Date();
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`; 
        }

        function formatBulanIndo(dateStr) {
            if(!dateStr || dateStr === '-') return '-';
            const parts = dateStr.split('-');
            if(parts.length < 3) return dateStr;
            const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            const year = parts[0];
            const month = months[parseInt(parts[1], 10) - 1];
            const day = parts[2].substring(0, 2); 
            return `${day} ${month} ${year}`;
        }

        function formatStatusBadge(statusVal, validasiVal) {
            let s = String(statusVal || '').toLowerCase();
            let v = String(validasiVal || '').toLowerCase();
            
            if (s.includes('selesai') || s.includes('sudah kembali')) {
                return `<div class="inline-flex items-center justify-center px-3 py-1 rounded-full border border-green-200 bg-green-50 text-green-700 text-[11px] font-bold min-w-[130px]"><i data-lucide="check-circle-2" class="w-3.5 h-3.5 mr-1.5"></i> Sudah Dikembalikan</div>`;
            } else if (s.includes('akan kembali') || s.includes('tunggu validasi') || s.includes('proses')) {
                return `<div class="inline-flex items-center justify-center px-3 py-1 rounded-full border border-blue-200 bg-blue-50 text-blue-700 text-[11px] font-bold min-w-[130px]"><i data-lucide="refresh-cw" class="w-3.5 h-3.5 mr-1.5"></i> Menunggu Validasi Admin</div>`;
            } else if (s.includes('belum') && (v.includes('sudah divalidasi') || v.includes('disetujui') || v.includes('setuju'))) {
                return `<div class="inline-flex items-center justify-center px-3 py-1 rounded-full border border-yellow-200 bg-yellow-50 text-yellow-700 text-[11px] font-bold min-w-[130px]"><i data-lucide="clock" class="w-3.5 h-3.5 mr-1.5"></i> Disetujui (Sedang Dipinjam)</div>`;
            } else if (v.includes('belum') || v.includes('menunggu')) {
                return `<div class="inline-flex items-center justify-center px-3 py-1 rounded-full border border-orange-200 bg-orange-50 text-orange-600 text-[11px] font-bold min-w-[130px]"><i data-lucide="clock" class="w-3.5 h-3.5 mr-1.5"></i> Menunggu Persetujuan</div>`;
            } else if (s.includes('tolak') || v.includes('tolak')) {
                return `<div class="inline-flex items-center justify-center px-3 py-1 rounded-full border border-red-200 bg-red-50 text-red-600 text-[11px] font-bold min-w-[130px]"><i data-lucide="x-circle" class="w-3.5 h-3.5 mr-1.5"></i> Ditolak</div>`;
            } else {
                return `<div class="inline-flex items-center justify-center px-3 py-1 rounded-full border border-gray-200 bg-gray-50 text-gray-600 text-[11px] font-bold min-w-[130px]"><i data-lucide="help-circle" class="w-3.5 h-3.5 mr-1.5"></i> ${statusVal || 'Status Unknown'}</div>`;
            }
        }

        function bukaModalKembalikan(id) {
            const form = document.getElementById('form-kembalikan');
            form.action = `/user/peminjaman/kembali/${id}`;
            openModal('modal-kembalikan');
        }

        function bukaUbah(pinjamStr) {
            const p = JSON.parse(decodeURIComponent(pinjamStr));
            document.getElementById('edit-id').value = p.id;
            
            let selectKom = document.getElementById('edit-komoditas');
            if(p.komoditas_id) selectKom.value = p.komoditas_id;
            
            document.getElementById('edit-jampinjam').value = p.jamPinjam;
            document.getElementById('edit-jamkembali').value = p.jamKembali;
            document.getElementById('edit-status').value = p.statusPengembalian || '';
            openModal('modal-ubah-peminjaman');
        }

        function bukaDetail(pinjamStr) {
            const p = JSON.parse(decodeURIComponent(pinjamStr));
            
            document.getElementById('det-nim').value = userNim;
            document.getElementById('det-nama').value = userName;
            document.getElementById('det-fakultas').value = userFakultas;
            document.getElementById('det-prodi').value = userProdi;
            document.getElementById('det-semester').value = userSemester;
            document.getElementById('det-phone').value = userPhone;

            document.getElementById('det-komoditas').value = p.komoditas;
            document.getElementById('det-tglpinjam').value = formatBulanIndo(p.tgl);
            document.getElementById('det-jampinjam').value = p.jamPinjam;
            
            document.getElementById('det-tglkembali').value = formatBulanIndo(p.tglKembali || p.tgl); 
            document.getElementById('det-jamkembali').value = p.jamKembali;

            let statusContainer = document.getElementById('det-status-container');
            let statusText = document.getElementById('det-status-text');
            let statusIcon = document.getElementById('det-status-icon');
            
            let s = String(p.statusPengembalian || '').toLowerCase();
            let v = String(p.statusValidasi || '').toLowerCase();

            if (s.includes('selesai') || s.includes('sudah kembali')) {
                statusContainer.className = "w-full rounded-lg p-2.5 text-sm flex items-center font-medium bg-green-50 text-green-700 border border-green-200";
                statusIcon.setAttribute('data-lucide', 'check-circle-2');
                statusText.innerText = 'Sudah Dikembalikan';
            } else if (s.includes('akan kembali') || s.includes('tunggu validasi') || s.includes('proses')) {
                statusContainer.className = "w-full rounded-lg p-2.5 text-sm flex items-center font-medium bg-blue-50 text-blue-700 border border-blue-200";
                statusIcon.setAttribute('data-lucide', 'refresh-cw');
                statusText.innerText = 'Menunggu Validasi Admin';
            } else if (s.includes('belum') && (v.includes('sudah divalidasi') || v.includes('disetujui') || v.includes('setuju'))) {
                statusContainer.className = "w-full rounded-lg p-2.5 text-sm flex items-center font-medium bg-yellow-50 text-yellow-700 border border-yellow-200";
                statusIcon.setAttribute('data-lucide', 'clock');
                statusText.innerText = 'Disetujui (Sedang Dipinjam)';
            } else if (v.includes('belum') || v.includes('menunggu')) {
                statusContainer.className = "w-full rounded-lg p-2.5 text-sm flex items-center font-medium bg-orange-50 text-orange-600 border border-orange-200";
                statusIcon.setAttribute('data-lucide', 'clock');
                statusText.innerText = 'Menunggu Persetujuan';
            } else if (s.includes('tolak') || v.includes('tolak')) {
                statusContainer.className = "w-full rounded-lg p-2.5 text-sm flex items-center font-medium bg-red-50 text-red-600 border border-red-200";
                statusIcon.setAttribute('data-lucide', 'x-circle');
                statusText.innerText = 'Ditolak';
            } else {
                statusContainer.className = "w-full rounded-lg p-2.5 text-sm flex items-center font-medium bg-gray-50 text-gray-600 border border-gray-200";
                statusIcon.setAttribute('data-lucide', 'help-circle');
                statusText.innerText = p.statusPengembalian || 'Status Tidak Diketahui';
            }

            openModal('modal-detail-peminjaman');
            lucide.createIcons();
        }

        function renderKomoditas() {
            let state = tableStates['komoditas'];
            let tbody = document.getElementById(state.tbodyId);
            
            let search = String(document.getElementById('search-komoditas').value).toLowerCase().trim();
            
            let filtered = appData.komoditas.filter(k => String(k.nama_komoditas || '').toLowerCase().includes(search));
            let start = (state.currentPage - 1) * state.limit;
            let paginated = filtered.slice(start, start + state.limit);

            tbody.innerHTML = paginated.map((k, i) => `
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition data-row">
                    <td class="py-3 px-4 text-xs md:text-sm text-gray-700">${start + i + 1}</td>
                    <td class="py-3 px-4 text-xs md:text-sm font-semibold text-gray-800">${k.nama_komoditas}</td>
                </tr>
            `).join('');

            if(paginated.length === 0) tbody.innerHTML = `<tr><td colspan="2" class="text-center py-6 text-gray-400 text-sm">Tidak ada komoditas.</td></tr>`;
            
            document.getElementById('info-komoditas').innerText = filtered.length > 0 ? `Showing ${start + 1} to ${start + paginated.length} of ${filtered.length} entries` : 'Showing 0 entries';
            renderPaginationUI('komoditas', filtered.length);
        }

        function renderPeminjaman(type) {
            let stateKey = type;
            let state = tableStates[stateKey];
            let tbody = document.getElementById(state.tbodyId);
            if (!tbody) return;

            let searchInput = document.getElementById(stateKey === 'riwayat' ? 'search-riwayat' : 'search-hari-ini');
            state.searchQuery = searchInput ? String(searchInput.value).toLowerCase().trim() : '';

            let filtered = appData.peminjaman;

            // ========================================================
            // PERBAIKAN UTAMA: Filter Tanggal "BRUTE-FORCE"
            // ========================================================
            if(stateKey === 'hariIni') {
                let sTgl = typeof SERVER_TODAY !== 'undefined' ? SERVER_TODAY.trim() : '';
                
                let dateObj = new Date();
                let y = dateObj.getFullYear();
                let m = String(dateObj.getMonth() + 1).padStart(2, '0');
                let d = String(dateObj.getDate()).padStart(2, '0');
                
                let localTgl = `${y}-${m}-${d}`;
                let localTgl2 = `${d}/${m}/${y}`; // variasi DD/MM/YYYY
                
                filtered = filtered.filter(p => {
                    // Cek jika tgl atau createdF cocok
                    if (p.tgl === sTgl || p.tgl === localTgl || p.createdF === sTgl || p.createdF === localTgl) {
                        return true;
                    }
                    
                    // Pengecekan brutal: apakah di *seluruh isi* data mentah dari database
                    // terdapat tanggal server / lokal hari ini?
                    let hasServerDate = sTgl !== '' && p._raw.includes(sTgl);
                    let hasLocalDate = localTgl !== '' && p._raw.includes(localTgl);
                    let hasLocalDate2 = localTgl2 !== '' && p._raw.includes(localTgl2);
                    
                    return hasServerDate || hasLocalDate || hasLocalDate2;
                }); 
            }

            if(stateKey === 'riwayat') {
                let dFilter = document.getElementById('filter-date-riwayat')?.value;
                let sFilter = document.getElementById('filter-status-riwayat')?.value;
                if(dFilter) filtered = filtered.filter(p => p.tgl && p.tgl.includes(dFilter));
                
                if(sFilter) filtered = filtered.filter(p => String(p.statusPengembalian || '').toLowerCase().includes(String(sFilter).toLowerCase()));
            }

            if(state.searchQuery) {
                filtered = filtered.filter(p => String(p.komoditas || '').toLowerCase().includes(state.searchQuery));
            }

            let start = (state.currentPage - 1) * state.limit;
            let paginated = filtered.slice(start, start + state.limit);

            tbody.innerHTML = paginated.map((p, i) => {
                let pStr = encodeURIComponent(JSON.stringify(p));
                
                let textTglKembali = String(p.statusPengembalian || '').toLowerCase().includes('terlambat') 
                    ? `<span class="text-red-500 font-bold">${formatBulanIndo(p.tglKembali || p.tgl)}</span>` 
                    : formatBulanIndo(p.tglKembali || p.tgl);

                let aksiButtonsHariIni = `<div class="flex justify-center space-x-1.5">
                        <button class="bg-maroon-800 text-white p-1.5 rounded-md shadow-sm hover:bg-maroon-900 transition" onclick="bukaDetail('${pStr}')" title="Detail"><i data-lucide="eye" class="w-4 h-4"></i></button>`;

                let s = String(p.statusPengembalian || '').toLowerCase();
                let v = String(p.statusValidasi || '').toLowerCase();

                if (s.includes('belum') && (v.includes('sudah divalidasi') || v.includes('disetujui') || v.includes('setuju'))) {
                    aksiButtonsHariIni += `<button class="bg-yellow-500 text-white p-1.5 rounded-md shadow-sm hover:bg-yellow-600 transition" onclick="bukaModalKembalikan('${p.id}')" title="Kembalikan"><i data-lucide="corner-up-left" class="w-4 h-4"></i></button>`;
                }
                
                if (v.includes('belum') || v.includes('menunggu')) {
                    aksiButtonsHariIni += `<button class="bg-green-700 text-white p-1.5 rounded-md shadow-sm hover:bg-green-800 transition" onclick="bukaUbah('${pStr}')" title="Ubah Peminjaman"><i data-lucide="edit-2" class="w-4 h-4"></i></button>`;
                }
                
                aksiButtonsHariIni += `</div>`;

                let aksiButtonsRiwayat = `
                    <div class="flex justify-center">
                        <button class="inline-flex items-center justify-center px-3 py-1.5 bg-maroon-800 text-white rounded-md text-[11px] font-bold hover:bg-maroon-900 transition shadow-sm" onclick="bukaDetail('${pStr}')">
                            <i data-lucide="eye" class="w-3.5 h-3.5 mr-1.5"></i> Detail
                        </button>
                    </div>
                `;

                if(stateKey === 'hariIni') {
                    return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition data-row">
                        <td class="py-3 px-4 text-xs md:text-sm text-gray-700">${start + i + 1}</td>
                        <td class="py-3 px-4 text-xs md:text-sm font-semibold text-gray-800">${userName}</td>
                        <td class="py-3 px-4 text-xs md:text-sm font-medium text-gray-800">${p.komoditas}</td>
                        <td class="py-3 px-4 text-xs md:text-sm text-gray-600">${formatBulanIndo(p.tgl)}</td>
                        <td class="py-3 px-4 text-xs md:text-sm text-gray-600">${p.jamPinjam}</td>
                        <td class="py-3 px-4 text-xs md:text-sm text-gray-600">${p.jamKembali}</td>
                        <td class="py-3 px-4 text-center">${formatStatusBadge(p.statusPengembalian, p.statusValidasi)}</td>
                        <td class="py-3 px-4 text-center">${aksiButtonsHariIni}</td>
                    </tr>
                    `;
                } else {
                    return `
                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition data-row">
                        <td class="py-3 px-4 text-xs md:text-sm text-gray-700">${start + i + 1}</td>
                        <td class="py-3 px-4 text-xs md:text-sm font-medium text-gray-800">${p.komoditas}</td>
                        <td class="py-3 px-4 text-xs md:text-sm text-gray-600">${formatBulanIndo(p.tgl)}</td>
                        <td class="py-3 px-4 text-xs md:text-sm text-gray-600">${textTglKembali}</td>
                        <td class="py-3 px-4 w-48">${formatStatusBadge(p.statusPengembalian, p.statusValidasi)}</td>
                        <td class="py-3 px-4 text-center">${aksiButtonsRiwayat}</td>
                    </tr>
                    `;
                }
            }).join('');

            if(paginated.length === 0) {
                let colSpan = stateKey === 'riwayat' ? 6 : 8;
                tbody.innerHTML = `<tr><td colspan="${colSpan}" class="text-center py-8 md:py-10 text-gray-400 text-xs md:text-sm italic">Belum ada data peminjaman yang masuk atau cocok.</td></tr>`;
            }

            let end = start + paginated.length;
            let infoEl = document.getElementById(`info-${stateKey === 'riwayat' ? 'riwayat' : 'hari-ini'}`);
            if(infoEl) infoEl.innerText = filtered.length > 0 ? `Showing ${start + 1} to ${end} of ${filtered.length} entries` : 'Showing 0 entries';
            
            renderPaginationUI(stateKey, filtered.length);
            lucide.createIcons();
        }

        function renderPaginationUI(stateKey, totalItems) {
            let state = tableStates[stateKey];
            let totalPages = Math.ceil(totalItems / state.limit) || 1;
            let pageEl = document.getElementById(`pagination-${stateKey === 'riwayat' ? 'riwayat' : (stateKey === 'komoditas' ? 'komoditas' : 'hariIni')}`);
            
            let prevD = state.currentPage === 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-50';
            let nextD = state.currentPage === totalPages ? 'opacity-50 cursor-not-allowed' : 'hover:bg-gray-50';
            
            if(pageEl) {
                pageEl.innerHTML = `
                    <button onclick="changePage('${stateKey}', ${state.currentPage > 1 ? state.currentPage - 1 : 1})" class="px-2.5 py-1 md:py-1.5 border border-gray-200 rounded text-gray-600 font-medium transition shadow-sm text-xs md:text-sm ${prevD}">Prev</button>
                    <button class="px-2.5 md:px-3.5 py-1 md:py-1.5 bg-maroon-800 text-white rounded font-medium shadow-sm text-xs md:text-sm">${state.currentPage}</button>
                    <button onclick="changePage('${stateKey}', ${state.currentPage < totalPages ? state.currentPage + 1 : totalPages})" class="px-2.5 py-1 md:py-1.5 border border-gray-200 rounded text-gray-600 font-medium transition shadow-sm text-xs md:text-sm ${nextD}">Next</button>
                `;
            }
        }

        function changeLimit(stateKey, limit) { tableStates[stateKey].limit = parseInt(limit); tableStates[stateKey].currentPage = 1; renderPeminjaman(stateKey); }
        function handleSearch(stateKey, query) { tableStates[stateKey].currentPage = 1; renderPeminjaman(stateKey); }
        function changePage(stateKey, page) { tableStates[stateKey].currentPage = page; renderPeminjaman(stateKey); }
        function initPagination(tableId, stateKey) { if(stateKey === 'komoditas') renderKomoditas(); else renderPeminjaman(stateKey); }

        function navigate(pageId) {
            document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active'));
            document.getElementById('page-' + pageId).classList.add('active');
            
            document.getElementById('topbar-title').innerText = pages[pageId].title;
            document.getElementById('topbar-subtitle').innerText = pages[pageId].subtitle;

            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            document.querySelectorAll('.submenu-item').forEach(item => item.classList.remove('active', 'text-white'));

            if(pageId === 'beranda') {
                document.getElementById('top-profile-section').style.display = 'flex';
                document.getElementById('nav-' + pageId).classList.add('active');
            } else {
                document.getElementById('top-profile-section').style.display = 'none';
                
                if(pageId === 'profil') {
                    document.getElementById('nav-' + pageId).classList.add('active');
                } else if (pageId === 'hari-ini' || pageId === 'riwayat') {
                    document.getElementById('nav-peminjaman-parent').classList.add('text-white');
                    document.getElementById('nav-' + pageId).classList.add('active', 'text-white');
                    document.getElementById('submenu-peminjaman').classList.remove('hidden');
                    document.getElementById('peminjaman-chevron').classList.add('rotate-180');
                    renderPeminjaman(pageId === 'riwayat' ? 'riwayat' : 'hariIni');
                }
            }

            if (window.innerWidth < 768) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            if(pageId === 'beranda') initBerandaChart();
            window.scrollTo(0,0);
        }

        function toggleSubmenu() {
            const submenu = document.getElementById('submenu-peminjaman');
            const chevron = document.getElementById('peminjaman-chevron');
            if(submenu.classList.contains('hidden')) { submenu.classList.remove('hidden'); chevron.classList.add('rotate-180'); } 
            else { submenu.classList.add('hidden'); chevron.classList.remove('rotate-180'); }
        }

        function toggleSidebarMobile() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }

        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        function toggleFilterRiwayat() {
            const body = document.getElementById('body-filter-riwayat');
            const icon = document.getElementById('icon-filter-riwayat');
            if(body.classList.contains('hidden')) { body.classList.remove('hidden'); icon.classList.remove('rotate-180'); } 
            else { body.classList.add('hidden'); icon.classList.add('rotate-180'); }
        }

        function applyFilterRiwayat() { tableStates['riwayat'].currentPage = 1; renderPeminjaman('riwayat'); }
        function resetFilterRiwayat() {
            document.getElementById('filter-date-riwayat').value = '';
            document.getElementById('filter-status-riwayat').value = '';
            document.getElementById('search-riwayat').value = '';
            tableStates['riwayat'].currentPage = 1;
            renderPeminjaman('riwayat');
        }

        function switchProfileTab(element, targetId) {
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active', 'text-maroon-700');
                btn.classList.add('text-gray-500');
            });
            element.classList.add('active', 'text-maroon-700');
            element.classList.remove('text-gray-500');

            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('block');
                content.classList.add('hidden');
            });
            document.getElementById(targetId).classList.remove('hidden');
            document.getElementById(targetId).classList.add('block');
        }

        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('preview-foto');
                const topProfile = document.getElementById('top-profile-pic');
                output.style.backgroundImage = 'url(' + reader.result + ')'; output.innerHTML = ''; 
                if(topProfile) { topProfile.style.backgroundImage = 'url(' + reader.result + ')'; topProfile.innerHTML = ''; }
            };
            if(event.target.files[0]) reader.readAsDataURL(event.target.files[0]);
        }

        let berandaChartInstance;
        function initBerandaChart() {
            const canvas = document.getElementById('peminjamanChart');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            if (berandaChartInstance) berandaChartInstance.destroy();
            
            let counts = Array(12).fill(0);
            let yr = document.getElementById('beranda-chart-year').value;
            
            appData.peminjaman.forEach(p => {
                if(p.tgl && p.tgl.startsWith(yr)) {
                    let monthIdx = parseInt(p.tgl.split('-')[1]) - 1;
                    if(monthIdx >= 0 && monthIdx < 12) counts[monthIdx]++;
                }
            });

            berandaChartInstance = new Chart(ctx, {
                type: 'bar',
                data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], datasets: [{ label: 'Peminjaman', data: counts, backgroundColor: '#7B0B16', borderRadius: 6, barThickness: window.innerWidth < 768 ? 12 : 20 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: Math.max(5, ...counts), ticks: { stepSize: 1 } }, x: { grid: { display: false } } } }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const elTotal = document.getElementById('dash-total');
            const elSelesai = document.getElementById('dash-selesai');
            const elBelum = document.getElementById('dash-belum');
            const elHariIni = document.getElementById('dash-hari-ini');
            
            if(elTotal) elTotal.innerText = appData.peminjaman.length;
            
            if(elSelesai) {
                elSelesai.innerText = appData.peminjaman.filter(p => {
                    let st = String(p.statusPengembalian || '').toLowerCase();
                    return st.includes('selesai') || st.includes('kembali');
                }).length;
            }
            
            if(elBelum) {
                elBelum.innerText = appData.peminjaman.filter(p => {
                    let st = String(p.statusPengembalian || '').toLowerCase();
                    return !st.includes('selesai') && !st.includes('tolak');
                }).length;
            }
            
            if(elHariIni) {
                // Diupdate juga perhitungan count dashboard Hari Ini agar sama 
                // dengan logika brute-force di tabel
                let sTgl = typeof SERVER_TODAY !== 'undefined' ? SERVER_TODAY.trim() : '';
                let d = new Date();
                let localTgl = `${d.getFullYear()}-${String(d.getMonth()+1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
                
                elHariIni.innerText = appData.peminjaman.filter(p => {
                    let hasServerDate = sTgl !== '' && p._raw.includes(sTgl);
                    let hasLocalDate = localTgl !== '' && p._raw.includes(localTgl);
                    return p.tgl === sTgl || p.tgl === localTgl || p.createdF === sTgl || p.createdF === localTgl || hasServerDate || hasLocalDate;
                }).length;
            }

            renderPeminjaman('hariIni');
            renderPeminjaman('riwayat');
            initBerandaChart();
        });
    </script>
</body>
</html>