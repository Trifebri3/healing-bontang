<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'image',
        'excerpt',
        'content',
        'read_time',
        'published_at',
        'meta_json'
    ];

    /**
     * Casting atribut ke tipe data tertentu
     */
    protected $casts = [
        'published_at' => 'date',
        'meta_json' => 'json',
        'read_time' => 'integer'
    ];

    /**
     * Otomatis membuat slug saat judul diinput jika slug kosong
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }
}
