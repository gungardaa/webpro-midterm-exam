<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah')->onDelete('cascade');
            $table->string('judul_tugas', 150);
            $table->text('deskripsi')->nullable();
            $table->dateTime('deadline')->nullable();
            $table->enum('status', ['belum','sedang','selesai'])->default('belum');
            $table->string('file_path')->nullable();
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
