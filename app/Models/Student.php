<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'student_number',
        'name',
        'course',
        'year_section',
        'email',
    ];

    public function borrowTransactions()
    {
        return $this->hasMany(BorrowTransaction::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}