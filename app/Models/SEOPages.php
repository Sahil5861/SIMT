<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SEOPages extends Model
{
    protected $table = "s_e_o_pages";

    protected $fillable = [
        'page_name',
        'meta_title',
        'meta_keywords',
        'meta_desc',
        'page_script',
        'seo_title',
        'seo_content',
        'status'
    ];

    public function page()
    {
        return $this->belongsTo(WebPages::class, 'page_name', 'page_key');
    }
}
