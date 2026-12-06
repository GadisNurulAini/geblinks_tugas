<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'category', 'price', 'summary',
        'description', 'features', 'emoji', 'color', 'tokopedia_url',
    ];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'price'    => 'integer',
        ];
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp' . number_format($this->price, 0, ',', '.');
    }

    public function getBgAttribute(): string
    {
        return $this->color === 'pink' ? '#fde3ee' : '#dfeacb';
    }

    public function getTokopediaLinkAttribute(): string
    {
        return $this->tokopedia_url ?: config('company.tokopedia');
    }


    public function getImageUrlAttribute(): ?string
    {
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
            $path = "images/products/{$this->slug}.{$ext}";

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }
}
