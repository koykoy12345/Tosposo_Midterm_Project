<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'position',
        'salary',
        'department_id',
        'photo',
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