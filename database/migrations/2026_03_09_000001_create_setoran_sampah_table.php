<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Migration untuk tabel setoran_sampah.
     * Menggunakan IF NOT EXISTS agar tidak merusak tabel yang sudah ada.
     */
    public function up(): void
    {
        if (!Schema::hasTable('setoran_sampah')) {
            Schema::create('setoran_sampah', function (Blueprint $table) {
                $table->id();
                $table->string('kode_tiket', 20)->unique();
                $table->string('nama', 100);
                $table->string('jenis_sampah', 50);
                $table->decimal('berat', 8, 2);
                $table->text('keterangan')->nullable();
                $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Ditolak'])
                      ->default('Menunggu');
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('setoran_sampah');
    }
};
