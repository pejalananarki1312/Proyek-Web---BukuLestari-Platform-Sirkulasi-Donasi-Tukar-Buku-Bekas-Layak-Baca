<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_code')->unique(); // Kode unik, misal: REQ-202612-001
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            // User yang meminta buku (terhubung ke tabel users)
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();

            $table->unsignedInteger('quantity')->default(1);
            $table->text('notes')->nullable();
            $table->string('status')->default('menunggu'); // menunggu, disetujui, ditolak, selesai
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_requests');
    }
};