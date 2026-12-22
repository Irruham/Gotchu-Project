<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengguna', function (Blueprint $table) {
            $table->increments('id_pengguna');
            $table->string('nama_lengkap', 100);
            $table->string('email', 100)->unique();
            $table->string('password', 255);
            $table->string('no_hp', 20);
            $table->text('alamat')->nullable();
            $table->enum('role', ['pengguna', 'penyedia_jasa', 'admin'])->index();
            $table->string('foto_verifikasi', 255)->nullable();
            $table->enum('status_verifikasi', ['menunggu', 'terverifikasi', 'ditolak'])->default('menunggu')->index();
            $table->enum('status_akun', ['aktif', 'peringatan', 'suspend', 'blokir'])->default('aktif')->index();
            $table->text('pesan_peringatan')->nullable();
            $table->boolean('data_terkunci')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
