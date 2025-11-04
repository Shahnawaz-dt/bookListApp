<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'genre_id', // Add genre_id here
    ];

    public function genre()
    {
        // A Book belongs to a Genre
        return $this->belongsTo(Genre::class);
    }
}