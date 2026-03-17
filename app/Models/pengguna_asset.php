<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pengguna_asset extends Model
{
    //
    protected $table = 'pengguna_assets';
    protected $fillable = [ 'code','loc_komp','deskripsi'];

    public function periperals()
    {
        return $this->hasMany(periperal_tables::class);
    }

    public function perawatans()
    {
    return $this->hasMany(perawatan::class);
    }
}
