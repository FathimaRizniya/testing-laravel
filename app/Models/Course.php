<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_name',
        'department',
        'duration',
        'phone_number',
        'address',
    ];

    // Link course to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
