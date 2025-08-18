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
        Schema::create('lagu_cipta', function (Blueprint $table) {
            $table->id();
            $table->string('judul_lagu');
            $table->string('pencipta');
            $table->text('deskripsi')->nullable();
            $table->string('file_audio')->nullable();
            $table->string('file_partitur')->nullable();
            $table->year('tahun_dibuat');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lagu_cipta');
    }
};
