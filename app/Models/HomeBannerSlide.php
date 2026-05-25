<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeBannerSlide extends Model
{
    protected $table = 'home_banner_slides';

    protected $fillable = [
        'media_type',
        'media_path',
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'order_number',
        'is_active',
    ];
}
