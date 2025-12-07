<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
        protected $table = 'ats_jobs';   // 👈 important

        protected $fillable = [
        'job_title',
        'job_description',
        'skills_required',
        'experience',
        'qualification',
        'roles_responsibilities',
        'status',
    ];

}
