<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'school_id', 'title', 'content', 'image', 'published_at'
    ];
    protected $dates = ['published_at'];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
