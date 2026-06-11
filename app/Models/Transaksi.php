<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'tanggal',
        'total',
        'bayar',
        'kembalian',
        'nama_pelanggan',
        'metode_pembayaran',
        'total_item',
        'kasir'
    ];

    public function detail()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function detailTransaksi()
    {
        return $this->hasMany(
        DetailTransaksi::class
        );
    }
}