<?php

namespace App\Models;

use App\Traits\Multitenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReviewCycle extends Model
{
    use HasFactory, SoftDeletes, Multitenant;

    protected $fillable = [
        'company_id',
        'name',
        'start_date',
        'end_date',
        'status', // active, completed, archived
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function reviews()
    {
        return $this->hasMany(PerformanceReview::class);
    }
}
