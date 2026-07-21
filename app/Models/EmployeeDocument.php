<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDocument extends Model
{
    use HasFactory, \App\Traits\Multitenant;

    protected $fillable = [
        'company_id',
        'employee_id',
        'title',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
