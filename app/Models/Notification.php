<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'is_read',
        'booking_id',
        'instant_request_id',
    ];

    public function requestUrl(): ?string
    {
        return match (true) {
            $this->booking_id !== null => route('customer.bookings.show', $this->booking_id),
            $this->instant_request_id !== null => route('instant.search', $this->instant_request_id),
            default => null,
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
