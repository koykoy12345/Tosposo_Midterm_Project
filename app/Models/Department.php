<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    /**
     * A Department has many Employees. (One-to-Many Relationship)
     */
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}