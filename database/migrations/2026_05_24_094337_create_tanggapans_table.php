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
        if (Schema::hasTable('tanggapans')) {
            Schema::table('tanggapans', function (Blueprint $table) {
                $table->string('user_id')->change();
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
                $table->foreign('pengaduan_id')->references('id')->on('pengaduans')->onDelete('cascade');
            });

            return;
        }

        Schema::create('tanggapans', function (Blueprint $table) {
            $table->id();
            $table->string('user_id');
            $table->foreignId('pengaduan_id')->constrained('pengaduans')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->date('tgl_tanggapan');
            $table->text('tanggapan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanggapans');
    }
};
