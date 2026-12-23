<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function color()
    {
        return $this->belongsTo(ProductColor::class, 'color_id');
    }

    public function getImageUrlAttribute()
    {
        if (empty($this->image)) {
            return asset('backend/images/no_images.png');
        }
        if (str_starts_with($this->image, '//')) {
            return 'https:' . $this->image;
        }
        if (str_starts_with($this->image, 'http://img.ltwebstatic.com')) {
            return str_replace('http://', 'https://', $this->image);
        }
        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }
        if (file_exists(public_path('uploads/products/' . $this->image))) {
            return asset('uploads/products/' . $this->image);
        }
        if (file_exists(public_path('public/uploads/products/' . $this->image))) {
            return asset('public/uploads/products/' . $this->image);
        }
        if (file_exists(base_path('uploads/products/' . $this->image))) {
            return asset('uploads/products/' . $this->image);
        }
        return asset('uploads/products/' . $this->image);
    }
}
