<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MakeSellerIdNullableInNotificationsTable extends Migration
{
    public function up()
    {
        // Use raw SQL to make seller_id nullable without doctrine/dbal
        DB::statement('ALTER TABLE notifications MODIFY seller_id BIGINT UNSIGNED NULL');
    }

    public function down()
    {
        // Use raw SQL to revert seller_id to NOT NULL without doctrine/dbal
        DB::statement('ALTER TABLE notifications MODIFY seller_id BIGINT UNSIGNED NOT NULL');
    }
}
