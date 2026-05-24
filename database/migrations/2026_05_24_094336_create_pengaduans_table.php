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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('masyarakat_id');
            $table->foreign('masyarakat_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreignId('kategory_id')->constrained('kategory_pengaduans')->onDelete('cascade');
            $table->date('tgl_pengaduan');
            $table->text('isi_laporan');
            $table->text('foto');
            $table->enum('status', ['new', 'proses', 'selesai','ditolak'])->default('new');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
