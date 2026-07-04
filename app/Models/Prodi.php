<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    use HasFactory;

    // Memberitahu Laravel nama tabelnya
    protected $table = 'prodis';

    // Menggunakan fillable lebih aman daripada guarded
    protected $fillable = [
        'fakultas',
        'nama_prodi',
    ];
}