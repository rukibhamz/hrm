<?php

namespace App\Models;

use App\Traits\Multitenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    use HasFactory, Multitenant;

    protected $fillable = [
        'company_id',
        'key',
        'value',
        'group', // general, appearance, email, etc.
    ];

    protected $casts = [
        'value' => 'json',
    ];
}
