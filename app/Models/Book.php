<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'quantity',
        'available_quantity',
    ];

    public function borrowTransactions()
    {
        return $this->hasMany(BorrowTransaction::class);
    }
}