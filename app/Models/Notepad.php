<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notepad extends Model
{
    protected $fillable = ['user_id', 'title', 'content', 'share_token'];

    // Mengetahui siapa pemilik notepad ini
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Mengambil semua riwayat perubahan dari notepad ini (Urutkan dari yang terbaru)
    public function histories()
    {
        return $this->hasMany(NotepadHistory::class)->latest();
    }
}