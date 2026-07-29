<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * (Atribut yang boleh diisi secara massal)
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'role',
        'organizer_id', // <--- TAMBAHAN: Untuk menyimpan ID Tenant/Organizer
    ];

    /**
     * The attributes that should be hidden for serialization.
     * (Atribut yang akan disembunyikan saat diubah jadi JSON)
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     * (Mengatur tipe data untuk field tertentu)
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ==================================================
    // TAMBAHAN: Relasi ke Organizer (Arsitektur Multi-Tenant)
    // ==================================================
    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }
}