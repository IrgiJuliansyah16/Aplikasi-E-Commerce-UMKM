<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePembayaransTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('payment_method');
            $table->string('buyer_account');
            $table->string('nama_produk'); // Tambahan kolom nama_produk
            $table->string('alamat')->nullable();
            $table->string('jasa_ekspedisi')->nullable();
            $table->string('destination_account')->nullable();
            $table->string('destination_bank')->nullable();
            $table->string('card_number')->nullable();
            $table->string('card_expiry')->nullable();
            $table->string('card_cvc')->nullable();
            $table->string('e_wallet_account')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pembayarans');
    }
}
