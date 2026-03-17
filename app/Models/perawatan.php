<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class perawatan extends Model
{
    protected $table = 'perawatan_tables';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'pengguna_asset_id',
        'periperal_id',
        'perawatan'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    public function periperal()
    {
        return $this->belongsTo(periperal_tables::class);
    }

    public function asset()
    {
        return $this->belongsTo(pengguna_asset::class,'pengguna_asset_id');
    }
}
