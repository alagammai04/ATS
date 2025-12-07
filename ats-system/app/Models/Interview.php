<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Interview extends Model
{
     protected $table = 'ats_cfg_interviews'; 
 protected $fillable = [
        'round_name',
        'round_type',
        'instructions'
    ];
}
