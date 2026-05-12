<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissinApplyOtp extends Model
{
    protected $table = 'apply_otp';
    protected $fillable = ['entry_id', 'otp', 'otp_expires_at'];
}
