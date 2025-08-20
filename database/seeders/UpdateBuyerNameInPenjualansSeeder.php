<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateBuyerNameInPenjualansSeeder extends Seeder
{
    public function run()
    {
        // Update buyer_name in penjualans table based on user name
        $penjualans = DB::table('penjualans')
            ->leftJoin('users', 'penjualans.user_id', '=', 'users.id')
            ->select('penjualans.id', 'users.name as user_name')
            ->get();

        foreach ($penjualans as $penjualan) {
            if ($penjualan->user_name) {
                DB::table('penjualans')
                    ->where('id', $penjualan->id)
                    ->update(['buyer_name' => $penjualan->user_name]);
            }
        }
    }
}
