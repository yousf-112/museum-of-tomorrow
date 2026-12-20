<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exhibit extends Model
{
    protected $fillable = [
        'title',
        'category',
        'summary',
        'story',
        'evolution',
        'importance',
        'image_path',
        'image_credit',
        'image_source_url',
        'image_license',
        'image_license_url',
        'exhibit_type',
        'timeline',
        'gallery',
    ];

    protected $casts = [
        'timeline' => 'array',
        'gallery' => 'array',
    ];
}
