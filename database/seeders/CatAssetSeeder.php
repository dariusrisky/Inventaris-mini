<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CatAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('cat_assets')->insert([
            [
                'nama_cat' => 'Monitor',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_cat' => 'Keyboard',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_cat' => 'Mouse',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
