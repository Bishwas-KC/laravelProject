<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $table = 'enrollments';

    protected $fillable = [
        'user_id',
        'grade_id',
        'enrolled_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'enrolled_date' => 'date',
    ];

    // Belongs to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Belongs to Grade
    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }
}