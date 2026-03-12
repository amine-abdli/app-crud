<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static Category create(array $attributes = [])
 */
class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'description',
    ];
}
