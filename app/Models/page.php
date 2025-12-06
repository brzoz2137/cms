<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    // Dodaj te linie
    protected $fillable = [
        'title',
        'content',
        'slug', // jeśli chcesz móc też zmieniać slug w przyszłości
    ];
}