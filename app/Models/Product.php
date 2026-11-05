<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'price',
        'old_price',
        'stock_status',
        'main_image',
        'video_url',
        'is_demo',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'old_price' => 'decimal:2',
            'is_demo' => 'boolean',
            'is_active' => 'boolean',
        ];
    }
    
public function images(): HasMany
{
    return $this->hasMany(ProductImage::class)->orderBy('sort_order');
}

}
