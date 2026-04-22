<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SwapRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_id', 'owner_id', 'requested_product_id',
        'offered_product_id', 'status', 'message', 'admin_note', 'approved_at',
    ];

    protected $casts = ['approved_at' => 'datetime'];

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function requestedProduct()
    {
        return $this->belongsTo(Product::class, 'requested_product_id');
    }

    public function offeredProduct()
    {
        return $this->belongsTo(Product::class, 'offered_product_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'   => 'warning',
            'approved'  => 'success',
            'rejected'  => 'danger',
            'completed' => 'info',
            'cancelled' => 'secondary',
            default     => 'secondary',
        };
    }
}
