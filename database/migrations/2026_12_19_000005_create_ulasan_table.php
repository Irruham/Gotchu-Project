<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ulasan', function (Blueprint $table) {
            $table->increments('id_ulasan');
            $table->unsignedInteger('id_pesanan')->unique();
            $table->unsignedInteger('id_pengguna');
            $table->unsignedInteger('id_penyedia')->index();
            $table->unsignedTinyInteger('rating');
            $table->text('ulasan')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_pesanan')->references('id_pesanan')->on('pesanan')->cascadeOnDelete();
            $table->foreign('id_pengguna')->references('id_pengguna')->on('pengguna')->cascadeOnDelete();
            $table->foreign('id_penyedia')->references('id_pengguna')->on('pengguna')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ulasan');
    }
};
