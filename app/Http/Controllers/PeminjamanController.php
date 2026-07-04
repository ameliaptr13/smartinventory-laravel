<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'komoditas_id'    => 'required|exists:komoditas,id',
                'tanggal_pinjam'  => 'required|date',
                'jam_pinjam'      => 'required',
                'tanggal_kembali' => 'required|date',
                'jam_kembali'     => 'required',
                'catatan'         => 'nullable|string|max:255',
            ]);

            $validated['user_id'] = Auth::id();
            $validated['status'] = 'Belum dikembalikan';
            $validated['status_validasi'] = 'Menunggu';

            Peminjaman::create($validated);

            return redirect()->back()->with('success', 'Peminjaman berhasil diajukan.');

        } catch (\Exception $e) {

            dd($e->getMessage());

        }
    }
}