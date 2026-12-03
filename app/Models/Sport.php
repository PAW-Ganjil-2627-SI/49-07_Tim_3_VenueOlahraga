<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sport extends Model
{
    protected $table = 'sports';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'slug',
    ];
}
