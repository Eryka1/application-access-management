<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;
       
    // mass assignment
    protected $fillable = [
        'name',
        'description',
        'category',
        'version',
        'is_active'
    ];

    // One application can have MANY access assignments
    public function accessAssignments()
    {
        return $this->hasMany(AccessAssignment::class);
    }
}

