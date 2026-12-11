<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{   
    use HasFactory;
    protected $fillable = [
        'employee_code',
        'first_name',
        'last_name',
        'email',
        'phone',
        'gender',
        'designation',
        'department_id',
        'joining_date',
        'profile_image',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function employmentHistories(): HasMany
{
    return $this->hasMany(EmploymentHistory::class);
}


}