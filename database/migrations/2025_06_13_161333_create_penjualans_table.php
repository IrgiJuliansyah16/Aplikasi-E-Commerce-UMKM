<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePenjualansTable extends Migration
{
    public function up()
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('produk_id'); // Foreign key ke produk
            $table->string('nama_produk');           // Tambahan kolom nama_produk
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('total', 15, 2);
            $table->string('payment_method');
            $table->string('buyer_account');
            $table->string('destination_account')->nullable();
            $table->string('bank')->nullable();
            $table->string('alamat')->nullable();
            $table->string('jasa_ekspedisi')->nullable();
            $table->text('pesan_untuk_penjual')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('produk_id')->references('id')->on('produk')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('penjualans');
    }
}
