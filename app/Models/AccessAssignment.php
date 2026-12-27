<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessAssignment extends Model
{
    use HasFactory;
    
    // Enable mass assignment
    protected $fillable = [
        'employee_id',
        'application_id',
        'role',
        'status',
        'assigned_date',
        'expiry_date'
    ];

    // Each access assignment belongs to ONE employee
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Each access assignment belongs to ONE application
    public function application()
    {
        return $this->belongsTo(Application::class);
    }
}
