<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'school_id',
        'class_id',
        'first_name',
        'last_name',
        'birth_date',
        'gender',
        'address',
        'phone',
        'create_at',
        'update_at'
    ];


    public function school()
    {
        return $this->belongsTo(School::class);
    }
    public function class()
    {
        return $this->belongsTo(Classes::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
