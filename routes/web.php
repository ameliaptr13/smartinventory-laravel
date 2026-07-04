<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Prodi;
use App\Models\Komoditas;
use App\Models\Peminjaman;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\PeminjamanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ================== HALAMAN UTAMA ==================
Route::get('/', function () {
    return view('home');
});

Route::get('/auth', function () {
    $prodi = \Illuminate\Support\Facades\Schema::hasTable('prodis') ? \App\Models\Prodi::all() : [];
    $kelas = \Illuminate\Support\Facades\Schema::hasTable('kelas') ? \App\Models\Kelas::all() : [];
    return view('auth', compact('prodi', 'kelas'));
})->name('login');


// ================== OTENTIKASI ==================
Route::post('/login-process', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($request->only('email', 'password'), $request->has('remember'))) {
        $request->session()->regenerate();
        return redirect(Auth::user()->role === 'admin' ? '/dashboard-admin' : '/dashboard-user');
    }

    return back()->with('error', 'Email atau password salah!')->withInput();
});

Route::get('/login-process', function () { return redirect('/auth'); });


// 🔥 PERBAIKAN FINAL: Proses Registrasi Menyimpan Semua Data 🔥
Route::post('/register-process', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed', 
        // ❌ HAPUS aturan validasi role yang bikin form gagal diam-diam!
    ]);

    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = bcrypt($request->password);
    
    // Ambil input role dari form (value="user"), default 'user'
    $user->role = $request->input('role', 'user');
    
    // MAPPING DATA DARI FORM KE DATABASE
    $user->nim = $request->input('identifier'); 
    $user->phone = $request->input('whatsapp', '-'); // Kasih default '-' kalau kosong
    $user->fakultas = $request->input('fakultas');
    $user->program_studi = $request->input('prodi'); 
    $user->semester = $request->input('semester');
    
    $user->save();

    Auth::login($user);
    // Redirect aman berdasarkan role
    return redirect($user->role === 'admin' ? '/dashboard-admin' : '/dashboard-user');
});

Route::get('/register-process', function () { return redirect('/auth'); });


Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

Route::get('/logout', function () { return redirect('/'); });


// ================== LUPA PASSWORD ==================
Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email|exists:users,email'], [
        'email.exists' => 'Email ini tidak terdaftar di sistem kami.'
    ]);

    try {
        $status = \Illuminate\Support\Facades\Password::sendResetLink(
            $request->only('email')
        );
        if ($status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT) {
            return back()->with('success_reset', 'Instruksi pemulihan password berhasil dibuat!');
        }
        return back()->with('error_reset', 'Gagal: ' . trans($status));
    } catch (\Exception $e) {
        return back()->with('error_reset', 'ERROR ASLI: ' . $e->getMessage());
    }
});

