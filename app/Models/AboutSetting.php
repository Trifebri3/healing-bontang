<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSetting extends Model
{
    protected $fillable = [
        'founder_name',
        'heading',
        'opening_story',
        'quote',
        'mission_text',
        'image_path',
    ];
}
