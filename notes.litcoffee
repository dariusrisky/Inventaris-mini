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

{{-- NOT USED --}}
            {{-- @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif --}}

            <!-- Remember Me -->
        {{-- <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div> --}}




{{-- resources/views/layouts/guest.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Management Asset</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-200 antialiased">

    <div class="min-h-screen flex items-center justify-center">
        {{ $slot }}
    </div>

</body>
</html>


{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>

<div class="flex bg-white shadow-lg border border-gray-300 rounded">

    <!-- LEFT SIDE -->
    <div class="w-80 bg-blue-500 text-white p-6 flex flex-col justify-between">

        <div>
            <h2 class="font-bold text-lg mb-4 leading-snug">
                Halaman login ke management asset
            </h2>

            <div class="bg-yellow-400 text-black text-center py-5 mb-4 font-bold">
                LOGO
            </div>

            <p class="text-sm leading-relaxed">
                Web ini dibuat untuk kebutuhan mendata barang milik kantor, gunakan ID yang sudah diberikan kepada anda.
            </p>
        </div>

        <p class="text-xs mt-6">
            * Laporkan bug ke IT
        </p>

    </div>

    <!-- RIGHT SIDE -->
    <div class="w-96 p-8 flex items-center">

        <form method="POST" action="{{ route('login') }}" class="w-full">
            @csrf

            <!-- Username -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Username</label>
                <input type="text" name="email" required autofocus
                    class="w-full border px-3 py-2 rounded">
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border px-3 py-2 rounded">
            </div>

            <!-- Button -->
            <div class="mt-4">
                <button type="submit"
                    class="px-4 py-2 bg-gray-200 border rounded hover:bg-gray-300">
                    Masuk
                </button>
            </div>

        </form>

    </div>

</div>

</x-guest-layout>

<!-- <div class="flex flex-wrap justify-center gap-3 pt-4">
          
</div> -->