<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $fillable = ['enrollment_number ', 'name', 'email', 'application_id', 'phone'];

}
