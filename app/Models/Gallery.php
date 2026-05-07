<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image',
        'type',
        'order',
        'is_active'
    ];

    /**
     * Scope untuk mengambil galeri yang aktif dan urut
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order', 'asc');
    }

    /**
     * Helper untuk mendapatkan class CSS Bento Grid berdasarkan tipe
     */
    public function getGridClassAttribute()
    {
        return match ($this->type) {
            'large' => 'item-large',
            'wide'  => 'item-wide',
            default => '',
        };
    }
}
