<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
   
    protected $table = 'user_table_Description'; 

       protected $fillable = [
        'firstName',
        'lastName',
        'email',
        'gender',
        'userName',
        'password',
    ];

    
    protected $hidden = ['password'];

    // Add inside User.php
public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

public function grades()
{
    return $this->hasManyThrough(Grade::class, Enrollment::class, 'user_id', 'id', 'id', 'grade_id');
}

public function isEnrolledIn(int $gradeId): bool
{
    return $this->enrollments()
                ->where('grade_id', $gradeId)
                ->where('status', 'active')
                ->exists();
}
}

