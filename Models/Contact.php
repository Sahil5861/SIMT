<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $table = 'contacts';
    protected $fillable = ['f_name', 'l_name', 'email', 'phone', 'otp', 'message'];
}
