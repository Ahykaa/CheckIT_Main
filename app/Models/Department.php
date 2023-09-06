<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'deptName',
        
    ];
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
    public function users()
    {
        return $this->hasMany(Users::class);
    }
}
