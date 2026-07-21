<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalaryStructure extends Model
{
    use HasFactory, \App\Traits\Multitenant;

    protected $fillable = [
        'company_id',
        'employee_id',
        'basic_salary',
        'hra',
        'allowances',
        'deductions',
        'components',
    ];

    protected $casts = [
        'components' => 'json',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Computed total salary (CTC)
    public function getTotalAttribute()
    {
        return $this->basic_salary + $this->hra + $this->allowances - $this->deductions;
    }
}
