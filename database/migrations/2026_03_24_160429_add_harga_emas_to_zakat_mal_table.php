<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('zakat_mal', function (Blueprint $table) {
            $table->decimal('harga_emas', 15, 2)->nullable()->after('jumlah_harta');
        });
    }

    public function down()
    {
        Schema::table('zakat_mal', function (Blueprint $table) {
            $table->dropColumn('harga_emas');
        });
    }
};
