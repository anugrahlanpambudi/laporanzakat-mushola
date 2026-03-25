<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('zakat_mal', function (Blueprint $table) {
            $table->integer('jumlah_muzakki')->default(0);
        });
    }

    public function down()
    {
        Schema::table('zakat_mal', function (Blueprint $table) {
            $table->dropColumn('jumlah_muzakki');
        });
    }
};
