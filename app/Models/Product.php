<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function product_variations()
    {
        return $this->hasMany(ProductVariation::class);
    }
    public function variations()
    {
        return $this->hasMany(ProductVariation::class);
    }

    public function size()
    {
        return $this->belongsTo('App\Models\ProductSize','size_id','id');
    }

    public function color()
    {
        return $this->belongsTo('App\Models\ProductColor','color_id','id');
    }

    public function product_variation()
    {
        return $this->belongsTo(ProductVariation::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class)->withDefault([
            'id' => 1,
            'name' => 'pcs',
            'related_unit' => null,
            'related_value' => 1,
        ]);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }
    public function childCategory()
    {
        return $this->belongsTo(ChildCategory::class, 'child_category_id');
    }
    public function productImages()
    {
        return $this->hasMany(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
    public function generalImages()
    {
        return $this->hasMany(ProductImage::class)->whereNull('color_id')->orderByDesc('is_primary')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
    public function colorImages()
    {
        return $this->hasMany(ProductImage::class)->whereNotNull('color_id')->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
    public function priceVariants()
    {
        return $this->hasMany(ProductPriceVariant::class)->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }
    public function getPriceRangeAttribute(): array
    {
        $variants = $this->relationLoaded('priceVariants')
            ? $this->priceVariants
            : (\Illuminate\Support\Facades\Schema::hasTable('product_price_variants') ? $this->priceVariants()->get() : collect());

        if ($variants->isNotEmpty()) {
            $prices = $variants->pluck('sale_price')->filter(fn($v) => $v !== null && $v >= 0);
            if ($prices->isNotEmpty()) {
                $min = (float) $prices->min();
                $max = (float) $prices->max();
                return [
                    'min' => $min,
                    'max' => $max,
                    'has_range' => abs($max - $min) > 0.001,
                ];
            }
        }

        $single = (float) ($this->selling_price ?? 0);
        return [
            'min' => $single,
            'max' => $single,
            'has_range' => false,
        ];
    }
    public function invoiceItems()
    {
        return $this->hasMany(InvoiceItem::class);
    }
    public function purchaseItems()
    {
        return $this->hasMany(PurchaseItem::class);
    }
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function warranty()
    {
        return $this->belongsTo(Warranty::class, 'warranty_id');
    }

    public function racks()
    {
        return $this->belongsToMany(Rack::class, 'product_rack', 'product_id', 'rack_id');
    }

    public function hasTransactions()
    {
        return \App\Models\PurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\InvoiceItem::where('product_id', $this->id)->exists() ||
               \App\Models\TransferItem::where('product_id', $this->id)->exists() ||
               \App\Models\AdjustStockItem::where('product_id', $this->id)->exists() ||
               \App\Models\ReturnPurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\ReturnItem::where('product_id', $this->id)->exists() ||
               \App\Models\UsedPurchaseItem::where('product_id', $this->id)->exists() ||
               \App\Models\UsedItem::where('product_id', $this->id)->exists() ||
               \App\Models\DamageItem::where('product_id', $this->id)->exists();
    }

    public function getImageUrlAttribute()
    {
        if (!empty($this->images)) {
            if (str_starts_with($this->images, '//')) {
                return 'https:' . $this->images;
            }
            if (str_starts_with($this->images, 'http://img.ltwebstatic.com')) {
                return str_replace('http://', 'https://', $this->images);
            }
            if (str_starts_with($this->images, 'https://') || str_starts_with($this->images, 'http://')) {
                return $this->images;
            }
            if (file_exists(public_path('uploads/products/' . $this->images))) {
                return asset('uploads/products/' . $this->images);
            }
            if (file_exists(public_path('public/uploads/products/' . $this->images))) {
                return asset('public/uploads/products/' . $this->images);
            }
            if (file_exists(base_path('uploads/products/' . $this->images))) {
                return asset('uploads/products/' . $this->images);
            }
            return asset('uploads/products/' . $this->images);
        }

        $firstImg = $this->relationLoaded('productImages')
            ? $this->productImages->first()
            : $this->productImages()->first();
        if ($firstImg) {
            return $firstImg->image_url;
        }

        return 'https://img.ltwebstatic.com/images3_pi/2025/03/20/82/1742462671a1240a0a25a837d2e0819b6910605858_thumbnail_405x552.jpg';
    }

    public function getGalleryImagesAttribute()
    {
        $urls = [];
        if (!empty($this->images)) {
            $urls[] = $this->image_url;
        }
        $images = $this->relationLoaded('productImages')
            ? $this->productImages
            : $this->productImages()->get();

        foreach ($images as $img) {
            $url = $img->image_url;
            if (!in_array($url, $urls, true)) {
                $urls[] = $url;
            }
        }

        if (empty($urls)) {
            $urls[] = $this->image_url;
        }

        return $urls;
    }

    public function scopeSuperDeals($query)
    {
        return $query->where('section', 'super_deals');
    }

    public function scopeTrends($query)
    {
        return $query->where('section', 'trends');
    }

    public function scopeFeatured($query)
    {
        return $query->where('section', 'featured');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeWebsiteVisible($query)
    {
        return $query->where('status', 1)->where('show_on_website', 1);
    }
}
