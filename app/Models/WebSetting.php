<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebSetting extends Model
{
    protected $table = 'web_settings'; // Pastikan nama tabelnya sesuai

    protected $fillable = [
        'app_name',
        'tagline',
        'description',
        'logo_path',
        'favicon_path',
        'email',
        'phone',
        'address',
        'facebook_url',
        'instagram_url',
        'youtube_url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
