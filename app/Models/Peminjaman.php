<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'komoditas_id',
        'tanggal_pinjam',
        'jam_pinjam',
        'tanggal_kembali',
        'jam_kembali',
        'status',
        'status_validasi',
        'catatan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function komoditas()
    {
        return $this->belongsTo(Komoditas::class);
    }
}