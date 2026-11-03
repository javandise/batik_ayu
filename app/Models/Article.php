<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'title',
    'category',
    'excerpt',
    'body',
    'author',
    'author_role',
    'image',
    'read_minutes',
    'featured',
    'published_at',
])]
#[RouteKey('slug')]
final class Article extends Model
{
    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
