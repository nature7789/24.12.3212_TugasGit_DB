<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'event_id',
        'user_id',
        'organizer_id',
        'order_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'ticket_code',
        'amount',
        'total_price',
        'status',
        'midtrans_order_id',
        'snap_token',      // <--- TAMBAHKAN INI
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }
}