<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terkait dengan model ini.
     * Secara default Laravel akan menganggap tabelnya bernama 'features',
     * namun mendefinisikannya secara eksplisit adalah praktik yang baik.
     */
    protected $table = 'features';

    /**
     * Atribut yang dapat diisi secara massal.
     * Pastikan semua kolom di migrasi masuk ke sini agar bisa diproses oleh Controller.
     */
    protected $fillable = [
        'title',
        'description',
        'icon',
        'image',
        'order',
    ];

    /**
     * Pengaturan nilai default untuk atribut tertentu.
     */
    protected $attributes = [
        'order' => 0,
    ];

    /**
     * Scope untuk mengurutkan fitur berdasarkan kolom 'order'.
     * Digunakan saat memanggil data di Controller: Feature::ordered()->get();
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc')->orderBy('created_at', 'desc');
    }
}
