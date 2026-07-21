<?php

namespace App\Models;

use App\Traits\Multitenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PerformanceReview extends Model
{
    use HasFactory, SoftDeletes, Multitenant;

    protected $fillable = [
        'company_id',
        'employee_id',
        'reviewer_id',
        'review_cycle_id',
        'scores',
        'feedback',
        'status', // draft, submitted, reviewed
    ];

    protected $casts = [
        'scores' => 'json',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function reviewCycle()
    {
        return $this->belongsTo(ReviewCycle::class);
    }
}
