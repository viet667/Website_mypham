<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'order_id',
        'rating', 'comment', 'is_approved',
    ];

    protected $casts = ['is_approved' => 'boolean'];

    public function user()    { return $this->belongsTo(User::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function order()   { return $this->belongsTo(Order::class); }

    // Tự duyệt ngay khi tạo (không cần admin duyệt)
    protected static function booted()
    {
        static::creating(function ($review) {
            if (!isset($review->is_approved)) {
                $review->is_approved = true;
            }
        });
    }

    // Người dùng đã đánh giá sản phẩm này chưa (1 lần / 1 acc / 1 sản phẩm)
    public static function existsForUser(int $userId, int $productId): bool
    {
        return static::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();
    }
}
