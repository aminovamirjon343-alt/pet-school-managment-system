<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'school_id',
        'first_name',
        'last_name',
        'subject',
        'phone',
        'experience',
    ];
    public function subjects()
    {
        return $this->belongsTo(Subject::class);
    }
}
