<?php

namespace App\Models;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'booking_id',
        'amount',
        'payment_method',
        'status',
        'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id')->withTrashed();
    }

    // Readable number shown to users instead of the raw id, e.g. PY-2611-0007
    public function getReferenceAttribute(): string
    {
        return 'PY-' . $this->created_at?->format('ym') . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }
}
