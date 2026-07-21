<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    use HasFactory, \App\Traits\Multitenant;

    protected $fillable = [
        'company_id',
        'name',
        'start_time',
        'end_time',
        'late_mark_after_minutes',
    ];
}
