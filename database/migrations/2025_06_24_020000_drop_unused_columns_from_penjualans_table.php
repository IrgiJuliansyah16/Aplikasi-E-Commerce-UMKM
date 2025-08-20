<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropUnusedColumnsFromPenjualansTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('penjualans', function (Blueprint $table) {
            if (Schema::hasColumn('penjualans', 'buyer_account')) {
                $table->dropColumn('buyer_account');
            }
            if (Schema::hasColumn('penjualans', 'destination_account')) {
                $table->dropColumn('destination_account');
            }
            if (Schema::hasColumn('penjualans', 'destination_bank')) {
                $table->dropColumn('destination_bank');
            }
            if (Schema::hasColumn('penjualans', 'card_number')) {
                $table->dropColumn('card_number');
            }
            if (Schema::hasColumn('penjualans', 'card_expiry')) {
                $table->dropColumn('card_expiry');
            }
            if (Schema::hasColumn('penjualans', 'card_cvc')) {
                $table->dropColumn('card_cvc');
            }
            if (Schema::hasColumn('penjualans', 'e_wallet_account')) {
                $table->dropColumn('e_wallet_account');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penjualans', function (Blueprint $table) {
            $table->string('buyer_account')->nullable();
            $table->string('destination_account')->nullable();
            $table->string('destination_bank')->nullable();
            $table->string('card_number')->nullable();
            $table->string('card_expiry')->nullable();
            $table->string('card_cvc')->nullable();
            $table->string('e_wallet_account')->nullable();
        });
    }
}
