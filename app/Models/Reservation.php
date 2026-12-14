<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    public const STATUS_UPCOMING = 'upcoming';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'user_id',
        'cafe_id',
        'number_of_people',
        'reservation_date',
        'reservation_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'reservation_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cafe()
    {
        return $this->belongsTo(Cafe::class);
    }

    /**
     * Waktu mulai reservasi (gabungan tanggal + jam) sebagai Carbon.
     */
    public function getStartsAtAttribute(): \Carbon\Carbon
    {
        return \Carbon\Carbon::parse(
            $this->reservation_date->format('Y-m-d') . ' ' . $this->reservation_time
        );
    }

    /**
     * Batasi query hanya ke cafe yang boleh diakses $user (isolasi multi-tenant).
     */
    public function scopeAccessibleBy($query, User $user)
    {
        return $query->whereIn('cafe_id', $user->accessibleCafeIds());
    }
}
