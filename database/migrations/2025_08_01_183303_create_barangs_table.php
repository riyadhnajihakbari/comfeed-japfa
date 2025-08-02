<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 50)->unique();
            $table->string('nama_barang');
            $table->text('deskripsi')->nullable();
            $table->string('satuan', 50);
            $table->decimal('stok_saat_ini', 10, 2)->default(0);
            $table->decimal('stok_minimum', 10, 2)->default(0);
            $table->decimal('harga_satuan', 15, 2);
            $table->timestamps();
            
            // Index untuk performa query
            $table->index(['stok_saat_ini', 'stok_minimum']);
            $table->index('nama_barang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};