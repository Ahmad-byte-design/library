<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;


    protected $table = 'books';

    

    protected $fillable = [
        'ISBN',
        'title',
        'price',
        'mortgage',
        'authorship_date',
        'category_id',
        'cover',
    ];


}
