<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cat_asset extends Model
{
    protected $table = 'cat_assets';

    //
    protected $fillable = ['nama_cat'];

    public function periperals()
    {
        return $this->hasMany(periperal_tables::class, 'jenis_cat');
    }
}
