<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'region',
        'city',
        'address',
        'director_name',
        'phone',
        'create_at',
        'update_at'
    ];
    public function students()
    {
        return $this->hasMany(Student::class);
    }
}
