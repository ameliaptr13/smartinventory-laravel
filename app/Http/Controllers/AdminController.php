<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Komoditas;
use App\Models\Prodi;
use App\Models\Kelas;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    // Menampilkan Dashboard Admin dengan data yang dibutuhkan
    public function dashboard()
    {
        $komoditas = Komoditas::all();
        $prodi = Prodi::all();
        $kelas = Kelas::all();
        $users = User::all();
        // Menggunakan tanda petik standar agar tidak error
        $peminjaman = Peminjaman::with(['user', 'komoditas'])->orderBy('created_at', 'desc')->get();

        return view('dashboard', compact('komoditas', 'prodi', 'kelas', 'users', 'peminjaman'));
    }

    // --- CRUD KOMODITAS ---
    public function storeKomoditas(Request $request)
    {
        $request->validate(['nama_komoditas' => 'required|string|max:255']);
        Komoditas::create($request->all());
        return redirect()->back()->with('success', 'Komoditas berhasil ditambahkan.');
    }

    public function destroyKomoditas($id)
    {
        Komoditas::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Komoditas dihapus.');
    }

    // --- CRUD PRODI & FAKULTAS ---
    public function storeProdi(Request $request)
    {
        $request->validate([
            'fakultas' => 'required|string|max:255',
            'nama_prodi' => 'required|string|max:255',
        ]);
        Prodi::create($request->all());
        return redirect()->back()->with('success', 'Data berhasil ditambahkan.');
    }

    public function destroyProdi($id)
    {
        Prodi::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data dihapus.');
    }

    // --- CRUD KELAS / SEMESTER ---
    public function storeKelas(Request $request)
    {
        $request->validate(['nama_kelas' => 'required|string|max:255']);
        Kelas::create($request->all());
        return redirect()->back()->with('success', 'Semester ditambahkan.');
    }

    public function destroyKelas($id)
    {
        Kelas::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Semester dihapus.');
    }

    // --- CRUD USER ---
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,user'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'identifier' => $request->identifier,
        ]);
        return redirect()->back()->with('success', 'User berhasil dibuat.');
    }

    public function destroyUser($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'User dihapus.');
    }

    // --- LOGIKA PEMINJAMAN ---
    public function validasiPeminjaman(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $action = $request->query('action');

        if ($action === 'setujui') {
            $peminjaman->update(['status' => 'belum dikembalikan', 'status_validasi' => 'sudah divalidasi']);
        } elseif ($action === 'kembali') {
            $peminjaman->update(['status' => 'selesai', 'status_validasi' => 'sudah divalidasi']);
        }
        return redirect()->back()->with('success', 'Status diperbarui.');
    }

    public function updatePeminjaman(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update($request->except('_token', '_method'));
        return redirect()->back()->with('success', 'Data peminjaman diupdate.');
    }
}