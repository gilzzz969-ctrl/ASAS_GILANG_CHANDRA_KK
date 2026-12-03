<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->string('nip', 30);
            $table->string('nama_guru', 120);
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->unsignedBigInteger('id_mapel');
            $table->string('foto_guru')->nullable();

            $table->foreign('id_mapel')
                ->references('id_mapel')
                ->on('tbl_mapel')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_guru');
    }
};