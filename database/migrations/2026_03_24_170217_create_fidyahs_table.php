<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('fidyahs', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis_bayar', ['beras', 'uang']); // pilihan
            $table->integer('jumlah_hari');                 // hari tidak puasa
            $table->integer('jumlah_beras')->nullable();    // kalau beras
            $table->integer('jumlah_uang')->nullable();     // kalau uang (Rp)
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fidyahs');
    }
};
