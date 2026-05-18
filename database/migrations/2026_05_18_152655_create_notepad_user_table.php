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
    // 1. Buat tabel perantara untuk hak akses kolaborasi
    Schema::create('notepad_user', function (Blueprint $table) {
        $table->id();
        $table->foreignId('notepad_id')->constrained()->onDelete('cascade');
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->timestamps();
    });

    // 2. Tambahkan kolom kode undangan di tabel notepads utama jika belum ada
    Schema::table('notepads', function (Blueprint $table) {
        if (!Schema::hasColumn('notepads', 'invitation_code')) {
            $table->string('invitation_code', 6)->nullable()->unique()->after('share_token');
        }
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('notepad_user');
        Schema::table('notepads', function (Blueprint $table) {
            $table->dropColumn('invitation_code');
        });
    }
};
