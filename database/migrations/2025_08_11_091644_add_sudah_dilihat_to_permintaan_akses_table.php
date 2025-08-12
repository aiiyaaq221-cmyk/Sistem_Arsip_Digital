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
        Schema::table('permintaan_akses', function (Blueprint $table) {
            $table->boolean('sudah_dilihat')->default(0);
        });
    }

    public function down()
    {
        Schema::table('permintaan_akses', function (Blueprint $table) {
            $table->dropColumn('sudah_dilihat');
        });
    }

};
