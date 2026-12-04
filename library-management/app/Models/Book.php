<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    public const CATEGORIES = [
        'Computer Science',
        'Engineering',
        'Mathematics',
        'Physics',
        'English',
        'Khmer Literature',
        'Business',
    ];

    protected $table = 'books';
    protected $primaryKey = 'book_id';
    public $timestamps = false;

    protected $fillable = [
        'isbn', 'title', 'author', 'category',
        'published_year', 'copies', 'shelf', 'status',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'book_id', 'book_id');
    }
}