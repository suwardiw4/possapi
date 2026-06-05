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
        Schema::create('master_sapis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sapi',6)->unique();
            // $table->foreignId('jenis_sapi')->nullable()->constrained('kategoris')->nullOnDelete();
            $table->integer('jenis_sapi');
            $table->string('deskripsi',500);
            $table->decimal('bobot');
            $table->integer('harga_jual');
            $table->string('foto_path',255);
            $table->enum('status',['Tersedia','Booking','Terjual','NonAktif'])->default('Tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_sapis');
    }
};