Route::get('/bikin-tabel-token', function () {
    if (!Schema::hasTable('password_reset_tokens')) {
        Schema::create('password_reset_tokens', function ($table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
        return "ALHAMDULILLAH! Tabel token reset password BERHASIL dibuat. Silakan kembali ke web dan coba lagi!";
    }
    return "Tabel token sudah ada dan aman.";
});


// ================== DASHBOARD ==================
Route::get('/dashboard-user', function () {
    return view('user.dashboard'); 
})->middleware('auth');

Route::get('/dashboard-admin', function () {
    if (Auth::user()->role !== 'admin') return redirect('/dashboard-user');

    $data = [
        'users' => User::all(),
        'kelas' => Schema::hasTable('kelas') ? Kelas::all() : [],
        'prodi' => Schema::hasTable('prodis') ? Prodi::all() : [],
        'komoditas' => Schema::hasTable('komoditas') ? Komoditas::all() : [],
        'peminjaman' => Schema::hasTable('peminjamans') ? Peminjaman::with(['user', 'komoditas'])->get() : [],
    ];

    return view('admin.dashboard', $data);
})->middleware('auth');


// ================== FITUR USER BIASA (PEMINJAMAN) ==================
Route::middleware(['auth'])->group(function () {
    Route::post('/user/peminjaman/store', [PeminjamanController::class, 'store'])->name('user.peminjaman.store');
    Route::get('/user/peminjaman/store', function () { return redirect('/dashboard-user'); });

    Route::post('/user/peminjaman/kembali/{id}', function ($id) {
        $p = Peminjaman::findOrFail($id);
        $p->status = 'Akan kembali';
        $p->status_validasi = 'Sudah divalidasi';
        $p->save();
        return back()->with('success', 'Barang ditandai akan dikembalikan, silakan serahkan ke Admin!');
    })->name('user.peminjaman.kembali');
});


// ================== CRUD ADMIN ==================
Route::middleware(['auth'])->group(function () {
    
    // --- USER ---
    Route::post('/admin/users/store', function (Request $request) {
        if(Auth::user()->role !== 'admin') return redirect('/');
        
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $request->role;
        
        // 櫨 PERBAIKAN: Admin juga menyimpan data lengkap saat tambah user
        $user->nim = $request->input('identifier', $request->input('nim'));
        $user->phone = $request->input('whatsapp', $request->input('phone'));
        $user->fakultas = $request->input('fakultas');
        $user->program_studi = $request->input('prodi', $request->input('program_studi'));
        $user->semester = $request->input('semester');
        
        $user->save();

        return redirect('/dashboard-admin')->with('success', 'User berhasil ditambahkan!');
    })->name('admin.users.store');
    Route::get('/admin/users/store', function () { return redirect('/dashboard-admin'); }); 

    Route::delete('/admin/users/destroy/{id}', function ($id) {
        User::findOrFail($id)->delete();
        return back()->with('success', 'User dihapus!');
    })->name('admin.users.destroy');
    Route::get('/admin/users/destroy/{id}', function () { return redirect('/dashboard-admin'); }); 

    // --- KOMODITAS ---
    Route::post('/admin/komoditas/store', function (Request $request) {
        $kom = new Komoditas();
        $kom->nama_komoditas = $request->nama_komoditas;
        $kom->save();
        return redirect('/dashboard-admin')->with('success', 'Komoditas bertambah!');
    })->name('admin.komoditas.store');
    Route::get('/admin/komoditas/store', function () { return redirect('/dashboard-admin'); }); 

    Route::delete('/admin/komoditas/destroy/{id}', function ($id) {
        Komoditas::findOrFail($id)->delete();
        return back()->with('success', 'Komoditas dihapus!');
    })->name('admin.komoditas.destroy');
    Route::get('/admin/komoditas/destroy/{id}', function () { return redirect('/dashboard-admin'); }); 

    // --- PRODI ---
    Route::post('/admin/prodi/store', function (Request $request) {
        $prodi = new Prodi();
        $prodi->nama_prodi = $request->nama_prodi ?? '-';
        $prodi->fakultas = $request->fakultas ?? '-';
        $prodi->save();
        return redirect('/dashboard-admin')->with('success', 'Data Fakultas/Prodi berhasil ditambahkan!');
    })->name('admin.prodi.store');
    Route::get('/admin/prodi/store', function () { return redirect('/dashboard-admin'); }); 

    Route::delete('/admin/prodi/destroy/{id}', function ($id) {
        Prodi::findOrFail($id)->delete();
        return back()->with('success', 'Data dihapus!');
    })->name('admin.prodi.destroy');
    Route::get('/admin/prodi/destroy/{id}', function () { return redirect('/dashboard-admin'); }); 

    // --- KELAS ---
    Route::post('/admin/kelas/store', function (Request $request) {
        $kelas = new Kelas();
        $kelas->nama_kelas = $request->nama_kelas;
        $kelas->prodi = '-';
        $kelas->save();
        return redirect('/dashboard-admin')->with('success', 'Kelas bertambah!');
    })->name('admin.kelas.store');
    Route::get('/admin/kelas/store', function () { return redirect('/dashboard-admin'); }); 

    Route::delete('/admin/kelas/destroy/{id}', function ($id) {
        Kelas::findOrFail($id)->delete();
        return back()->with('success', 'Kelas dihapus!');
    })->name('admin.kelas.destroy');
    Route::get('/admin/kelas/destroy/{id}', function () { return redirect('/dashboard-admin'); }); 
    
    // --- PEMINJAMAN & VALIDASI (VALIDASI 2 TAHAP) ---
    Route::post('/admin/peminjaman/validasi/{id}', function (Request $request, $id) {
        $peminjaman = Peminjaman::findOrFail($id);
        $action = $request->query('action');

        if ($action == 'setujui') {
            $peminjaman->status_validasi = 'Sudah divalidasi';
            $peminjaman->status = 'Belum dikembalikan';
            $peminjaman->petugas = Auth::user()->name;
            $peminjaman->save();
            return back()->with('success', 'Peminjaman Disetujui! Barang bisa diambil mahasiswa.');
        } elseif ($action == 'validasi_pengembalian' || $action == 'kembali') {
            $peminjaman->status_validasi = 'Sudah divalidasi';
            $peminjaman->status = 'Selesai';
            $peminjaman->petugas = Auth::user()->name;
            $peminjaman->save();
            return back()->with('success', 'Pengembalian barang divalidasi! Transaksi Selesai.');
        }

        $peminjaman->status_validasi = 'Sudah divalidasi';
        $peminjaman->petugas = Auth::user()->name;
        $peminjaman->save();
        
        return back()->with('success', 'Validasi sukses!');
    })->name('admin.peminjaman.validasi');
    Route::get('/admin/peminjaman/validasi/{id}', function () { return redirect('/dashboard-admin'); }); 

    // --- UPDATE PROFIL ADMIN ---
    Route::put('/admin/profile/update', function (Request $request) {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        
        // Memungkinkan admin update datanya sendiri jika ada di form admin
        if($request->filled('identifier') || $request->filled('nim')) $user->nim = $request->input('identifier', $request->input('nim'));
        if($request->filled('whatsapp') || $request->filled('phone')) $user->phone = $request->input('whatsapp', $request->input('phone'));
        if($request->filled('fakultas')) $user->fakultas = $request->input('fakultas');
        if($request->filled('prodi') || $request->filled('program_studi')) $user->program_studi = $request->input('prodi', $request->input('program_studi'));
        if($request->filled('semester')) $user->semester = $request->input('semester');

        if ($request->filled('password')) {
            $request->validate(['password' => 'required|min:6|confirmed']);
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return back()->with('success', 'Profil diperbarui!');
    })->name('admin.profile.update');
    Route::get('/admin/profile/update', function () { return redirect('/dashboard-admin'); }); 
});


// ================== JALUR PINTAS TESTING ==================
Route::get('/bypass-admin', function () {
    $admin = User::updateOrCreate(
        ['email' => 'admintes@umbara.com'],
        ['name' => 'Admin Testing', 'password' => bcrypt('password123'), 'role' => 'admin']
    );
    Auth::login($admin);
    return redirect('/dashboard-admin');
});

// ================== JALUR VIP PEMBUAT TABEL ==================
Route::get('/bikin-tabel', function () {
    if (!Schema::hasTable('prodis')) {
        Schema::create('prodis', function ($table) { 
            $table->id(); 
            $table->string('nama_prodi')->nullable(); 
            $table->string('fakultas')->nullable();
            $table->timestamps(); 
        });
    } else {
        if (!Schema::hasColumn('prodis', 'fakultas')) {
            Schema::table('prodis', function($table) {
                $table->string('fakultas')->nullable();
            });
        }
    }

    if (!Schema::hasTable('kelas')) {
        Schema::create('kelas', function ($table) { $table->id(); $table->string('nama_kelas'); $table->string('prodi')->nullable(); $table->timestamps(); });
    } else {
        DB::statement('ALTER TABLE kelas MODIFY prodi VARCHAR(255) NULL');
    }

    if (!Schema::hasTable('komoditas')) {
        Schema::create('komoditas', function ($table) { $table->id(); $table->string('nama_komoditas'); $table->timestamps(); });
    }

    if (!Schema::hasTable('peminjamans')) {
        Schema::create('peminjamans', function ($table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('komoditas_id')->nullable()->constrained('komoditas')->onDelete('cascade');
            $table->date('tanggal_pinjam');
            $table->time('jam_pinjam')->nullable();
            $table->time('jam_kembali')->nullable();
            $table->string('status')->default('Belum dikembalikan');
            $table->string('status_validasi')->default('Belum divalidasi');
            $table->string('petugas')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }
    return "ALHAMDULILLAH! Semua tabel & kolom BERHASIL diupdate. Silakan kembali ke Dashboard!";
});

// Jalur khusus untuk mengirim pesan ke AI
if (class_exists(ChatbotController::class)) {
    Route::post('/chat/send', [ChatbotController::class, 'ask'])->name('chat.send');
}

// 🔥 PERBAIKAN: UPDATE PROFIL USER SECARA MENYELURUH 🔥
Route::put('/user/profile/update', function (Illuminate\Http\Request $request) {
    $user = Auth::user();
    
    // Validasi dasar
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $user->id,
    ]);

    $user->name = $request->name;
    $user->email = $request->email;
    
    // Update semua field dengan fallback seperti pendaftaran
    $user->nim = $request->input('nim', $request->input('identifier', $user->nim));
    $user->phone = $request->input('phone', $request->input('whatsapp', $user->phone));
    $user->fakultas = $request->input('fakultas', $user->fakultas);
    $user->program_studi = $request->input('program_studi', $request->input('prodi', $user->program_studi));
    $user->semester = $request->input('semester', $user->semester);
    
    $user->save();
    return back()->with('success', 'Profil berhasil diperbarui!');
});

// --- UPDATE PASSWORD USER ---
Route::put('/user/password/update', function (Illuminate\Http\Request $request) {
    $request->validate([
        'current_password' => 'required',
        'password' => 'required|min:6|confirmed'
    ]);

    $user = Auth::user();
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->with('error', 'Password lama tidak sesuai!');
    }

    $user->password = Hash::make($request->password);
    $user->save();
    return back()->with('success', 'Password berhasil diubah!');
});

Route::put('/admin/peminjaman/update/{id}', function(Illuminate\Http\Request $request, $id) {
    $peminjaman = App\Models\Peminjaman::findOrFail($id);

    $status_validasi = $peminjaman->status_validasi;
    $status = $peminjaman->status;
    
    if($request->status == 'disetujui') { $status_validasi = 'Sudah divalidasi'; $status = 'Belum dikembalikan'; }
    elseif($request->status == 'menunggu_pengembalian') { $status_validasi = 'Sudah divalidasi'; $status = 'Akan kembali'; } 
    elseif($request->status == 'selesai') { $status_validasi = 'Sudah divalidasi'; $status = 'Selesai'; }
    elseif($request->status == 'ditolak' || $request->status_validasi == 'Ditolak') { $status_validasi = 'Ditolak'; $status = 'Ditolak'; }

    $peminjaman->komoditas_id = $request->komoditas_id ?? $peminjaman->komoditas_id;
    $peminjaman->tanggal_pinjam = $request->tanggal_pinjam ?? $peminjaman->tanggal_pinjam;
    $peminjaman->jam_pinjam = $request->jam_pinjam ?? $peminjaman->jam_pinjam;
    $peminjaman->jam_kembali = $request->jam_kembali ?? $peminjaman->jam_kembali;
    $peminjaman->catatan = $request->catatan ?? $request->catatan_admin ?? $peminjaman->catatan;
    $peminjaman->status_validasi = $status_validasi;
    $peminjaman->status = $status;
    $peminjaman->petugas = Auth::user()->name;
    $peminjaman->save();
    
    return back()->with('success', 'Data peminjaman berhasil diperbarui!');
});

// --- KLIK LINK DI EMAIL (Akan membuka web dan menampilkan form password baru) ---
Route::get('/reset-password/{token}', function ($token, Request $request) {
    return view('auth', ['token' => $token, 'email' => $request->email]);
})->name('password.reset');

// --- SUBMIT PASSWORD BARU (Menyimpan sandi baru ke database) ---
Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = \Illuminate\Support\Facades\Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'), 
        function ($user, $password) {
            $user->forceFill(['password' => bcrypt($password)])->save();
        }
    );

    if ($status === \Illuminate\Support\Facades\Password::PASSWORD_RESET) {
        return redirect('/auth')->with('success', 'Password berhasil direset! Silakan masuk dengan sandi baru Anda.');
    }

    return redirect('/auth?mode=forgot-password')->with('error_reset', 'Gagal mereset password. Link mungkin sudah kedaluwarsa.');
})->name('password.update');