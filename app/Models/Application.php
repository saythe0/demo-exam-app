<?php

namespace App\Models;

use App\Enums\ApplicationStatusEnum;
use App\Enums\PaymentMethodEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'event_date',
        'payment_method',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'payment_method' => PaymentMethodEnum::class,
            'status' => ApplicationStatusEnum::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
