<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journey extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'organization',
        'location',
        'description',
        'start_date',
        'end_date',
        'employement_type',
    ];

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'journey_tag');
    }
}
