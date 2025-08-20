<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropUnusedColumnsFromPembayaransTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            if (Schema::hasColumn('pembayarans', 'buyer_account')) {
                $table->dropColumn('buyer_account');
            }
            if (Schema::hasColumn('pembayarans', 'destination_account')) {
                $table->dropColumn('destination_account');
            }
            if (Schema::hasColumn('pembayarans', 'destination_bank')) {
                $table->dropColumn('destination_bank');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayarans', function (Blueprint $table) {
            $table->string('buyer_account')->nullable();
            $table->string('destination_account')->nullable();
            $table->string('destination_bank')->nullable();
        });
    }
}
