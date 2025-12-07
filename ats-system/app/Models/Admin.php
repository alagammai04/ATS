<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'ats_admins'; // ✅ custom table

    protected $fillable = [
        'name',
        'email',
        'password',
    ];
}
