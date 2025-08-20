<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
        'harga_satuan',
        'total',
        'payment_method',
        'buyer_account',
        'buyer_name',
        'nama_produk',            // GANTI dari nama_usaha
        'destination_account',
        'bank',
        'alamat',
        'jasa_ekspedisi',
        'pesan_untuk_penjual',
        'pembayaran_id',
        'status',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function kategori()
    {
        return $this->hasOneThrough(Kategori::class, Produk::class, 'id', 'id', 'produk_id', 'id');
    }

    public function review()
    {
        return $this->hasMany(Review::class, 'produk_id', 'produk_id');
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'pembayaran_id');
    }

    public function pembayaran()
    {
        return $this->belongsTo(\App\Models\Pembayaran::class, 'pembayaran_id');
    }

}
