<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropCardAndEwalletColumnsFromPembayaransTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            if (Schema::hasColumn('pembayarans', 'card_number')) {
                $table->dropColumn('card_number');
            }
            if (Schema::hasColumn('pembayarans', 'card_expiry')) {
                $table->dropColumn('card_expiry');
            }
            if (Schema::hasColumn('pembayarans', 'card_cvc')) {
                $table->dropColumn('card_cvc');
            }
            if (Schema::hasColumn('pembayarans', 'e_wallet_account')) {
                $table->dropColumn('e_wallet_account');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('card_number')->nullable();
            $table->string('card_expiry')->nullable();
            $table->string('card_cvc')->nullable();
            $table->string('e_wallet_account')->nullable();
        });
    }
}
