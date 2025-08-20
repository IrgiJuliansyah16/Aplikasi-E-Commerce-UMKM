<?php

// App\Models\Produk.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Produk extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'produk';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'id_kategori',
        'user_id',
        'gambar',
        'nama_produk',
        'deskripsi',
        'harga_jual',
        'stock',
    ];

    // Define the relationship to the User model
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Define the relationship to the Penjualan model
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'produk_id');
    }

    // Define the relationship to the Kategori model (if needed)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori');
    }

    // Define the relationship to the Review model
    public function reviews()
    {
        return $this->hasMany(Review::class, 'produk_id');
    }
}
