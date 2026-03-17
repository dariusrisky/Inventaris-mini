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
        Schema::create('perawatan_tables', function (Blueprint $table) {
        $table->uuid('id')->primary();
        $table->foreignId('pengguna_asset_id')->nullable()->constrained('pengguna_assets')->cascadeOnDelete();
        $table->foreignId('periperal_id')->nullable()->constrained('periperal_tables')->cascadeOnDelete();
        $table->text('perawatan');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perawatans');
    }
};
