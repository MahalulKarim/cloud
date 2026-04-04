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
       Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama asli file (misal: "laporan.pdf")
            $table->string('path'); // Lokasi file di storage (misal: "uploads/abc123xyz.pdf")
            $table->string('mime_type'); // Untuk menentukan ikon (image/jpeg, application/pdf, dll)
            $table->bigInteger('size'); // Ukuran dalam bytes
            
            // Relasi ke User
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Relasi ke Folder (Boleh NULL jika file diletakkan di Root)
            $table->foreignId('folder_id')->nullable()->constrained()->onDelete('cascade');
            
            $table->softDeletes(); // Untuk fitur "Trash/Sampah"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
