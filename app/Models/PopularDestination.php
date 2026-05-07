<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PopularDestination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'image',
        'description',
        'order',
        'is_active',
    ];

    /**
     * Scope untuk mengambil destinasi yang aktif dan urut
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }

    /**
     * Boot function untuk generate slug otomatis saat simpan data
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($destination) {
            $destination->slug = Str::slug($destination->name);
        });
    }
}
