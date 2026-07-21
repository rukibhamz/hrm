<?php

namespace App\Models;

use App\Traits\Multitenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Goal extends Model
{
    use HasFactory, SoftDeletes, Multitenant;

    protected $fillable = [
        'company_id',
        'employee_id',
        'title',
        'description',
        'target_date',
        'status', // pending, in_progress, completed, cancelled
        'progress_percentage',
    ];

    protected $casts = [
        'target_date' => 'date',
        'progress_percentage' => 'integer',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
