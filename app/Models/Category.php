<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'cafe_id',
        'name',
        'slug',
    ];

    public function cafe()
    {
        return $this->belongsTo(Cafe::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}
