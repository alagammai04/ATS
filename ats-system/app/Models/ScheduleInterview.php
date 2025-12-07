<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScheduleInterview extends Model
{
    protected $table = 'ats_interviews'; 

    protected $fillable = [
        'candidate_id',
        'config_id',
        'interview_date',
        'status',
        'feedback',
        'result',
    ];

    public function round()
    {
        return $this->belongsTo(Interview::class, 'config_id');
    }
}
