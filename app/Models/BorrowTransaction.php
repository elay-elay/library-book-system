<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowTransaction extends Model
{
    protected $fillable = [
        'student_id',
        'book_id',
        'processed_by',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
        'remarks',
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_date' => 'date',
        'returned_at' => 'datetime',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}