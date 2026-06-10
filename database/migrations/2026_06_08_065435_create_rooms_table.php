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
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('slug')->unique();
        $table->text('description')->nullable();
        $table->integer('normal_price');
        $table->integer('high_season_price')->nullable();
        $table->integer('stock')->default(1);
        $table->json('facilities')->nullable(); // Simpan array ikon/nama fasilitas
        $table->timestamps();
        $table->softDeletes(); // Sesuai permintaan soft delete
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
