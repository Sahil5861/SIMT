<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrouchersQuery extends Model
{
    protected $table = 'brouchers_queries';
    protected $fillable = ['name', 'email', 'phone', 'course'];


}
