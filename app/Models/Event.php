<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'partner_id',
        'category_id',
        'organizer_id', // <--- TAMBAHAN: Untuk Arsitektur Multi-Tenant
        'title',
        'description',
        'date',
        'location',
        'poster_path',
        'price',
        'stock'
    ];

    /**
     * The attributes that should be cast to native types.
     * (PERBAIKAN: Ini akan mengubah string tanggal menjadi objek Carbon)
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date' => 'datetime',
    ];

    /**
     * Relasi ke Partner (Model Partner)
     */
    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    /**
     * Relasi ke Category (Model Category)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke Review (Model Review)
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // ==================================================
    // TAMBAHAN MULTI-TENANT: Relasi ke Organizer
    // ==================================================
    /**
     * Relasi ke Organizer (Model Organizer)
     */
    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }
}