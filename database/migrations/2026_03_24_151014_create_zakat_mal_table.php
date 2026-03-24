<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('zakat_mal', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('jumlah_harta', 15, 2);
            $table->decimal('jumlah_zakat', 15, 2)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_mal');
    }
};
