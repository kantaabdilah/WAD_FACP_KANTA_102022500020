<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaketRental extends Model
{
    protected $fillable = [
        'nama_paket', 
        'jenis_paket', 
        'durasi_paket', 
        'harga', 
        'ketentuan'
    ];
}
