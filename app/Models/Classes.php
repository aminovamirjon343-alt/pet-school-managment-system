<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'teacher_id',
        'year',
    ];


    public function school()
    {
        return $this->belongsTo(School::class);
    }


    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
