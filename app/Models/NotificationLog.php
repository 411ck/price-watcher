<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

#[
    Fillable(
        "user_id",
        "product_id",
        "type",
        "message",
        "sent_at",
        "delivery_status",
    ),
]
class NotificationLog extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
