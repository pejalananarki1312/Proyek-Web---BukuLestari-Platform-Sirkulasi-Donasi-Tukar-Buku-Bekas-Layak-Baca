<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            // 1 permintaan hanya boleh punya 1 bukti serah terima (unique)
            $table->foreignId('book_request_id')->unique()->constrained('book_requests')->cascadeOnDelete();

            $table->string('method')->default('ambil_langsung'); // ambil_langsung, kirim
            $table->date('completed_at');
            $table->unsignedInteger('cost_saved')->default(0);        // Nilai rupiah dihemat
            $table->unsignedInteger('paper_saved_grams')->default(0); // Berat kertas terselamatkan (gram)
            $table->text('recipient_review')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handovers');
    }
};