<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            // Pemilik/donatur buku (terhubung ke tabel users)
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            // Kategori buku (kategori tidak bisa dihapus kalau masih ada bukunya)
            $table->foreignId('book_category_id')->constrained('book_categories')->restrictOnDelete();

            $table->string('title');
            $table->string('author');
            $table->string('condition')->default('baik');       // sangat_baik, baik, cukup
            $table->string('type')->default('donasi');          // donasi, tukar
            $table->unsignedInteger('stock')->default(1);       // Jumlah buku (tidak boleh minus)
            $table->unsignedInteger('estimated_price')->default(0); // Estimasi harga buku baru (Rp)
            $table->unsignedInteger('weight_grams')->default(300);  // Berat buku (gram)
            $table->string('cover_image')->nullable();          // Nama/path file sampul
            $table->text('description')->nullable();
            $table->string('status')->default('tersedia');      // tersedia, habis
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};