<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'password',
        'role',
        'nama_usaha',
        'kategori_usaha',
        'izin_usaha',
        'no_hp',
        'profile_image',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke model Kategori
     * User (seller) belongs to Kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_usaha');
    }

    /**
     * Relasi ke model Produk
     * User (seller) has many Produk
     */
    public function produk()
    {
        return $this->hasMany(Produk::class, 'user_id');
    }

    /**
     * Users who follow this user (store)
     */
    public function followers()
    {
        return $this->belongsToMany(User::class, 'store_followers', 'store_id', 'user_id')->withTimestamps();
    }

    /**
     * Stores this user follows
     */
    public function following()
    {
        return $this->belongsToMany(User::class, 'store_followers', 'user_id', 'store_id')->withTimestamps();
    }
}
