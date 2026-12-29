<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['title', 'subtitle', 'cta_label', 'link', 'image', 'theme', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public const THEMES = [
        'dark' => 'تیره',
        'blue' => 'آبی',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
