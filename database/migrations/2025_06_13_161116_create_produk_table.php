<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProdukTable extends Migration
{
    public function up()
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id(); // unsignedBigInteger
            $table->unsignedBigInteger('id_kategori');
            $table->unsignedBigInteger('user_id'); // Ditambahkan di sini
            $table->string('gambar', 255)->nullable();
            $table->string('nama_produk', 255)->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('harga_jual');
            $table->timestamps();
            $table->softDeletes(); // For deleted_at column

            // Foreign key constraints
            $table->foreign('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade'); // Relasi ke users
        });
    }

    public function down()
    {
        Schema::dropIfExists('produk');
    }
}
