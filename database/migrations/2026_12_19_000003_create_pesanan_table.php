<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->string('kode_pesanan', 30)->unique();
            $table->unsignedInteger('id_pengguna')->index();
            $table->unsignedInteger('id_penyedia')->nullable()->index();
            $table->unsignedInteger('id_jasa')->index();
            $table->text('catatan_pesanan')->nullable();
            $table->dateTime('jadwal_pesanan')->index();
            $table->decimal('estimasi_biaya', 10, 2);
            $table->enum('metode_bayar', ['qris', 'tunai']);
            $table->string('bukti_bayar_pengguna', 255)->nullable();
            $table->string('bukti_bayar_penyedia', 255)->nullable();
            $table->enum('status_bayar', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu')->index();
            $table->enum('status_pesanan', [
                'menunggu_bayar',
                'menunggu_konfirmasi',
                'diproses',
                'selesai',
                'ditolak',
                'dibatalkan',
            ])->index();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();

            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->cascadeOnDelete();
            $table->foreign('id_penyedia')->references('id_pengguna')->on('pengguna')->nullOnDelete();
            $table->foreign('id_jasa')->references('id_jasa')->on('jasa')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
