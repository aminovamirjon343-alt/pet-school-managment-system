<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = [
        'school_id',
        'name',
        'teacher_id',
        'year',
        'create_at',
        'update_at'
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
