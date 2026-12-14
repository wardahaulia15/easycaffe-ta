<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cafe extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'image',
        'location',
        'description',
        'gallery',
        'opening_hours',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    protected $appends = ['jam_buka'];

    public function getJamBukaAttribute()
    {
        return $this->opening_hours;
    }

    /**
     * URL gambar siap pakai: mendukung URL eksternal (seeder) maupun
     * file yang diupload ke storage/public (fitur upload owner).
     */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http')
            ? $this->image
            : asset('storage/' . $this->image);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function promos()
    {
        return $this->hasMany(Promo::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function staff()
    {
        return $this->hasMany(User::class, 'cafe_id');
    }
}
