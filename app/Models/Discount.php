<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Discount extends Model
{
    use HasFactory;

    public const TYPE_PERCENTAGE = 'percentage';
    public const TYPE_FIXED = 'fixed';

    protected $fillable = ['label', 'type', 'amount', 'is_active'];

    protected $casts = [
        'amount' => 'integer',
        'is_active' => 'boolean',
    ];

    public function discountable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Applies this discount to a running pence total and returns the pence amount
     * to subtract. Never returns more than the running total — a discount cannot
     * push a price negative.
     */
    public function applyTo(int $runningPence): int
    {
        if (! $this->is_active || $runningPence <= 0) {
            return 0;
        }

        $subtract = match ($this->type) {
            self::TYPE_PERCENTAGE => intdiv($runningPence * $this->amount, 10_000),
            self::TYPE_FIXED => $this->amount,
        };

        return min($subtract, $runningPence);
    }
}
