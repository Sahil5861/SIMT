<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionApply extends Model
{
    protected $table = 'admission_apply';
    protected $fillable = ['username', 'email', 'program', 'mobile_number', 'state', 'city', 'discipline', 'specialization', 'schedule_call', 'consent', 'academic_docs', 'exam_score', 'id_proof', 'photo', 'signature', 'type', 'approve_for_contact', 'payment_status','transaction_id', 'qualification', 'message'];

}
