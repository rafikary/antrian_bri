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
        Schema::create('antrians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabang_id');
            $table->foreignId('tujuan')->nullable();
            $table->integer('nomor');
            $table->enum('jenis_antrian',['cs','teller']); // menunggu , selesai ,batal
            $table->enum('status',['menunggu','selesai','batal'])->nullable(); // menunggu , selesai ,batal
            $table->boolean('is_recall')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('antrians');
    }
};
