<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // 4 role sistem — dipakai bersama oleh middleware, controller Web & Api.
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_KASIR = 'kasir';
    public const ROLE_DAPUR = 'dapur';
    public const ROLE_OWNER = 'owner';

    public const ROLES = [
        self::ROLE_CUSTOMER,
        self::ROLE_KASIR,
        self::ROLE_DAPUR,
        self::ROLE_OWNER,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'is_active',
        'cafe_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function isKasir(): bool
    {
        return $this->role === self::ROLE_KASIR;
    }

    public function isDapur(): bool
    {
        return $this->role === self::ROLE_DAPUR;
    }

    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    /**
     * Cafe tempat staf (kasir/dapur) bertugas.
     */
    public function cafe()
    {
        return $this->belongsTo(Cafe::class);
    }

    /**
     * Cafe yang dimiliki user ber-role owner.
     */
    public function ownedCafes()
    {
        return $this->hasMany(Cafe::class, 'owner_id');
    }

    /**
     * ID cafe yang boleh diakses user ini (dasar isolasi data multi-tenant).
     *  - owner       : cafe yang dimilikinya
     *  - kasir/dapur : cafe tempat bertugas
     *  - lainnya     : tidak ada
     *
     * @return int[]
     */
    public function accessibleCafeIds(): array
    {
        return match ($this->role) {
            self::ROLE_OWNER => $this->ownedCafes()->pluck('id')->all(),
            self::ROLE_KASIR, self::ROLE_DAPUR => $this->cafe_id ? [(int) $this->cafe_id] : [],
            default => [],
        };
    }

    public function canAccessCafe(int $cafeId): bool
    {
        return in_array($cafeId, $this->accessibleCafeIds(), true);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
