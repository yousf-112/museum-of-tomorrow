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
        'exhibit_type',
    ];
}
