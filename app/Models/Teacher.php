<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
//        'user_id',
        'school_id',
        'first_name',
        'last_name',
        'subject_id',
        'phone',
        'experience',
        'create_at',
        'update_at'
    ];
    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
