<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'brand', 'origin',
        'short_description', 'description', 'how_to_use', 'ingredients',
        'price', 'sale_price', 'stock', 'sold_count', 'view_count',
        'is_featured', 'is_flash_sale', 'is_active', 'flash_sale_ends_at',
    ];

    protected $casts = [
        'is_featured'        => 'boolean',
        'is_flash_sale'      => 'boolean',
        'is_active'          => 'boolean',
        'price'              => 'decimal:2',
        'sale_price'         => 'decimal:2',
        'flash_sale_ends_at' => 'datetime',
    ];

    // ── Quan hệ ──────────────────────────────

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Tất cả ảnh, sắp xếp theo sort_order
    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    // Chỉ lấy ảnh chính (thumbnail)
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    // Quan hệ nhiều-nhiều với Tag (qua bảng product_tag)
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // Tất cả đánh giá của sản phẩm (tự hiển thị, không cần duyệt)
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Tổng số đánh giá
    public function getReviewsCountAttribute()
    {
        return $this->reviews()->count();
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    // ── Accessors (thuộc tính tính toán) ─────
    // Dùng như: $product->current_price

    // Giá hiện tại (sale nếu có, không thì giá gốc)
    public function getCurrentPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    // % giảm giá
    public function getDiscountPercentAttribute()
    {
        if ($this->sale_price && $this->price > 0) {
            return round((1 - $this->sale_price / $this->price) * 100);
        }
        return 0;
    }

    // Điểm đánh giá trung bình
    public function getAverageRatingAttribute()
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    // ── Scopes ───────────────────────────────

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeFeatured($q)
    {
        return $q->where('is_featured', true);
    }

    // Flash sale còn hạn
    public function scopeFlashSale($q)
    {
        return $q->where('is_flash_sale', true)
                 ->where('flash_sale_ends_at', '>', now());
    }

    public function scopeInStock($q)
    {
        return $q->where('stock', '>', 0);
    }
}
