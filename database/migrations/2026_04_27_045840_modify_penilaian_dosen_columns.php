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
        Schema::table('data_lppm', function (Blueprint $table) {
            $table->dropColumn([
                'jml_pn', 'jml_jia', 'jml_ji', 'jml_jna', 'jml_jn', 'jml_jl', 'jml_pl', 'jml_sm', 'jml_pg'
            ]);
            $table->integer('jabatan')->default(0);
            $table->integer('kualifikasi')->default(0);
            $table->integer('pendidikan')->default(0);
            $table->integer('penelitian')->default(0);
            $table->integer('pengabdian')->default(0);
            $table->integer('penunjang')->default(0);
            $table->integer('pedom')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('data_lppm', function (Blueprint $table) {
            $table->dropColumn([
                'jabatan', 'kualifikasi', 'pendidikan', 'penelitian', 'pengabdian', 'penunjang', 'pedom'
            ]);
            $table->integer('jml_pn');
            $table->integer('jml_jia');
            $table->integer('jml_ji');
            $table->integer('jml_jna');
            $table->integer('jml_jn');
            $table->integer('jml_jl');
            $table->integer('jml_pl');
            $table->integer('jml_sm');
            $table->integer('jml_pg');
        });
    }
};
