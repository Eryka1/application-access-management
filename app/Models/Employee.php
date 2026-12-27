<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;
    
    // enable mass assigment
    protected $fillable = 
    [
        'name',
        'email',
        'department',
        'phone',
        'employment_date'
    ];

    // One employee can have MANY access assignments
    public function accessAssignments()
    {
        return $this->hasMany(AccessAssignment::class);
    }

}
