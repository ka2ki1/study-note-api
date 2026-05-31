<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudyNote extends Model
{
    protected $fillable = [
        'title',
        'category',
        'summary',
        'content',
        'example_code',
        'memo',
        'image_data',
    ];
}
