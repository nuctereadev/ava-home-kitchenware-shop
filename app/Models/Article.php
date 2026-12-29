<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title', 'tag', 'date_label', 'excerpt', 'body', 'image', 'read_time',
        'is_quick_link', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'is_quick_link' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }
}
