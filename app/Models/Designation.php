<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Multitenant;

class Designation extends Model
{
    use Multitenant, SoftDeletes, \Illuminate\Database\Eloquent\Factories\HasFactory;

    protected $fillable = ['company_id', 'department_id', 'name'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
