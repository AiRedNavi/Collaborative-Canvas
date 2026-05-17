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
        Schema::create('notepads', function (Blueprint $table) {
            $table->id();
            // Pemilik asli dari notepad ini
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            
            $table->string('title');
            $table->longText('content')->nullable(); // Isi teks utama
            
            // Token unik untuk link kolaborasi (misal: /notepad/share/abc123xyz)
            $table->string('share_token')->unique(); 
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notepads');
    }
};
