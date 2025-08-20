<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone', 25)->nullable();
            $table->text('address')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');

            // Tambahan untuk role seller
            $table->string('role')->default('customer'); // Bisa: admin, customer, seller
            $table->string('nama_usaha')->nullable();
            $table->unsignedBigInteger('kategori_usaha')->nullable();
            $table->string('izin_usaha')->nullable();
            $table->string('no_hp', 25)->nullable();

            $table->rememberToken();
            $table->timestamps();

            // Foreign key
            $table->foreign('kategori_usaha')
                ->references('id')
                ->on('kategori')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['kategori_usaha']);
        });

        Schema::dropIfExists('users');
    }
}
