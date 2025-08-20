<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'user_id',
        'payment_method',
        'buyer_account',
        'buyer_name',
        'nama_produk',            // GANTI dari nama_usaha
        'alamat',
        'jasa_ekspedisi',
        'pesan_untuk_penjual',
        'destination_account',
        'destination_bank',
        'card_number',
        'card_expiry',
        'card_cvc',
        'e_wallet_account',
        'snap_token',             // Added snap_token to fillable
    ];

    public $timestamps = true;

    public function penjualans()
    {
        return $this->hasMany(\App\Models\Penjualan::class, 'pembayaran_id');
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
