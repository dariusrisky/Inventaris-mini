# Laravel Migration & Model Structure

## Migration: pengguna_assets

```php
Schema::create('pengguna_assets', function (Blueprint $table) {
    $table->id();
    $table->string('code')->unique();
    $table->string('loc_komp');
    $table->text('deskripsi')->nullable();
    $table->timestamps();
});
```

## Migration: cat_assets

```php
Schema::create('cat_assets', function (Blueprint $table) {
    $table->id();
    $table->string('nama_cat');
    $table->timestamps();
});
```

## Migration: periperal_tables

```php
Schema::create('periperal_tables', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pengguna_asset_id')->constrained()->cascadeOnDelete();
    $table->foreignId('jenis_cat')->constrained('cat_assets');
    $table->string('nama_perp');
    $table->boolean('kondisi_baik')->default(true);
    $table->timestamps();
});
```

## Migration: perawatan_tables

```php
Schema::create('perawatan_tables', function (Blueprint $table) {
    $table->uuid('id')->primary();
    $table->foreignId('periperal_table_id')->constrained()->cascadeOnDelete();
    $table->text('perawatan');
    $table->timestamps();
});
```

---

# Models

## PenggunaAsset

```php
class PenggunaAsset extends Model
{
    protected $fillable = [
        'code',
        'loc_komp',
        'deskripsi'
    ];

    public function periperals()
    {
        return $this->hasMany(PeriperalTable::class);
    }
}
```

## PeriperalTable

```php
class PeriperalTable extends Model
{
    protected $fillable = [
        'pengguna_asset_id',
        'jenis_cat',
        'nama_perp',
        'kondisi_baik'
    ];

    public function penggunaAsset()
    {
        return $this->belongsTo(PenggunaAsset::class);
    }

    public function category()
    {
        return $this->belongsTo(CatAsset::class, 'jenis_cat');
    }

    public function perawatans()
    {
        return $this->hasMany(PerawatanTable::class);
    }
}
```

## CatAsset

```php
class CatAsset extends Model
{
    protected $fillable = ['nama_cat'];

    public function periperals()
    {
        return $this->hasMany(PeriperalTable::class, 'jenis_cat');
    }
}
```

## PerawatanTable

```php
use Illuminate\Support\Str;

class PerawatanTable extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'periperal_table_id',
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
        return $this->belongsTo(PeriperalTable::class);
    }
}
```
