<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    protected $fillable = ['label', 'title', 'description', 'end_date', 'wa_link', 'is_active'];

    protected $casts = [
        'end_date' => 'datetime',
    ];

    /**
     * Relasi ke item tiket promo
     */
    public function items()
    {
        return $this->hasMany(PromoItem::class);
    }

    /**
     * Scope untuk mengambil promo yang sedang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('end_date', '>', now());
    }
}
