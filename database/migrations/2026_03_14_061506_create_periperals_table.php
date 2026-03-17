<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('periperal_tables', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pengguna_asset_id')->constrained()->cascadeOnDelete();
    $table->foreignId('jenis_cat')->constrained('cat_assets');
    $table->string('nama_perp');
    $table->boolean('kondisi_baik')->default(true);
    $table->string('deskripsi');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periperals');
    }
};
