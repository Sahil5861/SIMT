<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSeting extends Model
{
    protected $table = 'site_settings';
    protected $fillable = [
        'site_logo',
        'email',
        'marquee_text',
        'show_marqueee',
        'address'
    ];
}
