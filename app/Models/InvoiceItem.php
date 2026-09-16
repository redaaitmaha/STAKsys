<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvoiceItem extends Model
{
    protected $fillable = [
        'invoice_id', 'description', 'quantity', 'unit_price', 'sort_order',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('invoice_owner', function (Builder $query) {
            if (auth()->check()) {
                $query->whereHas('invoice', fn (Builder $q) => $q->where('invoices.user_id', auth()->id()));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'unit_price' => 'decimal:2',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Line total = quantity × unit price.
     */
    public function total(): float
    {
        return round((float) $this->quantity * (float) $this->unit_price, 2);
    }
}
