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
                'deskripsi' => 'Komputer kasir utama | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001002',
                'loc_komp' => 'Kasir 2',
                'deskripsi' => 'Komputer kasir kedua | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001003',
                'loc_komp' => 'Kasir 3',
                'deskripsi' => 'Komputer kasir ketiga | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002201',
                'loc_komp' => 'Kantor Atas 1',
                'deskripsi' => 'Bu rahmi | Windows XP',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002202',
                'loc_komp' => 'Kantor Atas 2',
                'deskripsi' => 'Pak Fendy | Windows 7',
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
                'deskripsi' => 'Bu Verta | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002204',
                'loc_komp' => 'Gudang 4',
                'deskripsi' => 'Bu maria | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0002206',
                'loc_komp' => 'Event Cadangan',
                'deskripsi' => 'Dipergunakan untuk switch keperluan TS. Juga sebagai Kasir Event
                | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001104',
                'loc_komp' => 'Gudang 1',
                'deskripsi' => 'Bu Siti | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001105',
                'loc_komp' => 'Gudang 2',
                'deskripsi' => 'Bu Tri | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001106',
                'loc_komp' => 'Gudang 3',
                'deskripsi' => 'Pak Anda | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001107',
                'loc_komp' => 'PPM',
                'deskripsi' => 'Komputer PPM | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0001221',
                'loc_komp' => 'Komputer Server',
                'deskripsi' => 'Server Novel | Windows Server 2012 R2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0003001',
                'loc_komp' => 'Laptop HR',
                'deskripsi' => 'Bu Wina | Windows 8',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0003002',
                'loc_komp' => 'Laptop AKT',
                'deskripsi' => 'Bu Haning | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0003003',
                'loc_komp' => 'Laptop Bu Vita',
                'deskripsi' => 'Bu Vita | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '0003004',
                'loc_komp' => 'Laptop Asus Bu haning',
                'deskripsi' => 'Bu haning | Windows 7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => '######################',
                'loc_komp' => 'Un_Used',
                'deskripsi' => 'Periperal yang belum digunakan atau ada kerusakan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
