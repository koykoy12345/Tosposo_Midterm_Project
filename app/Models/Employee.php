<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'position',
        'salary',
        'department_id',
    ];

    /**
     * An Employee belongs to a Department. (Inverse of One-to-Many)
     */
    public function department()
    {
        return $this->belongsTo(Department::class)->withDefault([
            'name' => 'N/A' // Ensures a department name is displayed even if null
        ]);
    }
}