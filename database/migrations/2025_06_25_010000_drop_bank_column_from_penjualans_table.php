<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropBankColumnFromPenjualansTable extends Migration
{
    public function up()
    {
        Schema::table('penjualans', function (Blueprint $table) {
            if (Schema::hasColumn('penjualans', 'bank')) {
                $table->dropColumn('bank');
            }
        });
    }

    public function down()
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->string('bank')->nullable();
        });
    }
}
