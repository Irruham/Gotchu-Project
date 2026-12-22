<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bukti_pengerjaan', function (Blueprint $table) {
            $table->increments('id_bukti_pengerjaan');
            $table->unsignedInteger('id_pesanan')->index();
            $table->string('foto_pengerjaan', 255)->nullable();
            $table->text('keterangan')->nullable();
            $table->enum('status_verifikasi_admin', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu')->index();
            $table->timestamp('uploaded_at')->useCurrent();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_pengerjaan');
    }
};
