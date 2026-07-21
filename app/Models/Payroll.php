<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory, \App\Traits\Multitenant;

    protected $fillable = [
        'company_id',
        'employee_id',
        'month',
        'basic_salary',
        'total_allowances',
        'total_deductions',
        'net_salary',
        'status',
        'payment_date',
        'payment_details',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'payment_details' => 'json',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
