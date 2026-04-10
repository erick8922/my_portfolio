<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description', 
        'thumbnail',
        'tags',
        'project_url',
        'github_url',
    ];
}
