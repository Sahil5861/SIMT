<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FAQ extends Model
{
    protected $table = "faq";

    protected $fillable = [
        'page_name',
        'question',
        'answer',
        'status'
    ];

    public function page()
    {
        return $this->belongsTo(WebPages::class, 'page_name', 'page_key');
    }
}
