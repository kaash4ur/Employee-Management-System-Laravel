<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'department_id',
        'designation',
        'date_of_joining',
        'salary',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function attendances()
{
    return $this->hasMany(Attendance::class);
}
}