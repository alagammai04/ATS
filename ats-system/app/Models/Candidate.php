<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
        protected $table = 'ats_candidates';  

        protected $fillable = [
        'full_name',
        'email',
        'mobile_no',
        'DOB',
    'address',
    'city',
    'experience',
    'higher_education',
    'skills',
    'gender',
            'technical_independent',
            'referral_source',
    'resume',
    'status',
    ];
}
