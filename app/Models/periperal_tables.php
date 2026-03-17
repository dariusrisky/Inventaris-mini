<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class periperal_tables extends Model
{
    protected $table = 'periperal_tables'; 
    protected $fillable = [
        'pengguna_asset_id',
        'jenis_cat',
        'nama_perp',
        'kondisi_baik',
        'deskripsi'
    ];

    public function penggunaAsset()
    {
        return $this->belongsTo(pengguna_asset::class);
    }

    public function category()
    {
        return $this->belongsTo(cat_asset::class, 'jenis_cat');
    }

    public function perawatans()
    {
        return $this->hasMany(perawatan::class, 'periperal_id');
    }
}
