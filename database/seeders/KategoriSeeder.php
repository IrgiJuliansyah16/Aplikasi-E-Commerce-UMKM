<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        // Matikan cek foreign key supaya bisa truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('kategori')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert data kategori
        DB::table('kategori')->insert([
            ['nama_kategori' => 'Culinary'],
            ['nama_kategori' => 'Fashion'],
        ]);
    }
}
