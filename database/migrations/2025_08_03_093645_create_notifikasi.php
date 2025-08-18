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
        Schema::create('notifikasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->string('judul');
            $table->text('isi_pesan');
            $table->enum('jenis', ['kegiatan', 'materi', 'lainnya'])
                  ->default('lainnya');
            $table->enum('via', ['whatsapp', 'email', 'in-app'])
                  ->default('whatsapp');
            $table->timestamp('dikirim_pada')->nullable();
            $table->boolean('status_baca')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasi');
    }
};
