<?php

namespace Database\Seeders;

use App\Models\periperal_tables;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PeriperalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        periperal_tables::create([
            'pengguna_asset_id' => 1,
            'jenis_cat' => 1,
            'nama_perp' => 'Monitor Samsung 24 Inch',
            'kondisi_baik' => true,
            'deskripsi' => 'lokasi : bla bla',
        ]);

        periperal_tables::create([
            'pengguna_asset_id' => 1,
            'jenis_cat' => 2,
            'nama_perp' => 'Keyboard Logitech K120',
            'kondisi_baik' => true,
            'deskripsi' => 'lokasi : bla bla',
        ]);

        periperal_tables::create([
            'pengguna_asset_id' => 2,
            'jenis_cat' => 3,
            'nama_perp' => 'Mouse Wireless Logitech',
            'kondisi_baik' => true,
            'deskripsi' => 'lokasi : bla bla',
        ]);

        periperal_tables::create([
            'pengguna_asset_id' => 3,
            'jenis_cat' => 1,
            'nama_perp' => 'Monitor LG 22 Inch',
            'kondisi_baik' => false,
            'deskripsi' => 'lokasi : bla bla',
        ]);

        periperal_tables::create([
            'pengguna_asset_id' => 1,
            'jenis_cat' => 1,
            'nama_perp' => 'Monitor Samsung 24 Inch',
            'kondisi_baik' => true,
            'deskripsi' => 'lokasi : bla bla',
        ]);

        periperal_tables::create([
            'pengguna_asset_id' => 1,
            'jenis_cat' => 2,
            'nama_perp' => 'Keyboard Logitech K120',
            'kondisi_baik' => true,
            'deskripsi' => 'lokasi : bla bla',
        ]);

        periperal_tables::create([
            'pengguna_asset_id' => 2,
            'jenis_cat' => 3,
            'nama_perp' => 'Mouse Wireless Logitech',
            'kondisi_baik' => true,
            'deskripsi' => 'lokasi : bla bla',
        ]);

        periperal_tables::create([
            'pengguna_asset_id' => 3,
            'jenis_cat' => 1,
            'nama_perp' => 'Monitor LG 22 Inch',
            'kondisi_baik' => false,
            'deskripsi' => 'lokasi : bla bla',
        ]);
    }
}
