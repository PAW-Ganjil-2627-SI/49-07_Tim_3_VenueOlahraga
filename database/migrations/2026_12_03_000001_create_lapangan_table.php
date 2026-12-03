<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lapangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lapangan', 100);
            $table->string('jenis_lapangan', 100);
            $table->unsignedBigInteger('harga_per_jam');
            $table->string('status', 50)->default('Tersedia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lapangan');
    }
};
