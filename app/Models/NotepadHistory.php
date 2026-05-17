<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotepadHistory extends Model
{
    protected $fillable = ['notepad_id', 'user_id', 'content_snapshot'];

    // Mengetahui versi ini milik notepad yang mana
    public function notepad()
    {
        return $this->belongsTo(Notepad::class);
    }

    // Mengetahui siapa yang mengedit teks di versi ini
    public function editor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}