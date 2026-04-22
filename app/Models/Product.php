<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'name', 'slug', 'description',
        'price', 'stock', 'brand', 'size', 'color', 'condition',
        'type', 'status', 'featured', 'available_for_swap', 'image', 'gallery', 'views',
    ];

    protected $casts = [
        'gallery' => 'array',
        'featured' => 'boolean',
        'available_for_swap' => 'boolean',
        'price' => 'decimal:2',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('approved', true);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function scopeAvailableForSwap($query)
    {
        return $query->where('available_for_swap', true)->where('status', 'approved');
    }

    // Helpers
    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/product-placeholder.png');
    }

    public function getAverageRatingAttribute(): float
    {
        return $this->approvedReviews()->avg('rating') ?? 0;
    }

    public function getConditionLabelAttribute(): string
    {
        return match($this->condition) {
            'new' => 'Brand New',
            'like_new' => 'Like New',
            'good' => 'Good Condition',
            'fair' => 'Fair Condition',
            default => 'Unknown',
        };
    }

    public function isInWishlist(): bool
    {
        if (!auth()->check()) return false;
        return $this->wishlists()->where('user_id', auth()->id())->exists();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
