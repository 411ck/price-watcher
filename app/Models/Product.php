<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\PriceHistory;

#[
    Fillable(
        "url",
        "name",
        "current_price",
        "currency",
        "in_stock",
        "last_checked_at",
    ),
]
class Product extends Model
{
    public function priceHistory(): HasMany
    {
        return $this->hasMany(PriceHistory::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, "user_products")->withPivot(
            "target_price",
            "last_notified_at",
            "is_active",
        );
    }
}
