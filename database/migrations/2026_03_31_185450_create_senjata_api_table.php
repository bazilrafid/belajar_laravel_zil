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
        Schema::create('senjata_api', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('merk');
            $table->decimal('harga', 15, 2);
            $table->integer('stock');
            $table->string('kaliber');
            $table->string('jenis');
            $table->string('asal');
            $table->integer('jumlahPeluru');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('senjata_api');
    }
};
