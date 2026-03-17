<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenggunaAssetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('pengguna_assets')->insert([
            [
                'code' => '0001001',
                'loc_komp' => 'Kasir 1',
                'deskripsi' => 'Komputer kasir utama',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001002',
                'loc_komp' => 'Kasir 2',
                'deskripsi' => 'Komputer kasir kedua',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001003',
                'loc_komp' => 'Kasir 3',
                'deskripsi' => 'Komputer kasir ketiga',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002201',
                'loc_komp' => 'Kantor Atas 1',
                'deskripsi' => 'Bu rahmi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002202',
                'loc_komp' => 'Kantor Atas 2',
                'deskripsi' => 'Pak Fendy',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002205',
                'loc_komp' => 'Kantor Atas 3',
                'deskripsi' => 'Iky',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002203',
                'loc_komp' => 'Kantor Atas 3',
                'deskripsi' => 'Bu Verta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002204',
                'loc_komp' => 'Gudang 4',
                'deskripsi' => 'Bu maria',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002206',
                'loc_komp' => 'Event Cadangan',
                'deskripsi' => 'Dipergunakan untuk switch keperluan TS. Juga sebagai Kasir Event',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
