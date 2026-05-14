<?php

namespace App\Support;

use Illuminate\Contracts\Support\Arrayable;

/**
 * Immutable value object holding the result of a pricing-engine calculation.
 * Keeps both the final price and the step-by-step trail so the UI can show
 * exactly which discounts applied and for how much.
 */
class PriceBreakdown implements Arrayable
{
    /**
     * @param  array<int, array{label: string, type: string, amount_pence: int}>  $appliedDiscounts
     */
    public function __construct(
        public readonly int $basePence,
        public readonly int $finalPence,
        public readonly array $appliedDiscounts,
    ) {
    }

    public function totalSavingsPence(): int
    {
        return $this->basePence - $this->finalPence;
    }

    public function basePounds(): string
    {
        return number_format($this->basePence / 100, 2);
    }

    public function finalPounds(): string
    {
        return number_format($this->finalPence / 100, 2);
    }

    public function savingsPounds(): string
    {
        return number_format($this->totalSavingsPence() / 100, 2);
    }

    public function toArray(): array
    {
        return [
            'base_pence' => $this->basePence,
            'final_pence' => $this->finalPence,
            'savings_pence' => $this->totalSavingsPence(),
            'base_formatted' => '£'.$this->basePounds(),
            'final_formatted' => '£'.$this->finalPounds(),
            'savings_formatted' => '£'.$this->savingsPounds(),
            'applied_discounts' => $this->appliedDiscounts,
        ];
    }
}
