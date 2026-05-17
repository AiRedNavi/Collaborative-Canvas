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
       Schema::create('notepad_histories', function (Blueprint $table) {
            $table->id();
            // Terhubung ke notepad mana
            $table->foreignId('notepad_id')->constrained()->onDelete('cascade');
            
            // Siapa yang mengedit saat versi ini tercipta
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            // Rekaman isi teks pada versi waktu ini
            $table->longText('content_snapshot'); 
            $table->timestamps(); // `created_at` otomatis menjadi penanda waktu versi log
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notepad_histories');
    }
};
