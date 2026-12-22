<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jasa', function (Blueprint $table) {
            $table->increments('id_jasa');
            $table->string('nama_jasa', 100);
            $table->string('tipe_jasa', 50);
            $table->text('deskripsi');
            $table->decimal('harga_dasar', 10, 2);
            $table->string('ilustrasi_foto', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jasa');
    }
};
