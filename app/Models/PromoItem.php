<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoItem extends Model
{
    protected $fillable = [
        'promo_id', 'category', 'old_price', 'new_price',
        'badge_text', 'discount_label', 'short_desc', 'type', 'pricing_details'
    ];

    protected $casts = [
        'pricing_details' => 'array', // Memudahkan manipulasi data harga ganda
    ];

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }
}
