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
        Schema::create('data_lppm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dosen_id')->constrained('dosen')->cascadeOnDelete();
            $table->integer('jml_pn');
            $table->integer('jml_jia');
            $table->integer('jml_ji');
            $table->integer('jml_jna');
            $table->integer('jml_jn');
            $table->integer('jml_jl');
            $table->integer('jml_pl');
            $table->integer('jml_sm');
            $table->integer('jml_pg');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_lppm');
    }
};
