<?php

namespace Database\Seeders;

use App\Models\perawatan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PerawatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        perawatan::create([
            'id' => Str::uuid(),
            'periperal_id' => 1,
            'perawatan' => 'Membersihkan monitor dari debu',
        ]);

        perawatan::create([
            'id' => Str::uuid(),
            'pengguna_asset_id' => 1,
            'perawatan' => 'Mengganti keyboard rusak',
        ]);

        perawatan::create([
            'id' => Str::uuid(),
            'pengguna_asset_id' => 2,
            'periperal_id' => 3,
            'perawatan' => 'Mengganti baterai mouse wireless',
        ]);

        perawatan::create([
            'id' => Str::uuid(),
            'pengguna_asset_id' => 3,
            'periperal_id' => 4,
            'perawatan' => 'Monitor mati total, perlu diganti',
        ]);
    }
}
