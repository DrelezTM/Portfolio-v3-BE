<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'thumbnail',
        'github',
        'github2',
        'url',
    ];

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'project_tag');
    }
}
