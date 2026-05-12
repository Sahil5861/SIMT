<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['blog_title', 'description', 'image', 'seo_url', 'meta_title', 'meta_keywords', 'meta_description'];
}
