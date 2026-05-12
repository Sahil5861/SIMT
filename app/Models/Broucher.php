<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Broucher extends Model
{
    protected $table = 'brochures';
    protected $fillable = ['name', 'publish_date', 'pdf_path'];
}
