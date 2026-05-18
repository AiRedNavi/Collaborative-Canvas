<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Illuminate\Support\Str;

class Notepad extends Model
{
    // Tambahkan 'invitation_code' ke dalam array $fillable di bawah ini
    protected $fillable = ['user_id', 'title', 'content', 'share_token', 'invitation_code'];

    // Relasi Banyak ke Banyak untuk User Kolaborator (Akun ke-2, ke-3, dst)
    public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    // Mengetahui siapa pemilik asli notepad ini
    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Mengambil semua riwayat perubahan dari notepad ini (Urutkan dari yang terbaru)
    public function histories()
    {
        return $this->hasMany(NotepadHistory::class)->latest();
    }

    // Fungsi otomatis untuk generate kode 6 digit unik saat notepad dibuat
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($notepad) {
            do {
                $code = strtoupper(Str::random(6));
            } while (static::where('invitation_code', $code)->exists());
            
            $notepad->invitation_code = $code;
        });
    }
}