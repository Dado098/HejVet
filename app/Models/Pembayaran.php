<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'hewan_id',
        'metode_pembayaran',
        'kode_pembayaran',
        'total_tagihan',
        'batas_pembayaran',
        'status',
    ];
    // Relasi dengan tabel konfirmasi_pembayarans
    public function konfirmasiPembayaran()
    {
        return $this->hasOne(KonfirmasiPembayaran::class, 'pembayaran_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function hewan()
    {
        return $this->belongsTo(Hewan::class, 'hewan_id', 'id');
    }



}
