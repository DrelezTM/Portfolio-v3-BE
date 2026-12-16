<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    public function journeys()
    {
        return $this->belongsToMany(Journey::class, 'journey_tag');
    }

    public function projects()
    {
        return $this->belongsToMany(Project::class, 'project_tag');
    }
}

