<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    protected $table = 'grades';

    protected $fillable = [
        'name',
        'section',
        'description',
        'capacity',
        'status',
    ];

    // Grade has many enrollments
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // Grade has many users through enrollments
    public function users()
    {
        return $this->hasManyThrough(User::class, Enrollment::class, 'grade_id', 'id', 'id', 'user_id');
    }

    // Count enrolled users
    public function enrolledCount(): int
    {
        return $this->enrollments()->where('status', 'active')->count();
    }
}
