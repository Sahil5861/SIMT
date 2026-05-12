<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';
    protected $fillable = ['name', 'short_name', 'short_description', 'fees_amount', 'status', 'amount_in_words'];
}
