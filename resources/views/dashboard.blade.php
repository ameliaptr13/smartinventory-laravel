@extends('layouts.app')

@section('content')
<div id="content-container" class="p-8 flex-grow">
            
    <!-- PAGE: BERANDA -->
    <div id="page-beranda" class="page-content active">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Selamat datang kembali, <span class="admin-name-display">{{ Auth::user()->full_name ?? 'Administrator' }}</span>! 👋</h2>
            <p class="text-gray-500 text-sm">Berikut ringkasan statistik inventaris hari ini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4">
                <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="user" class="w-6 h-6"></i></div>
                <div><p class="text-[10px] font-bold text-gray-400 uppercase">Admin</p><h3 class="text-2xl font-bold text-gray-800">1</h3></div>
            </div>
            <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4">
                <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="users" class="w-6 h-6"></i></div>
                <div><p class="text-[10px] font-bold text-gray-400 uppercase">Mahasiswa</p><h3 class="text-2xl font-bold text-gray-800" id="stat-mhs-beranda">2</h3></div>
            </div>
            <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4">
                <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="package" class="w-6 h-6"></i></div>
                <div><p class="text-[10px] font-bold text-gray-400 uppercase">Komoditas</p><h3 class="text-2xl font-bold text-gray-800" id="stat-brg-beranda">58</h3></div>
            </div>
            <div class="bg-white p-6 rounded-2xl card-shadow flex items-center space-x-4">
                <div class="p-4 bg-red-50 rounded-2xl text-maroon"><i data-lucide="trending-up" class="w-6 h-6"></i></div>
                <div><p class="text-[10px] font-bold text-gray-400 uppercase">Total Peminjaman</p><h3 class="text-2xl font-bold text-gray-800" id="stat-pinjam-beranda">24</h3></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-2xl p-6 card-shadow">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-gray-800 flex items-center"><i data-lucide="bar-chart-2" class="w-5 h-5 mr-2 text-maroon"></i> Peminjaman Tahun Ini</h3>
                    <select id="beranda-chart-year" class="bg-gray-50 border border-gray-100 rounded-lg px-3 py-1 text-xs outline-none" onchange="initBerandaChart()">
                        <option value="2026">2026</option><option value="2025">2025</option>
                    </select>
                </div>
                <div class="h-[300px]"><canvas id="peminjamanChart"></canvas></div>
            </div>
            <div class="space-y-6">
                <div class="bg-white rounded-2xl p-6 card-shadow h-full">
                    <h4 class="font-bold text-gray-800 text-sm mb-4 flex justify-between items-center">Aktivitas Terbaru <i data-lucide="activity" class="w-4 h-4 text-maroon"></i></h4>
                    <div class="space-y-4 max-h-[300px] overflow-y-auto custom-scrollbar pr-2" id="activity-feed">
                        <!-- Diisi oleh JS -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- PAGE: KOMODITAS -->
    <div id="page-komoditas" class="page-content">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Daftar Komoditas</h2>
            <p class="text-gray-500 text-sm">Halaman pengelolaan daftar komoditas/barang inventaris.</p>
        </div>
        <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
                <h4 class="font-bold text-gray-800">Tabel Komoditas</h4>
                <div class="flex flex-wrap space-x-2 gap-y-2">
                    <button onclick="exportToExcel('tabel-komoditas', 'Data_Komoditas')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition">
                        <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                    </button>
                    <button onclick="openImportModal('komoditas')" class="px-4 py-2 bg-green-700 text-white text-xs rounded-lg font-bold flex items-center hover:bg-green-800 transition">
                        <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Impor Excel
                    </button>
                    <button onclick="openModal('modal-tambah-komoditas')" class="btn-outline-maroon px-4 py-2 text-xs rounded-lg font-bold flex items-center transition">
                        <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Komoditas
                    </button>
                </div>
            </div>
            
            <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                <div>Show <select id="show-komoditas" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none" onchange="renderKomoditas()"><option>5</option><option>10</option><option>25</option></select> entries</div>
                <div class="flex items-center">Search: <input type="text" id="search-komoditas" oninput="renderKomoditas()" class="ml-2 bg-gray-50 border border-gray-100 rounded px-3 py-1 outline-none focus:ring-1 focus:ring-maroon"></div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left" id="tabel-komoditas">
                    <thead>
                        <tr class="text-xs text-gray-400 uppercase font-bold border-b border-gray-100">
                            <th class="py-4 px-2 w-16">#</th>
                            <th class="py-4">Nama Komoditas</th>
                            <th class="py-4 text-center w-28">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-gray-600 font-medium" id="tbody-komoditas">
                        <!-- Diisi oleh JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-komoditas">Showing 0 entries</span>
            </div>
        </div>
    </div>

    <!-- PAGE: KELAS -->
    <div id="page-kelas" class="page-content">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar Kelas</h2>
                <p class="text-gray-500 text-sm">Halaman pengelolaan data kelas.</p>
            </div>
            <div class="flex space-x-2">
                <button onclick="exportToExcel('tabel-kelas', 'Data_Kelas')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition">
                    <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                </button>
                <button onclick="openModal('modal-tambah-kelas')" class="btn-outline-maroon px-4 py-2 text-xs rounded-lg font-bold flex items-center">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Kelas
                </button>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50">
            <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                <div>Show <select id="show-kelas" onchange="renderKelas()" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none"><option>5</option><option>10</option><option>25</option></select> entries</div>
                <div class="flex items-center">Search: <input type="text" id="search-kelas" oninput="renderKelas()" class="ml-2 bg-gray-50 border border-gray-100 rounded px-3 py-1 outline-none focus:ring-1 focus:ring-maroon"></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs" id="tabel-kelas">
                    <thead><tr class="text-gray-400 border-b border-gray-100 uppercase font-bold"><th class="py-4 px-2 w-16">#</th><th class="py-4">Nama Kelas</th><th class="py-4 text-center w-28">Aksi</th></tr></thead>
                    <tbody class="text-gray-600 font-medium" id="tbody-kelas">
                        <!-- Diisi oleh JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-kelas">Showing 0 entries</span>
            </div>
        </div>
    </div>

    <!-- PAGE: MAHASISWA -->
    <div id="page-mahasiswa" class="page-content">
        <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar Mahasiswa</h2>
                <p class="text-gray-500 text-sm">Halaman pengelolaan data mahasiswa.</p>
            </div>
            <div class="flex space-x-2">
                <button onclick="exportToExcel('tabel-mahasiswa', 'Data_Mahasiswa')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center">
                    <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                </button>
                <button onclick="openImportModal('mahasiswa')" class="px-4 py-2 bg-green-700 text-white text-xs rounded-lg font-bold flex items-center hover:bg-green-800 transition">
                    <i data-lucide="file-spreadsheet" class="w-4 h-4 mr-2"></i> Impor Excel
                </button>
                <button onclick="openModal('modal-tambah-mahasiswa')" class="btn-outline-maroon px-4 py-2 text-xs rounded-lg font-bold flex items-center">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Mahasiswa
                </button>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl mb-6 card-shadow border border-gray-50">
            <div class="flex items-center justify-between cursor-pointer" onclick="toggleElement('filter-mahasiswa-box')">
                <span class="text-xs font-bold flex items-center text-maroon"><i data-lucide="filter" class="w-4 h-4 mr-2"></i> Filter</span>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400"></i>
            </div>
            <div id="filter-mahasiswa-box" class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4 hidden">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400">Program Studi:</label>
                    <select id="filter-mhs-prodi" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-2 text-xs outline-none focus:ring-1 focus:ring-maroon">
                        <option value="">Semua Program Studi</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400">Kelas:</label>
                    <select id="filter-mhs-kelas" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-2 text-xs outline-none focus:ring-1 focus:ring-maroon">
                        <option value="">Semua Kelas</option>
                    </select>
                </div>
                <div class="md:col-span-2 flex justify-end space-x-2 pt-2">
                    <button onclick="resetFilterMahasiswa()" class="bg-white border border-gray-300 text-gray-600 px-4 py-2 rounded-lg text-xs font-bold">Reset</button>
                    <button onclick="renderMahasiswa()" class="bg-maroon text-white px-8 py-2 rounded-lg text-xs font-bold hover:bg-maroon-dark"><i data-lucide="search" class="w-3 h-3 inline mr-1"></i> Cari</button>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50">
            <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                <div>Show <select id="show-mahasiswa" onchange="renderMahasiswa()" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none"><option>5</option><option>10</option><option>25</option></select> entries</div>
                <div class="flex items-center">Search: <input type="text" id="search-mahasiswa" oninput="renderMahasiswa()" class="ml-2 bg-gray-50 border border-gray-100 rounded px-3 py-1 outline-none focus:ring-1 focus:ring-maroon"></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="tabel-mahasiswa">
                    <thead>
                        <tr class="text-xs text-gray-400 uppercase font-bold border-b border-gray-100">
                            <th class="py-4 px-2">#</th>
                            <th class="py-4">NIM</th>
                            <th class="py-4">Nama</th>
                            <th class="py-4">Program Studi</th>
                            <th class="py-4">Kelas</th>
                            <th class="py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs text-gray-600 font-medium" id="tbody-mahasiswa">
                        <!-- Diisi oleh JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-mahasiswa">Showing 0 entries</span>
            </div>
        </div>
    </div>

    <!-- PAGE: PRODI -->
    <div id="page-prodi" class="page-content">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Daftar Program Studi</h2>
                <p class="text-gray-500 text-sm">Halaman pengelolaan data program studi UMBARA.</p>
            </div>
            <div class="flex space-x-2">
                <button onclick="exportToExcel('tabel-prodi', 'Data_Prodi')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center hover:bg-maroon-dark transition">
                    <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
                </button>
                <button onclick="openModal('modal-tambah-prodi')" class="btn-outline-maroon px-4 py-2 text-xs rounded-lg font-bold flex items-center">
                    <i data-lucide="plus" class="w-4 h-4 mr-2"></i> Tambah Program Studi
                </button>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50">
            <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                <div>Show <select id="show-prodi" onchange="renderProdi()" class="bg-gray-50 border border-gray-100 rounded px-2 py-1 outline-none"><option>15</option><option>25</option></select> entries</div>
                <div class="flex items-center">Search: <input type="text" id="search-prodi" oninput="renderProdi()" class="ml-2 bg-gray-50 border border-gray-100 rounded px-3 py-1 outline-none focus:ring-1 focus:ring-maroon"></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs" id="tabel-prodi">
                    <thead><tr class="text-gray-400 border-b border-gray-100 uppercase font-bold"><th class="py-4 px-2 w-16">#</th><th class="py-4">Fakultas / Kategori</th><th class="py-4">Nama Program Studi</th><th class="py-4 text-center w-28">Aksi</th></tr></thead>
                    <tbody class="text-gray-600 font-medium" id="tbody-prodi">
                        <!-- Diisi oleh JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-prodi">Showing 0 entries</span>
            </div>
        </div>
    </div>

    <!-- PAGE: VALIDASI PEMINJAMAN -->
    <div id="page-validasi-peminjaman" class="page-content">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Validasi Peminjaman</h2>
                <p class="text-gray-500 text-sm">Kelola pengajuan peminjaman barang kampus.</p>
            </div>
            <button onclick="exportToExcel('tabel-validasi', 'Validasi_Peminjaman')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center shadow-sm hover:bg-maroon-dark">
                <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
            </button>
        </div>
        
        <div class="bg-yellow-50 border border-yellow-200 p-4 mb-6 rounded-lg text-xs text-yellow-800 flex justify-between items-start shadow-sm" id="alert-validasi">
            <div class="flex">
                <i data-lucide="info" class="w-4 h-4 mr-2 flex-shrink-0 mt-0.5 text-yellow-600"></i>
                <span>Setiap pengajuan yang masuk wajib divalidasi admin sebelum barang dapat dipinjam. Pastikan data peminjam dan ketersediaan barang sudah benar.</span>
            </div>
            <button onclick="document.getElementById('alert-validasi').style.display='none'" class="text-yellow-600 hover:text-yellow-800"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>

        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50 mb-6">
            <div class="flex items-center space-x-4">
                <div class="flex-grow space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Cari Nama Mahasiswa</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        <input type="text" id="filter-nama-validasi" placeholder="Ketik nama mahasiswa..." class="w-full bg-white border border-gray-200 rounded-lg py-2 pl-9 pr-3 text-xs outline-none focus:border-maroon transition">
                    </div>
                </div>
                <div class="flex space-x-2 items-end pb-0.5">
                    <button onclick="renderValidasi()" class="bg-maroon text-white px-6 py-2 rounded-lg text-xs font-bold hover:bg-maroon-dark flex items-center h-[34px] transition"><i data-lucide="search" class="w-3 h-3 mr-1"></i> Cari</button>
                    <button onclick="resetFilterValidasi()" class="bg-white border border-gray-300 text-gray-600 px-4 py-2 rounded-lg text-xs font-bold hover:bg-gray-50 flex items-center h-[34px] transition"><i data-lucide="refresh-cw" class="w-3 h-3 mr-1"></i> Reset</button>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50">
            <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                <div>Show <select id="show-validasi" onchange="renderValidasi()" class="bg-white border border-gray-200 rounded px-2 py-1 outline-none"><option>5</option><option>10</option><option>25</option></select> entries</div>
                <div class="flex items-center">Search: <input type="text" id="search-validasi" oninput="renderValidasi()" class="ml-2 bg-white border border-gray-200 rounded px-3 py-1 outline-none"></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="tabel-validasi">
                    <thead>
                        <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100">
                            <th class="py-4 px-2">#</th>
                            <th class="py-4">Nama Peminjam</th>
                            <th class="py-4">Role</th>
                            <th class="py-4">Barang / Ruangan</th>
                            <th class="py-4">Tanggal</th>
                            <th class="py-4">Jam</th>
                            <th class="py-4">Status</th>
                            <th class="py-4">Admin</th>
                            <th class="py-4 text-center min-w-[200px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-[11px] text-gray-600 font-medium" id="tbody-validasi">
                        <!-- Diisi oleh JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-validasi">Showing 0 entries</span>
            </div>
        </div>
    </div>

    <!-- PAGE: SEDANG DIPINJAM -->
    <div id="page-sedang-dipinjam" class="page-content">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Sedang Dipinjam</h2>
                <p class="text-gray-500 text-sm">Daftar peminjaman barang yang sedang digunakan.</p>
            </div>
            <button onclick="exportToExcel('tabel-sedang-dipinjam', 'Data_Sedang_Dipinjam')" class="px-4 py-2 bg-blue-600 text-white text-xs rounded-lg font-bold flex items-center shadow-sm hover:bg-blue-700 transition">
                <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
            </button>
        </div>
        
        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Peminjam</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        <input type="text" id="filter-sedang-nama" placeholder="Cari nama peminjam..." class="w-full bg-white border border-gray-200 rounded-lg py-2 pl-9 pr-3 text-xs outline-none focus:border-maroon transition">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Jenis Barang</label>
                    <select id="filter-sedang-barang" class="w-full bg-white border border-gray-200 rounded-lg p-2 text-xs outline-none focus:border-maroon">
                        <option value="">Semua barang...</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Tanggal Pinjam</label>
                    <div class="relative">
                        <i data-lucide="calendar" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        <input type="date" id="filter-sedang-tgl" class="w-full bg-white border border-gray-200 rounded-lg py-2 pl-9 pr-3 text-xs outline-none focus:border-maroon">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Status</label>
                    <div class="flex space-x-2">
                        <select id="filter-sedang-status" class="w-full bg-gray-100 border border-gray-200 rounded-lg p-2 text-xs outline-none text-gray-500" disabled>
                            <option>Dipinjam</option>
                        </select>
                        <button onclick="renderSedangDipinjam()" class="bg-maroon text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-maroon-dark flex items-center"><i data-lucide="search" class="w-3 h-3 mr-1"></i> Cari</button>
                        <button onclick="resetFilterSedang()" class="bg-white border border-gray-300 text-gray-600 px-3 py-2 rounded-lg text-xs font-bold hover:bg-gray-50 flex items-center"><i data-lucide="refresh-cw" class="w-3 h-3 mr-1"></i> Reset</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50 mb-6">
            <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                <div>Show <select id="show-sedang" onchange="renderSedangDipinjam()" class="bg-white border border-gray-200 rounded px-2 py-1 outline-none"><option>5</option><option>10</option></select> entries</div>
                <div class="flex items-center">Search: <input type="text" id="search-sedang" oninput="renderSedangDipinjam()" class="ml-2 bg-white border border-gray-200 rounded px-3 py-1 outline-none"></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="tabel-sedang-dipinjam">
                    <thead>
                        <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100">
                            <th class="py-4 px-2">#</th>
                            <th class="py-4">Nama Peminjam</th>
                            <th class="py-4">Role</th>
                            <th class="py-4">Barang / Ruangan</th>
                            <th class="py-4">Tanggal Pinjam</th>
                            <th class="py-4">Jam Pinjam</th>
                            <th class="py-4">Jam Kembali</th>
                            <th class="py-4">Status</th>
                            <th class="py-4">Admin</th>
                            <th class="py-4 text-center min-w-[160px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-[11px] text-gray-600 font-medium" id="tbody-sedang-dipinjam">
                        <!-- Diisi oleh JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-sedang">Showing 0 entries</span>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg text-xs text-blue-800 flex items-start shadow-sm" id="alert-sedang-dipinjam">
            <i data-lucide="info" class="w-5 h-5 mr-3 flex-shrink-0 mt-0.5 text-blue-600"></i>
            <div>
                <span class="font-bold block mb-1">Informasi</span>
                <span>Klik tombol <span class="font-bold">Selesai</span> jika barang sudah dikembalikan oleh peminjam.</span>
            </div>
        </div>
    </div>

    <!-- PAGE: RIWAYAT PEMINJAMAN -->
    <div id="page-riwayat-peminjaman" class="page-content">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Riwayat Peminjaman</h2>
                <p class="text-gray-500 text-sm">Daftar riwayat seluruh peminjaman barang yang sudah selesai atau ditutup.</p>
            </div>
            <button onclick="exportToExcel('tabel-riwayat', 'Riwayat_Peminjaman')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center shadow-sm hover:bg-maroon-dark transition">
                <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
            </button>
        </div>
        
        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Peminjam</label>
                    <div class="relative">
                        <i data-lucide="user" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        <input type="text" id="filter-riwayat-nama" placeholder="Cari nama peminjam..." class="w-full bg-white border border-gray-200 rounded-lg py-2 pl-9 pr-3 text-xs outline-none focus:border-maroon transition">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Barang / Ruangan</label>
                    <select id="filter-riwayat-barang" class="w-full bg-white border border-gray-200 rounded-lg p-2 text-xs outline-none focus:border-maroon">
                        <option value="">Semua barang..</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Bulan</label>
                    <div class="relative">
                        <i data-lucide="calendar" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        <select id="filter-riwayat-bulan" class="w-full bg-white border border-gray-200 rounded-lg py-2 pl-9 pr-3 text-xs outline-none focus:border-maroon">
                            <option value="">Semua bulan..</option>
                            <option value="01">Januari</option><option value="02">Februari</option><option value="03">Maret</option>
                            <option value="04">April</option><option value="05">Mei</option><option value="06">Juni</option>
                            <option value="07">Juli</option><option value="08">Agustus</option><option value="09">September</option>
                            <option value="10">Oktober</option><option value="11">November</option><option value="12">Desember</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Tahun</label>
                    <div class="relative">
                        <i data-lucide="calendar" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        <select id="filter-riwayat-tahun" class="w-full bg-white border border-gray-200 rounded-lg py-2 pl-9 pr-3 text-xs outline-none focus:border-maroon">
                            <option value="">Semua tahun..</option>
                            <option value="2026">2026</option>
                            <option value="2025">2025</option>
                        </select>
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Status</label>
                    <div class="flex space-x-2">
                        <select id="filter-riwayat-status" class="w-full bg-white border border-gray-200 rounded-lg p-2 text-xs outline-none focus:border-maroon">
                            <option value="">Semua status..</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Terlambat">Terlambat</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                            <option value="Rejected">Ditolak</option>
                        </select>
                        <button onclick="renderRiwayat()" class="bg-maroon text-white px-4 py-2 rounded-lg text-xs font-bold hover:bg-maroon-dark flex items-center transition"><i data-lucide="search" class="w-3 h-3 mr-1"></i> Cari</button>
                        <button onclick="resetFilterRiwayat()" class="bg-white border border-gray-300 text-gray-600 px-3 py-2 rounded-lg text-xs font-bold hover:bg-gray-50 flex items-center transition"><i data-lucide="refresh-cw" class="w-3 h-3 mr-1"></i> Reset</button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50">
            <div class="flex justify-between items-center mb-4 text-xs text-gray-500">
                <div>Show <select id="show-riwayat" onchange="renderRiwayat()" class="bg-white border border-gray-200 rounded px-2 py-1 outline-none"><option>10</option><option>25</option></select> entries</div>
                <div class="flex items-center">Search: <input type="text" id="search-riwayat" oninput="renderRiwayat()" class="ml-2 bg-white border border-gray-200 rounded px-3 py-1 outline-none"></div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="tabel-riwayat">
                    <thead>
                        <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100">
                            <th class="py-4 px-2">#</th>
                            <th class="py-4">Nama Peminjam</th>
                            <th class="py-4">Role</th>
                            <th class="py-4">Barang / Ruangan</th>
                            <th class="py-4">Tanggal Pinjam</th>
                            <th class="py-4">Tanggal Kembali</th>
                            <th class="py-4">Status</th>
                            <th class="py-4">Admin</th>
                            <th class="py-4">Keterangan</th>
                            <th class="py-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-[11px] text-gray-600 font-medium" id="tbody-riwayat">
                        <!-- Diisi oleh JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-riwayat">Showing 0 entries</span>
            </div>
        </div>
    </div>

    <!-- PAGE: LAPORAN -->
    <div id="page-laporan" class="page-content">
        <div class="mb-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Laporan Peminjaman</h2>
                <p class="text-gray-500 text-sm">Ringkasan data peminjaman barang dalam periode tertentu.</p>
            </div>
            <button onclick="exportToExcel('tabel-laporan', 'Data_Laporan')" class="px-4 py-2 bg-maroon text-white text-xs rounded-lg font-bold flex items-center shadow-sm hover:bg-maroon-dark transition">
                <i data-lucide="download" class="w-4 h-4 mr-2"></i> Ekspor Excel
            </button>
        </div>

        <!-- Laporan Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center space-x-4 shadow-sm">
                <div class="p-3 bg-red-50 text-red-500 rounded-lg border border-red-100"><i data-lucide="calendar" class="w-6 h-6"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-gray-500">Total Peminjaman</p>
                    <h3 class="text-xl font-bold text-gray-800" id="lap-total">0</h3>
                    <p class="text-[9px] text-gray-400 mt-1">Total seluruh data sistem</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center space-x-4 shadow-sm">
                <div class="p-3 bg-green-50 text-green-500 rounded-lg border border-green-100"><i data-lucide="check-circle" class="w-6 h-6"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-gray-500">Selesai</p>
                    <h3 class="text-xl font-bold text-gray-800" id="lap-selesai">0</h3>
                    <p class="text-[9px] text-gray-400 mt-1" id="lap-selesai-pct">0% dari total</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center space-x-4 shadow-sm">
                <div class="p-3 bg-yellow-50 text-yellow-500 rounded-lg border border-yellow-100"><i data-lucide="clock" class="w-6 h-6"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-gray-500">Sedang Dipinjam</p>
                    <h3 class="text-xl font-bold text-gray-800" id="lap-sedang">0</h3>
                    <p class="text-[9px] text-gray-400 mt-1" id="lap-sedang-pct">0% dari total</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-gray-100 flex items-center space-x-4 shadow-sm">
                <div class="p-3 bg-red-50 text-red-500 rounded-lg border border-red-100"><i data-lucide="x-circle" class="w-6 h-6"></i></div>
                <div>
                    <p class="text-[10px] font-bold text-gray-500">Ditolak / Dibatalkan</p>
                    <h3 class="text-xl font-bold text-gray-800" id="lap-batal">0</h3>
                    <p class="text-[9px] text-gray-400 mt-1" id="lap-batal-pct">0% dari total</p>
                </div>
            </div>
        </div>

        <!-- Laporan Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50">
                <h4 class="font-bold text-gray-800 text-sm mb-6">Grafik Peminjaman per Bulan</h4>
                <div class="h-[250px]"><canvas id="laporanBarChart"></canvas></div>
            </div>
            <div class="bg-white rounded-2xl p-6 card-shadow border border-gray-50 flex flex-col justify-between">
                <h4 class="font-bold text-gray-800 text-sm mb-6">Peminjaman per Jenis Barang</h4>
                <div class="flex items-center justify-center flex-grow">
                    <div class="h-[200px] w-1/2 relative"><canvas id="laporanPieChart"></canvas></div>
                    <div class="w-1/2 pl-8 space-y-3" id="legend-pie-chart">
                        <!-- Legend Diisi oleh JS -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Tabel Detail -->
        <div class="bg-white p-6 rounded-2xl card-shadow border border-gray-50">
            <div class="flex flex-col sm:flex-row justify-between items-center mb-4 text-xs text-gray-500">
                <h4 class="font-bold text-gray-800 text-sm mb-2 sm:mb-0">Detail Semua Peminjaman</h4>
                <div class="flex space-x-4">
                    <div>Show <select id="show-laporan" onchange="renderLaporanTabel()" class="bg-white border border-gray-200 rounded px-2 py-1 outline-none"><option>10</option><option>25</option><option>50</option></select> entries</div>
                    <div class="flex items-center">Search: <input type="text" id="search-laporan" oninput="renderLaporanTabel()" class="ml-2 bg-white border border-gray-200 rounded px-3 py-1 outline-none"></div>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="tabel-laporan">
                    <thead>
                        <tr class="text-[11px] text-gray-400 uppercase font-bold border-b border-gray-100">
                            <th class="py-4 px-2">#</th>
                            <th class="py-4">Nama Peminjam</th>
                            <th class="py-4">Role</th>
                            <th class="py-4">Barang / Ruangan</th>
                            <th class="py-4">Tanggal Pinjam</th>
                            <th class="py-4">Status</th>
                            <th class="py-4">Admin</th>
                            <th class="py-4">Ket.</th>
                        </tr>
                    </thead>
                    <tbody class="text-[11px] text-gray-600 font-medium" id="tbody-laporan">
                        <!-- Diisi JS -->
                    </tbody>
                </table>
            </div>
            <div class="flex justify-between items-center mt-4 text-xs text-gray-500">
                <span id="info-laporan">Showing 0 entries</span>
            </div>
        </div>
    </div>

    <!-- PAGE: PROFIL PENGGUNA -->
    <div id="page-profil" class="page-content">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Pengaturan Profil</h2>
            <p class="text-gray-500 text-sm">Kelola informasi data diri dan keamanan akun Anda.</p>
        </div>
        <div class="bg-white rounded-2xl p-8 card-shadow border border-gray-50 max-w-3xl">
            <div class="flex items-center space-x-6 mb-8 border-b border-gray-50 pb-8">
                <div class="w-24 h-24 bg-maroon rounded-full flex items-center justify-center text-white text-3xl font-bold shadow-md border-4 border-red-50 bg-cover bg-center overflow-hidden relative group" id="profile-avatar-display">
                    <span id="profile-initial">{{ strtoupper(substr(Auth::user()->full_name ?? 'A', 0, 1)) }}</span>
                    <div class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition cursor-pointer" onclick="document.getElementById('upload-avatar').click()">
                        <i data-lucide="camera" class="w-6 h-6 text-white"></i>
                    </div>
                </div>
                <input type="file" id="upload-avatar" class="hidden" accept="image/*" onchange="previewAvatar(event)">
                
                <div>
                    <h3 class="text-xl font-bold text-gray-800 admin-name-display">{{ Auth::user()->full_name ?? 'Administrator' }}</h3>
                    <p class="text-sm text-gray-500" id="admin-email-display">{{ Auth::user()->email ?? 'admin@umbara.ac.id' }}</p>
                    <button onclick="document.getElementById('upload-avatar').click()" class="mt-2 text-[10px] bg-gray-100 px-3 py-1.5 rounded-lg font-bold text-gray-600 hover:bg-gray-200 transition">Ubah Foto Profil</button>
                </div>
            </div>
            
            <form class="space-y-4" action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Lengkap</label>
                        <input type="text" name="full_name" value="{{ Auth::user()->full_name ?? 'Administrator' }}" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon" required>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Email</label>
                        <input type="email" name="email" value="{{ Auth::user()->email ?? 'admin@umbara.ac.id' }}" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon" required>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Password Baru</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" placeholder="Kosongkan jika tidak diubah" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon">
                    </div>
                </div>
                <div class="pt-4 flex justify-end">
                    <button type="submit" class="bg-maroon text-white px-8 py-2.5 rounded-lg text-xs font-bold hover:bg-maroon-dark transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('modals')
    <!-- Modal: Impor Excel -->
    <div id="modal-import" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="flex justify-between items-center p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Impor Excel</h3>
                <button onclick="closeModal('modal-import')" class="text-gray-400 hover:text-maroon"><i data-lucide="x"></i></button>
            </div>
            <div class="p-6">
                <div class="bg-yellow-500 text-white p-4 rounded-lg mb-6 shadow-md">
                    <h5 class="font-bold text-sm mb-1">Perhatian!</h5>
                    <p class="text-[11px] leading-relaxed opacity-90">Jika terdapat data yang duplikat pada file excel terhadap data yang ada di dalam basis data, maka data tersebut akan dihiraukan oleh sistem. Berikut template excel dengan klik <span class="underline font-bold cursor-pointer italic"><i data-lucide="download" class="w-3 h-3 inline"></i> di sini</span></p>
                </div>
                <div class="space-y-2 mb-8">
                    <label class="text-xs font-bold text-gray-600 uppercase">Pilih file:</label>
                    <div class="flex border border-gray-200 rounded-lg overflow-hidden">
                        <label class="bg-gray-100 px-4 py-3 text-xs text-gray-500 font-medium cursor-pointer hover:bg-gray-200 border-r border-gray-200" for="file-upload">Browse...</label>
                        <input type="file" id="file-upload" class="hidden" accept=".xlsx, .xls, .csv">
                        <span class="px-4 py-3 text-xs text-gray-400 flex-grow" id="file-name">No file selected.</span>
                    </div>
                </div>
                <div class="flex justify-end space-x-3">
                    <button onclick="closeModal('modal-import')" class="px-5 py-2 bg-gray-500 text-white rounded-lg text-xs font-bold hover:bg-gray-600 transition">Tutup</button>
                    <button onclick="processImport()" class="px-5 py-2 bg-green-700 text-white rounded-lg text-xs font-bold hover:bg-green-800 transition">Impor</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Tambah Mahasiswa -->
    <div id="modal-tambah-mahasiswa" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
            <div class="flex justify-between items-center p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Tambah Mahasiswa</h3>
                <button onclick="closeModal('modal-tambah-mahasiswa')" class="text-gray-400 hover:text-maroon"><i data-lucide="x"></i></button>
            </div>
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">NIM Mahasiswa</label>
                    <input type="text" id="tm-nim" placeholder="Masukkan nim mahasiswa.." class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Nama Mahasiswa</label>
                    <input type="text" id="tm-nama" placeholder="Masukkan nama mahasiswa.." class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon">
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Program Studi</label>
                    <select id="tm-prodi" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none dynamic-prodi-options">
                        <option value="">Pilih..</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Kelas</label>
                    <select id="tm-kelas" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none dynamic-kelas-options">
                        <option value="">Pilih..</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Alamat Email</label>
                    <div class="relative">
                        <i data-lucide="mail" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i>
                        <input type="email" placeholder="Masukkan alamat email.." class="w-full bg-gray-50 border border-gray-100 rounded-lg py-3 pl-10 pr-3 text-xs outline-none">
                    </div>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase">Nomor Handphone</label>
                    <div class="relative">
                        <i data-lucide="phone" class="absolute left-3 top-3 w-4 h-4 text-gray-400"></i>
                        <input type="text" placeholder="Masukkan nomor handphone.." class="w-full bg-gray-50 border border-gray-100 rounded-lg py-3 pl-10 pr-3 text-xs outline-none">
                    </div>
                </div>
                <div class="md:col-span-2 flex justify-end space-x-3 pt-4">
                    <button onclick="closeModal('modal-tambah-mahasiswa')" class="px-6 py-2.5 bg-gray-500 text-white rounded-lg text-xs font-bold transition hover:bg-gray-600">Tutup</button>
                    <button onclick="tambahMahasiswa()" class="px-6 py-2.5 bg-maroon text-white rounded-lg text-xs font-bold transition hover:bg-maroon-dark">Tambah</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Tambah Prodi -->
    <div id="modal-tambah-prodi" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md animate-in fade-in zoom-in duration-200">
            <div class="flex justify-between items-center p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Tambah Program Studi</h3>
                <button onclick="closeModal('modal-tambah-prodi')" class="text-gray-400 hover:text-maroon"><i data-lucide="x"></i></button>
            </div>
            <div class="p-6">
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nama Fakultas</label>
                <input type="text" id="tp-fak" placeholder="Contoh: FKIP" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon mb-4">
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nama Program Studi</label>
                <input type="text" id="tp-nama" placeholder="Masukkan nama program studi.." class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon mb-6">
                
                <div class="flex justify-end space-x-3">
                    <button onclick="closeModal('modal-tambah-prodi')" class="px-6 py-2.5 bg-gray-500 text-white rounded-lg text-xs font-bold transition hover:bg-gray-600">Tutup</button>
                    <button onclick="tambahProdi()" class="px-6 py-2.5 bg-maroon text-white rounded-lg text-xs font-bold transition hover:bg-maroon-dark">Tambah</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal: Tambah Kelas -->
    <div id="modal-tambah-kelas" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md animate-in fade-in zoom-in duration-200">
            <div class="flex justify-between items-center p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Tambah Kelas</h3>
                <button onclick="closeModal('modal-tambah-kelas')" class="text-gray-400 hover:text-maroon"><i data-lucide="x"></i></button>
            </div>
            <div class="p-6">
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nama Kelas</label>
                <input type="text" id="tk-nama" placeholder="Contoh: TI 1A" class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon mb-6">
                <div class="flex justify-end space-x-3">
                    <button onclick="closeModal('modal-tambah-kelas')" class="px-6 py-2.5 bg-gray-500 text-white rounded-lg text-xs font-bold transition hover:bg-gray-600">Tutup</button>
                    <button onclick="tambahKelas()" class="px-6 py-2.5 bg-maroon text-white rounded-lg text-xs font-bold transition hover:bg-maroon-dark">Tambah</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: Tambah Komoditas -->
    <div id="modal-tambah-komoditas" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md animate-in fade-in zoom-in duration-200">
            <div class="flex justify-between items-center p-6 border-b border-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Tambah Komoditas</h3>
                <button onclick="closeModal('modal-tambah-komoditas')" class="text-gray-400 hover:text-maroon"><i data-lucide="x"></i></button>
            </div>
            <div class="p-6">
                <label class="text-[10px] font-bold text-gray-400 uppercase block mb-1">Nama Komoditas / Barang</label>
                <input type="text" id="tkom-nama" placeholder="Masukkan nama barang.." class="w-full bg-gray-50 border border-gray-100 rounded-lg p-3 text-xs outline-none focus:ring-1 focus:ring-maroon mb-6">
                <div class="flex justify-end space-x-3">
                    <button onclick="closeModal('modal-tambah-komoditas')" class="px-6 py-2.5 bg-gray-500 text-white rounded-lg text-xs font-bold transition hover:bg-gray-600">Tutup</button>
                    <button onclick="tambahKomoditas()" class="px-6 py-2.5 bg-maroon text-white rounded-lg text-xs font-bold transition hover:bg-maroon-dark">Tambah</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Keluar (Sudah disesuaikan POST Laravel) -->
    <div id="modal-logout" class="fixed inset-0 z-[100] hidden modal-overlay flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-sm animate-in fade-in zoom-in duration-200 text-center p-6">
            <div class="w-16 h-16 bg-red-50 text-maroon rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="log-out" class="w-8 h-8"></i>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Konfirmasi Keluar</h3>
            <p class="text-xs text-gray-500 mb-8">Apakah Anda yakin ingin keluar dari sesi Dashboard SmartInventory ini?</p>
            <div class="flex justify-center space-x-3">
                <button onclick="closeModal('modal-logout')" class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-lg text-xs font-bold transition hover:bg-gray-200 w-full">Batal</button>
                <form method="POST" action="{{ route('logout') }}" class="w-full m-0">
                    @csrf
                    <button type="submit" class="px-6 py-2.5 bg-maroon text-white rounded-lg text-xs font-bold transition hover:bg-maroon-dark w-full block text-center">Ya, Keluar</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Ambil data User dari Laravel Auth untuk digunakan di dalam script
    const authUserName = "{{ Auth::user()->full_name ?? 'Administrator' }}";

    // PAGE & UI SWITCHING LOGIC
    function switchPage(pageId) {
        document.querySelectorAll('.page-content').forEach(page => {
            page.classList.remove('active');
        });
        const targetPage = document.getElementById('page-' + pageId);
        if (targetPage) {
            targetPage.classList.add('active');
        }

        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active');
        });
        
        const menuBtn = document.getElementById('menu-' + pageId);
        if (menuBtn) {
            if(menuBtn.classList.contains('block') && menuBtn.classList.contains('text-white/60')){
                document.querySelectorAll('#sub-peminjaman div').forEach(el => el.classList.replace('text-white', 'text-white/60'));
                menuBtn.classList.replace('text-white/60', 'text-white');
            } else {
                menuBtn.classList.add('active');
            }
        }

        if (window.innerWidth < 1024) {
            document.getElementById('sidebar').classList.remove('open');
        }

        if(typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
        
        if (pageId === 'beranda') {
            initBerandaChart();
        } else if (pageId === 'laporan') {
            initLaporanCharts();
        }

        window.scrollTo(0,0);
    }

    function toggleSubmenu(id) {
        document.getElementById(id).classList.toggle('hidden');
    }

    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
    }

    function toggleElement(id) {
        document.getElementById(id).classList.toggle('hidden');
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
        document.body.style.overflow = 'auto';
    }

    // INIT STATE MOCK DATA (Gantikan ini dengan Fetch ke Database Laravel nanti)
    let appData = {
        komoditas: [
            { id: 1, nama: 'Proyektor Epson X1' }, { id: 2, nama: 'Mic Wireless' },
            { id: 3, nama: 'Ruang Seminar A' }, { id: 4, nama: 'Kursi Lipat' },
            { id: 5, nama: 'Speaker Portable' }, { id: 6, nama: 'Laptop ASUS' }
        ],
        kelas: [
            { id: 1, nama: 'TI 1A' }, { id: 2, nama: 'TI 1B' }, { id: 3, nama: 'TI 2A' }
        ],
        prodi: [
            { id: 1, fakultas: 'FKIP', nama: 'S1 - Administrasi Pendidikan' },
            { id: 2, fakultas: 'FKIP', nama: 'S1 - Pendidikan Bahasa & Sastra Indonesia' },
            { id: 3, fakultas: 'FKIP', nama: 'S1 - Pendidikan Bahasa Inggris' },
            { id: 4, fakultas: 'Kesehatan & Olahraga', nama: 'D3 - Kebidanan' },
            { id: 5, fakultas: 'Sains, Tek, & Komunikasi', nama: 'S1 - Ilmu Komputer' },
            { id: 6, fakultas: 'Sains, Tek, & Komunikasi', nama: 'S1 - Kajian Film, Televisi, dan Media' },
            { id: 7, fakultas: 'Sekolah Pascasarjana', nama: 'S2 - Administrasi Pendidikan' }
        ],
        mahasiswa: [
            { id: 1, nim: '232323', nama: 'Budi Santoso', prodi: 'S1 - Ilmu Komputer', kelas: 'TI 1A' },
            { id: 2, nim: '242424', nama: 'Andi Saputra', prodi: 'S1 - Ilmu Komputer', kelas: 'TI 1B' },
            { id: 3, nim: '252525', nama: 'Siti Aisyah', prodi: 'S1 - Administrasi Pendidikan', kelas: 'TI 2A' },
            { id: 4, nim: '262626', nama: 'Nadia Putri', prodi: 'D3 - Kebidanan', kelas: 'TI 1A' }
        ],
        peminjaman: [
            { id: 1, peminjam: 'Budi Santoso', role: 'Mahasiswa', barang: 'Proyektor Epson X1', tgl: '2026-04-25', jamMulai: '08:00', jamSelesai: '12:00', status: 'Pending', admin: '-', ket: '' },
            { id: 2, peminjam: 'Rina Aulia', role: 'Dosen', barang: 'Ruang Seminar A', tgl: '2026-04-25', jamMulai: '10:00', jamSelesai: '14:00', status: 'Approved', admin: authUserName, ket: '' },
            { id: 3, peminjam: 'Andi Saputra', role: 'Mahasiswa', barang: 'Mic Wireless', tgl: '2026-04-26', jamMulai: '09:00', jamSelesai: '11:00', status: 'Rejected', admin: authUserName, ket: 'Ditolak: Sedang diservis' },
            { id: 4, peminjam: 'Siti Aisyah', role: 'Mahasiswa', barang: 'Kursi Lipat', tgl: '2026-04-27', jamMulai: '13:00', jamSelesai: '15:00', status: 'Dipinjam', admin: authUserName, ket: '' },
            { id: 5, peminjam: 'M. Fikri', role: 'Dosen', barang: 'Speaker Portable', tgl: '2026-04-28', jamMulai: '08:30', jamSelesai: '10:30', status: 'Selesai', admin: authUserName, ket: 'Kembali tepat waktu' },
            { id: 6, peminjam: 'Nadia Putri', role: 'Mahasiswa', barang: 'Laptop ASUS', tgl: '2026-04-24', jamMulai: '09:00', jamSelesai: '-', status: 'Dibatalkan', admin: authUserName, ket: 'Dibatalkan oleh peminjam' },
            { id: 7, peminjam: 'Rizky Febrian', role: 'Mahasiswa', barang: 'Proyektor Epson X1', tgl: '2026-04-22', jamMulai: '10:00', jamSelesai: '12:00', status: 'Terlambat', admin: authUserName, ket: 'Terlambat 1 hari' },
            { id: 8, peminjam: 'Lestari', role: 'Mahasiswa', barang: 'Ruang Seminar A', tgl: '2026-03-15', jamMulai: '08:00', jamSelesai: '12:00', status: 'Selesai', admin: authUserName, ket: 'Kembali tepat waktu' },
            { id: 9, peminjam: 'Tono', role: 'Dosen', barang: 'Laptop ASUS', tgl: '2026-03-20', jamMulai: '09:00', jamSelesai: '11:00', status: 'Selesai', admin: authUserName, ket: 'Kembali tepat waktu' },
            { id: 10, peminjam: 'Indah', role: 'Mahasiswa', barang: 'Mic Wireless', tgl: '2026-02-10', jamMulai: '13:00', jamSelesai: '15:00', status: 'Selesai', admin: authUserName, ket: 'Kembali tepat waktu' }
        ]
    };

    // HELPERS
    function formatDate(dateStr) {
        if(!dateStr) return '-';
        const date = new Date(dateStr);
        const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        return `${date.getDate()} ${months[date.getMonth()]} ${date.getFullYear()}`;
    }
    
    function getBadge(status) {
        switch(status) {
            case 'Pending': return `<span class="bg-yellow-100 text-yellow-700 px-2.5 py-1 rounded-md font-bold">Pending</span>`;
            case 'Approved': return `<span class="bg-green-100 text-green-700 px-2.5 py-1 rounded-md font-bold">Approved</span>`;
            case 'Rejected': return `<span class="bg-red-100 text-red-700 px-2.5 py-1 rounded-md font-bold">Rejected</span>`;
            case 'Dipinjam': return `<span class="bg-blue-100 text-blue-600 px-2.5 py-1 rounded-md font-bold">Dipinjam</span>`;
            case 'Selesai': return `<span class="bg-green-100 text-green-700 px-2 py-1 rounded font-bold">Selesai</span>`;
            case 'Terlambat': return `<span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded font-bold">Terlambat</span>`;
            case 'Dibatalkan': return `<span class="bg-red-100 text-red-700 px-2 py-1 rounded font-bold">Dibatalkan</span>`;
            default: return `<span class="bg-gray-100 text-gray-700 px-2 py-1 rounded font-bold">${status}</span>`;
        }
    }

    // RENDER FUNCTIONS
    function renderKomoditas() {
        let tbody = document.getElementById('tbody-komoditas');
        let search = document.getElementById('search-komoditas').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-komoditas').value);
        
        let filtered = appData.komoditas.filter(k => k.nama.toLowerCase().includes(search));
        let paginated = filtered.slice(0, limit);
        
        tbody.innerHTML = paginated.map((k, i) => `
            <tr class="border-b border-gray-50">
                <td class="py-4 px-2">${i+1}</td>
                <td class="py-4">${k.nama}</td>
                <td class="py-4 flex justify-center space-x-2">
                    <button class="p-2 bg-green-600 text-white rounded hover:bg-green-700 transition"><i data-lucide="edit-3" class="w-3 h-3"></i></button>
                    <button class="p-2 bg-red-600 text-white rounded hover:bg-red-700 transition" onclick="hapusData('komoditas', ${k.id})"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
                </td>
            </tr>
        `).join('');
        document.getElementById('info-komoditas').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function renderKelas() {
        let tbody = document.getElementById('tbody-kelas');
        let search = document.getElementById('search-kelas').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-kelas').value);
        let filtered = appData.kelas.filter(k => k.nama.toLowerCase().includes(search));
        let paginated = filtered.slice(0, limit);
        
        tbody.innerHTML = paginated.map((k, i) => `
            <tr class="border-b border-gray-50"><td class="py-4 px-2">${i+1}</td><td class="py-4">${k.nama}</td>
            <td class="py-4 flex justify-center space-x-2"><button class="p-2 bg-green-600 text-white rounded"><i data-lucide="edit-3" class="w-3 h-3"></i></button><button class="p-2 bg-red-600 text-white rounded" onclick="hapusData('kelas', ${k.id})"><i data-lucide="trash-2" class="w-3 h-3"></i></button></td></tr>
        `).join('');
        document.getElementById('info-kelas').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function renderProdi() {
        let tbody = document.getElementById('tbody-prodi');
        let search = document.getElementById('search-prodi').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-prodi').value);
        let filtered = appData.prodi.filter(k => k.nama.toLowerCase().includes(search) || k.fakultas.toLowerCase().includes(search));
        let paginated = filtered.slice(0, limit);
        
        tbody.innerHTML = paginated.map((k, i) => `
            <tr class="border-b border-gray-50"><td class="py-3 px-2">${i+1}</td><td class="py-3 text-gray-400">${k.fakultas}</td><td class="py-3">${k.nama}</td>
            <td class="py-3 flex justify-center space-x-2"><button class="p-2 bg-green-600 text-white rounded"><i data-lucide="edit-3" class="w-3 h-3"></i></button><button class="p-2 bg-red-600 text-white rounded" onclick="hapusData('prodi', ${k.id})"><i data-lucide="trash-2" class="w-3 h-3"></i></button></td></tr>
        `).join('');
        document.getElementById('info-prodi').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function renderMahasiswa() {
        let tbody = document.getElementById('tbody-mahasiswa');
        let search = document.getElementById('search-mahasiswa').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-mahasiswa').value);
        let fProdi = document.getElementById('filter-mhs-prodi').value;
        let fKelas = document.getElementById('filter-mhs-kelas').value;

        let filtered = appData.mahasiswa.filter(m => m.nama.toLowerCase().includes(search) || m.nim.includes(search));
        if(fProdi) filtered = filtered.filter(m => m.prodi === fProdi);
        if(fKelas) filtered = filtered.filter(m => m.kelas === fKelas);

        let paginated = filtered.slice(0, limit);
        tbody.innerHTML = paginated.map((m, i) => `
            <tr class="border-b border-gray-50">
                <td class="py-4 px-2">${i+1}</td>
                <td class="py-4"><span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-[10px] font-bold">${m.nim}</span></td>
                <td class="py-4">${m.nama}</td><td class="py-4">${m.prodi}</td><td class="py-4">${m.kelas}</td>
                <td class="py-4 flex justify-center space-x-1">
                    <button class="p-1.5 bg-blue-600 text-white rounded"><i data-lucide="eye" class="w-3 h-3"></i></button>
                    <button class="p-1.5 bg-green-600 text-white rounded"><i data-lucide="edit-3" class="w-3 h-3"></i></button>
                    <button class="p-1.5 bg-red-600 text-white rounded" onclick="hapusData('mahasiswa', ${m.id})"><i data-lucide="trash-2" class="w-3 h-3"></i></button>
                </td>
            </tr>
        `).join('');
        document.getElementById('info-mahasiswa').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function renderValidasi() {
        let tbody = document.getElementById('tbody-validasi');
        let search = document.getElementById('search-validasi').value.toLowerCase();
        let filterNama = document.getElementById('filter-nama-validasi').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-validasi').value);

        let filtered = appData.peminjaman.filter(p => ['Pending', 'Approved'].includes(p.status));
        if(filterNama) filtered = filtered.filter(p => p.peminjam.toLowerCase().includes(filterNama));
        if(search) filtered = filtered.filter(p => p.peminjam.toLowerCase().includes(search) || p.barang.toLowerCase().includes(search));

        let paginated = filtered.slice(0, limit);
        tbody.innerHTML = paginated.map((p, i) => `
            <tr class="border-b border-gray-50">
                <td class="py-3 px-2">${i+1}</td>
                <td class="py-3 font-bold text-gray-800">${p.peminjam}</td>
                <td class="py-3">${p.role}</td><td class="py-3">${p.barang}</td>
                <td class="py-3">${formatDate(p.tgl)}</td><td class="py-3">${p.jamMulai} - ${p.jamSelesai}</td>
                <td class="py-3">${getBadge(p.status)}</td><td class="py-3">${p.admin}</td>
                <td class="py-3">
                    <div class="flex justify-center items-center gap-1.5 flex-wrap">
                        ${p.status === 'Pending' ? `
                            <button onclick="ubahStatusPinjam(${p.id}, 'Approved')" class="bg-maroon text-white px-2 py-1 rounded text-[10px] font-bold hover:opacity-90 flex items-center"><i data-lucide="check" class="w-3 h-3 mr-1"></i> Validasi</button>
                            <button onclick="ubahStatusPinjam(${p.id}, 'Rejected')" class="bg-red-500 text-white px-2 py-1 rounded text-[10px] font-bold hover:bg-red-600 flex items-center"><i data-lucide="x" class="w-3 h-3 mr-1"></i> Tolak</button>
                        ` : `
                            <button onclick="ubahStatusPinjam(${p.id}, 'Dipinjam')" class="border border-maroon text-maroon px-2 py-1 rounded text-[10px] font-bold hover:bg-maroon hover:text-white transition flex items-center"><i data-lucide="calendar" class="w-3 h-3 mr-1"></i> Tandai Dipinjam</button>
                        `}
                        <button onclick="alert('Detail Peminjaman:\\nNama: ${p.peminjam}\\nBarang: ${p.barang}')" class="border border-gray-300 text-gray-600 px-2 py-1 rounded text-[10px] font-bold hover:bg-gray-50 flex items-center"><i data-lucide="eye" class="w-3 h-3 mr-1"></i> ${p.status==='Pending'?'Detail':'Lihat'}</button>
                    </div>
                </td>
            </tr>
        `).join('');
        document.getElementById('info-validasi').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function renderSedangDipinjam() {
        let tbody = document.getElementById('tbody-sedang-dipinjam');
        let search = document.getElementById('search-sedang').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-sedang').value);
        
        let fNama = document.getElementById('filter-sedang-nama').value.toLowerCase();
        let fBarang = document.getElementById('filter-sedang-barang').value;
        let fTgl = document.getElementById('filter-sedang-tgl').value;

        let filtered = appData.peminjaman.filter(p => p.status === 'Dipinjam');
        if(fNama) filtered = filtered.filter(p => p.peminjam.toLowerCase().includes(fNama));
        if(fBarang) filtered = filtered.filter(p => p.barang === fBarang);
        if(fTgl) filtered = filtered.filter(p => p.tgl === fTgl);
        if(search) filtered = filtered.filter(p => p.peminjam.toLowerCase().includes(search) || p.barang.toLowerCase().includes(search));

        let paginated = filtered.slice(0, limit);
        tbody.innerHTML = paginated.map((p, i) => `
            <tr class="border-b border-gray-50">
                <td class="py-3 px-2">${i+1}</td>
                <td class="py-3 font-bold text-gray-800">${p.peminjam}</td>
                <td class="py-3">${p.role}</td><td class="py-3">${p.barang}</td>
                <td class="py-3">${formatDate(p.tgl)}</td><td class="py-3">${p.jamMulai}</td><td class="py-3">${p.jamSelesai}</td>
                <td class="py-3">${getBadge(p.status)}</td><td class="py-3">${p.admin}</td>
                <td class="py-3 flex justify-center space-x-1">
                    <button onclick="alert('Detail Peminjam: ${p.peminjam}')" class="border border-gray-300 text-gray-600 px-2 py-1 rounded text-[10px] font-bold hover:bg-gray-50 flex items-center"><i data-lucide="eye" class="w-3 h-3 mr-1"></i> Detail</button>
                    <button onclick="ubahStatusPinjam(${p.id}, 'Selesai')" class="border border-green-600 text-green-600 px-2 py-1 rounded text-[10px] font-bold flex items-center hover:bg-green-600 hover:text-white transition"><i data-lucide="check" class="w-3 h-3 mr-1"></i> Selesai</button>
                </td>
            </tr>
        `).join('');
        document.getElementById('info-sedang').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function renderRiwayat() {
        let tbody = document.getElementById('tbody-riwayat');
        let search = document.getElementById('search-riwayat').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-riwayat').value);

        let fNama = document.getElementById('filter-riwayat-nama').value.toLowerCase();
        let fBarang = document.getElementById('filter-riwayat-barang').value;
        let fBulan = document.getElementById('filter-riwayat-bulan').value;
        let fTahun = document.getElementById('filter-riwayat-tahun').value;
        let fStatus = document.getElementById('filter-riwayat-status').value;

        let filtered = appData.peminjaman.filter(p => ['Selesai', 'Terlambat', 'Dibatalkan', 'Rejected'].includes(p.status));
        
        if(fNama) filtered = filtered.filter(p => p.peminjam.toLowerCase().includes(fNama));
        if(fBarang) filtered = filtered.filter(p => p.barang === fBarang);
        if(fStatus) filtered = filtered.filter(p => p.status === fStatus);
        if(fTahun) filtered = filtered.filter(p => p.tgl.startsWith(fTahun));
        if(fBulan) filtered = filtered.filter(p => p.tgl.split('-')[1] === fBulan);
        if(search) filtered = filtered.filter(p => p.peminjam.toLowerCase().includes(search) || p.barang.toLowerCase().includes(search));

        let paginated = filtered.slice(0, limit);
        tbody.innerHTML = paginated.map((p, i) => `
            <tr class="border-b border-gray-50">
                <td class="py-3 px-2">${i+1}</td>
                <td class="py-3 font-bold text-gray-800">${p.peminjam}</td>
                <td class="py-3">${p.role}</td><td class="py-3">${p.barang}</td>
                <td class="py-3">${formatDate(p.tgl)}</td><td class="py-3">${['Selesai','Terlambat'].includes(p.status) ? formatDate(p.tgl) : '-'}</td>
                <td class="py-3">${getBadge(p.status)}</td><td class="py-3">${p.admin}</td>
                <td class="py-3">${p.ket}</td>
                <td class="py-3 text-center"><button onclick="alert('Keterangan: ${p.ket}')" class="border border-maroon text-maroon px-2 py-1 rounded text-[10px] font-bold flex items-center hover:bg-maroon hover:text-white transition"><i data-lucide="eye" class="w-3 h-3 mr-1"></i> Detail</button></td>
            </tr>
        `).join('');
        document.getElementById('info-riwayat').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    function renderLaporanTabel() {
        let tbody = document.getElementById('tbody-laporan');
        let search = document.getElementById('search-laporan').value.toLowerCase();
        let limit = parseInt(document.getElementById('show-laporan').value);

        let filtered = appData.peminjaman;
        if(search) filtered = filtered.filter(p => p.peminjam.toLowerCase().includes(search) || p.barang.toLowerCase().includes(search));

        let paginated = filtered.slice(0, limit);
        tbody.innerHTML = paginated.map((p, i) => `
            <tr class="border-b border-gray-50">
                <td class="py-3 px-2">${i+1}</td>
                <td class="py-3 font-bold text-gray-800">${p.peminjam}</td>
                <td class="py-3">${p.role}</td><td class="py-3">${p.barang}</td>
                <td class="py-3">${formatDate(p.tgl)}</td>
                <td class="py-3">${getBadge(p.status)}</td><td class="py-3">${p.admin}</td><td class="py-3">${p.ket}</td>
            </tr>
        `).join('');
        document.getElementById('info-laporan').innerText = `Showing 1 to ${paginated.length} of ${filtered.length} entries`;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    // GLOBAL ACTIONS
    function ubahStatusPinjam(id, statusBaru) {
        let item = appData.peminjaman.find(p => p.id === id);
        if(item) {
            item.status = statusBaru;
            item.admin = authUserName; // Nama admin dari auth Laravel
            if(statusBaru === 'Rejected') item.ket = 'Ditolak oleh admin';
            if(statusBaru === 'Selesai') item.ket = 'Dikembalikan dengan baik';
            
            // Add to recent activity
            tambahAktivitas(`Peminjaman ${statusBaru === 'Selesai' ? 'dikembalikan' : 'divalidasi'}`, item.peminjam, item.barang);
            renderAllData();
        }
    }

    function hapusData(tipe, id) {
        if(confirm('Apakah Anda yakin ingin menghapus data ini?')) {
            appData[tipe] = appData[tipe].filter(item => item.id !== id);
            renderAllData();
        }
    }

    function tambahKomoditas() {
        let nama = document.getElementById('tkom-nama').value;
        if(!nama) return alert('Nama barang wajib diisi!');
        appData.komoditas.push({ id: Date.now(), nama });
        closeModal('modal-tambah-komoditas');
        document.getElementById('tkom-nama').value = '';
        renderKomoditas(); populateDropdowns();
    }

    function tambahKelas() {
        let nama = document.getElementById('tk-nama').value;
        if(!nama) return alert('Nama kelas wajib diisi!');
        appData.kelas.push({ id: Date.now(), nama });
        closeModal('modal-tambah-kelas');
        document.getElementById('tk-nama').value = '';
        renderKelas(); populateDropdowns();
    }

    function tambahProdi() {
        let fak = document.getElementById('tp-fak').value;
        let nama = document.getElementById('tp-nama').value;
        if(!nama || !fak) return alert('Lengkapi data!');
        appData.prodi.push({ id: Date.now(), fakultas: fak, nama });
        closeModal('modal-tambah-prodi');
        document.getElementById('tp-fak').value = ''; document.getElementById('tp-nama').value = '';
        renderProdi(); populateDropdowns();
    }

    function tambahMahasiswa() {
        let nim = document.getElementById('tm-nim').value;
        let nama = document.getElementById('tm-nama').value;
        let prodi = document.getElementById('tm-prodi').value;
        let kelas = document.getElementById('tm-kelas').value;
        if(!nim || !nama || !prodi || !kelas) return alert('Mohon lengkapi data!');
        appData.mahasiswa.push({ id: Date.now(), nim, nama, prodi, kelas });
        closeModal('modal-tambah-mahasiswa');
        renderMahasiswa();
    }

    // IMPORT EXCEL LOGIC
    let importTarget = '';
    function openImportModal(target) {
        importTarget = target;
        openModal('modal-import');
    }
    function processImport() {
        if(importTarget === 'komoditas') appData.komoditas.push({ id: Date.now(), nama: 'Barang Import Excel' });
        else if(importTarget === 'mahasiswa') appData.mahasiswa.push({ id: Date.now(), nim: '9999', nama: 'Mhs Import Excel', prodi: 'S1 - Ilmu Komputer', kelas: 'TI 1A' });
        alert('File Excel berhasil diproses dan diimpor ke data ' + importTarget + '!');
        closeModal('modal-import');
        renderAllData();
    }

    // FILTER RESETS
    function resetFilterValidasi() { document.getElementById('filter-nama-validasi').value = ''; renderValidasi(); }
    function resetFilterSedang() { document.getElementById('filter-sedang-nama').value = ''; document.getElementById('filter-sedang-barang').value = ''; document.getElementById('filter-sedang-tgl').value = ''; renderSedangDipinjam(); }
    function resetFilterRiwayat() { document.getElementById('filter-riwayat-nama').value = ''; document.getElementById('filter-riwayat-barang').value = ''; document.getElementById('filter-riwayat-bulan').value = ''; document.getElementById('filter-riwayat-tahun').value = ''; document.getElementById('filter-riwayat-status').value = ''; renderRiwayat(); }
    function resetFilterMahasiswa() { document.getElementById('filter-mhs-prodi').value = ''; document.getElementById('filter-mhs-kelas').value = ''; renderMahasiswa(); }

    function performGlobalSearch() {
        let activeId = document.querySelector('.page-content.active').id;
        let val = document.getElementById('global-search').value;
        if(activeId === 'page-komoditas') { document.getElementById('search-komoditas').value = val; renderKomoditas(); }
        else if(activeId === 'page-prodi') { document.getElementById('search-prodi').value = val; renderProdi(); }
        else if(activeId === 'page-kelas') { document.getElementById('search-kelas').value = val; renderKelas(); }
        else if(activeId === 'page-mahasiswa') { document.getElementById('search-mahasiswa').value = val; renderMahasiswa(); }
        else if(activeId === 'page-validasi-peminjaman') { document.getElementById('search-validasi').value = val; renderValidasi(); }
        else if(activeId === 'page-sedang-dipinjam') { document.getElementById('search-sedang').value = val; renderSedangDipinjam(); }
        else if(activeId === 'page-riwayat-peminjaman') { document.getElementById('search-riwayat').value = val; renderRiwayat(); }
        else if(activeId === 'page-laporan') { document.getElementById('search-laporan').value = val; renderLaporanTabel(); }
    }

    // PROFILE AVATAR PREVIEW
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const imgUrl = e.target.result;
                document.getElementById('profile-avatar-display').style.backgroundImage = `url(${imgUrl})`;
                document.getElementById('profile-initial').style.display = 'none';
                document.getElementById('sidebar-avatar').innerHTML = `<img src="${imgUrl}" class="w-full h-full object-cover rounded-full">`;
                document.getElementById('header-avatar').innerHTML = `<img src="${imgUrl}" class="w-full h-full object-cover rounded-full">`;
            }
            reader.readAsDataURL(file);
        }
    }

    function tambahAktivitas(tindakan, peminjam, barang) {
        const container = document.getElementById('activity-feed');
        let icon = tindakan.includes('dikembalikan') ? 'check-circle' : 'package';
        let newActivity = `
            <div class="flex items-start space-x-3">
                <div class="w-8 h-8 bg-gray-50 rounded flex items-center justify-center text-maroon"><i data-lucide="${icon}" class="w-4 h-4"></i></div>
                <div class="flex-grow">
                    <div class="flex justify-between"><p class="text-xs font-bold">${tindakan} - ${peminjam}</p><span class="text-[9px] text-maroon font-bold">Baru Saja</span></div>
                    <p class="text-[10px] text-gray-500">${barang}</p>
                </div>
            </div>
        `;
        container.innerHTML = newActivity + container.innerHTML;
        if(typeof lucide !== 'undefined') lucide.createIcons();
    }

    // DATA INITIALIZATION & DROPDOWNS
    function populateDropdowns() {
        let brgOpts = '<option value="">Semua barang..</option>' + appData.komoditas.map(k => `<option value="${k.nama}">${k.nama}</option>`).join('');
        document.getElementById('filter-sedang-barang').innerHTML = brgOpts;
        document.getElementById('filter-riwayat-barang').innerHTML = brgOpts;

        let prodiOpts = '<option value="">Semua Program Studi</option>' + appData.prodi.map(p => `<option value="${p.nama}">${p.nama}</option>`).join('');
        document.querySelectorAll('.dynamic-prodi-options, #filter-mhs-prodi').forEach(el => el.innerHTML = prodiOpts);

        let kelasOpts = '<option value="">Semua Kelas</option>' + appData.kelas.map(k => `<option value="${k.nama}">${k.nama}</option>`).join('');
        document.querySelectorAll('.dynamic-kelas-options, #filter-mhs-kelas').forEach(el => el.innerHTML = kelasOpts);
    }

    function renderAllData() {
        renderKomoditas(); renderKelas(); renderProdi(); renderMahasiswa();
        renderValidasi(); renderSedangDipinjam(); renderRiwayat(); renderLaporanTabel();
        updateDashboardStats(); initBerandaChart(); initLaporanCharts();
    }

    function updateDashboardStats() {
        document.getElementById('stat-mhs-beranda').innerText = appData.mahasiswa.length;
        document.getElementById('stat-brg-beranda').innerText = appData.komoditas.length;
        document.getElementById('stat-pinjam-beranda').innerText = appData.peminjaman.length;
        
        let total = appData.peminjaman.length;
        let selesai = appData.peminjaman.filter(p => p.status === 'Selesai').length;
        let sedang = appData.peminjaman.filter(p => p.status === 'Dipinjam').length;
        let batal = appData.peminjaman.filter(p => ['Rejected', 'Dibatalkan'].includes(p.status)).length;
        
        document.getElementById('lap-total').innerText = total;
        document.getElementById('lap-selesai').innerText = selesai;
        document.getElementById('lap-selesai-pct').innerText = total > 0 ? (selesai/total*100).toFixed(1)+'% dari total' : '0%';
        document.getElementById('lap-sedang').innerText = sedang;
        document.getElementById('lap-sedang-pct').innerText = total > 0 ? (sedang/total*100).toFixed(1)+'% dari total' : '0%';
        document.getElementById('lap-batal').innerText = batal;
        document.getElementById('lap-batal-pct').innerText = total > 0 ? (batal/total*100).toFixed(1)+'% dari total' : '0%';
    }

    window.onload = function() {
        populateDropdowns();
        renderAllData();
        // Menggunakan Nama Auth sebagai logger login activity
        tambahAktivitas('Sistem Login', authUserName, 'SmartInventory Dashboard');
        if(typeof lucide !== 'undefined') lucide.createIcons();
    };

    // --- Export to Excel JS Script ---
    function exportToExcel(tableId, filename = '') {
        let table = document.getElementById(tableId);
        if (!table) { alert("Tidak ada data untuk diekspor!"); return; }
        let rows = table.querySelectorAll('tr');
        let csv = [];
        for (let i = 0; i < rows.length; i++) {
            let row = [], cols = rows[i].querySelectorAll('td, th');
            let len = cols.length;
            if(cols[len-1] && cols[len-1].innerText.toLowerCase().includes("aksi")) len = len - 1; 
            for (let j = 0; j < len; j++) { row.push('"' + cols[j].innerText.trim() + '"'); }
            csv.push(row.join(','));
        }
        let csvFile = new Blob([csv.join('\n')], {type: 'text/csv'});
        let downloadLink = document.createElement('a');
        downloadLink.download = filename + '.csv';
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = 'none';
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
        alert("File berhasil diekspor menjadi format excel CSV!");
    }

    // CHART INITIALIZATIONS
    let berandaChartInstance, laporanBarChartInstance, laporanPieChartInstance;
    
    function initBerandaChart() {
        const canvas = document.getElementById('peminjamanChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        if (berandaChartInstance) berandaChartInstance.destroy();
        
        let yr = document.getElementById('beranda-chart-year') ? document.getElementById('beranda-chart-year').value : '2026';
        let counts = Array(12).fill(0);
        appData.peminjaman.forEach(p => {
            if(p.tgl.startsWith(yr)) {
                let monthIdx = parseInt(p.tgl.split('-')[1]) - 1;
                counts[monthIdx]++;
            }
        });

        berandaChartInstance = new Chart(ctx, {
            type: 'bar',
            data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], datasets: [{ label: 'Peminjaman', data: counts, backgroundColor: '#6b0f1a', borderRadius: 6, barThickness: 20 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: 10, grid: { borderDash: [5, 5], color: '#f1f1f1' } }, x: { grid: { display: false } } } }
        });
    }

    function initLaporanCharts() {
        const barCanvas = document.getElementById('laporanBarChart');
        if (barCanvas) {
            const ctxBar = barCanvas.getContext('2d');
            if (laporanBarChartInstance) laporanBarChartInstance.destroy();
            
            let counts = Array(6).fill(0);
            appData.peminjaman.forEach(p => {
                let month = parseInt(p.tgl.split('-')[1]);
                if(month >= 1 && month <= 6) counts[month-1] += 10;
            });

            laporanBarChartInstance = new Chart(ctxBar, {
                type: 'bar',
                data: { labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'], datasets: [{ label: 'Total', data: [15, 22, counts[2], counts[3]+5, 12, 8], backgroundColor: '#6b0f1a', borderRadius: 4, barThickness: 35 }] },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, suggestedMax: 30, grid: { borderDash: [5, 5], color: '#f1f1f1' } }, x: { grid: { display: false } } } }
            });
        }

        const pieCanvas = document.getElementById('laporanPieChart');
        if (pieCanvas) {
            const ctxPie = pieCanvas.getContext('2d');
            if (laporanPieChartInstance) laporanPieChartInstance.destroy();
            
            let barangMap = {};
            appData.peminjaman.forEach(p => barangMap[p.barang] = (barangMap[p.barang] || 0) + 1);
            let labels = Object.keys(barangMap);
            let dataCount = Object.values(barangMap);
            let colors = ['#800000', '#b30000', '#eab308', '#22c55e', '#64748b', '#3b82f6'];

            laporanPieChartInstance = new Chart(ctxPie, {
                type: 'doughnut',
                data: { labels: labels, datasets: [{ data: dataCount, backgroundColor: colors.slice(0, labels.length), borderWidth: 2, hoverOffset: 4 }] },
                options: { responsive: true, maintainAspectRatio: false, cutout: '60%', plugins: { legend: { display: false } } }
            });
            
            let total = dataCount.reduce((a,b)=>a+b, 0);
            let legendHtml = labels.map((l, i) => `
                <div class="flex justify-between items-center text-xs text-gray-600">
                    <div class="flex items-center"><div class="w-3 h-3 rounded mr-2" style="background-color: ${colors[i]}"></div>${l}</div>
                    <span class="font-medium">${dataCount[i]} (${((dataCount[i]/total)*100).toFixed(1)}%)</span>
                </div>
            `).join('');
            document.getElementById('legend-pie-chart').innerHTML = legendHtml;
        }
    }
</script>
@endpush