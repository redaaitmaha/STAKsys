<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use BelongsToUser;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_SENT = 'sent';

    public const STATUS_PARTIAL = 'partial';

    public const STATUS_PAID = 'paid';

    public const STATUS_WRITTEN_OFF = 'written_off';

    public const STATUS_DISPUTED = 'disputed';

    /**
     * Invoices are addressed by their generated number (INV-00042) rather
     * than the primary key, so no URL or email ever exposes a row ID.
     */
    public function getRouteKeyName(): string
    {
        return 'number';
    }

    /**
     * Invoice numbers are unique *per agency* — every account starts again at
     * INV-00001 — so the number alone does not identify a row globally. Resolve
     * it against the viewer: a signed-in client only ever matches their own
     * invoices, and staff stay inside their account's owner scope.
     */
    public function resolveRouteBinding($value, $field = null): ?self
    {
        // Decide by route, never by "is a client signed in": a staff and a
        // client session can legitimately be open in the same browser, and
        // each must keep seeing its own records.
        $client = request()->routeIs('portal.*') ? auth('client')->user() : null;

        return $this->newQuery()
            ->when($client, fn (Builder $query) => $query
                ->withoutGlobalScope('owner')
                ->where('client_id', $client->id))
            ->where($field ?? $this->getRouteKeyName(), $value)
            ->first();
    }

    /**
     * Statuses that are never overwritten by the automatic payment-sum logic.
     */
    public const MANUAL_STATUSES = [
        self::STATUS_WRITTEN_OFF,
        self::STATUS_DISPUTED,
    ];

    protected $fillable = [
        'user_id', 'client_id', 'number', 'description', 'status', 'issue_date', 'due_date', 'amount',
        'discount', 'tax_rate', 'tax_exempt', 'currency', 'payment_terms', 'sent_at',
        'last_reminded_at', 'payment_method', 'payment_details', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'discount' => 'decimal:2',
            'issue_date' => 'date',
            'due_date' => 'date',
            'tax_rate' => 'decimal:2',
            'tax_exempt' => 'boolean',
            'sent_at' => 'datetime',
            'last_reminded_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class)->orderBy('sort_order');
    }

    /**
     * Sum of all line totals (quantity × unit price), or the legacy
     * single amount when no items exist yet.
     */
    public function subtotal(): float
    {
        if ($this->items()->exists()) {
            return round((float) $this->items()->get()->sum(fn ($item) => $item->total()), 2);
        }

        return (float) $this->amount;
    }

    /**
     * Discount amount applied to the invoice.
     */
    public function discountAmount(): float
    {
        return min((float) $this->discount, $this->subtotal());
    }

    /**
     * Tax amount = (subtotal − discount) × tax rate, zero when tax exempt.
     */
    public function taxAmount(): float
    {
        if ($this->tax_exempt) {
            return 0.0;
        }

        return round(($this->subtotal() - $this->discountAmount()) * ((float) $this->tax_rate / 100), 2);
    }

    /**
     * Total payable = subtotal − discount + tax. This is what `amount`
     * stores so payment-sum status logic keeps working unchanged.
     */
    public function total(): float
    {
        return round($this->subtotal() - $this->discountAmount() + $this->taxAmount(), 2);
    }

    /**
     * Per-invoice currency override; falls back to the account currency.
     */
    public function getCurrencyCodeAttribute(): string
    {
        // Derived from the owning agency rather than the current auth user:
        // in the portal the authenticated user is the client, which has no
        // currency of its own.
        $agencyCurrency = $this->user?->currencyCode()
            ?? $this->client?->staff?->currencyCode()
            ?? 'MAD';

        return strtoupper($this->currency ?: $agencyCurrency);
    }

    /**
     * Recompute the stored amount from the current line items and tax
     * so payment/status logic stays consistent.
     */
    public function recalculate(): void
    {
        $this->update(['amount' => $this->total()]);
    }

    public function paidAmount(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function balance(): float
    {
        return (float) $this->amount - $this->paidAmount();
    }

    /**
     * True when the due date is in the past and the invoice has not been
     * settled by payment, write-off, or dispute.
     */
    public function isOverdue(): bool
    {
        return $this->due_date !== null
            && $this->due_date->lt(today())
            && ! in_array($this->status, [
                self::STATUS_PAID,
                self::STATUS_WRITTEN_OFF,
                self::STATUS_DISPUTED,
            ]);
    }

    /**
     * True when the client can still settle this invoice online.
     */
    public function isPayable(): bool
    {
        return $this->balance() > 0
            && ! in_array($this->status, [
                self::STATUS_DRAFT,
                self::STATUS_WRITTEN_OFF,
                self::STATUS_DISPUTED,
            ]);
    }

    /**
     * The status to display. "overdue" is derived and never stored.
     */
    public function displayStatus(): string
    {
        return $this->isOverdue() ? 'overdue' : $this->status;
    }

    /**
     * Recompute the status from the sum of payments. Manual statuses
     * (written_off, disputed) are never overwritten here.
     */
    public function syncStatus(): void
    {
        if (in_array($this->status, self::MANUAL_STATUSES)) {
            return;
        }

        $paid = $this->paidAmount();
        $amount = (float) $this->amount;

        if ($paid >= $amount) {
            $status = self::STATUS_PAID;
        } elseif ($paid > 0) {
            $status = self::STATUS_PARTIAL;
        } else {
            $status = in_array($this->status, [self::STATUS_PAID, self::STATUS_PARTIAL])
                ? self::STATUS_SENT
                : $this->status;
        }

        if ($this->status !== $status) {
            $this->update(['status' => $status]);
        }
    }

    /**
     * Invoices belonging to a portal client. The relation already pins
     * client_id, so the staff-owner global scope is redundant here and is
     * dropped to keep portal requests correct when a staff session also
     * happens to be open in the same browser.
     */
    public function scopeForClient(Builder $query, Client $client): Builder
    {
        return $query->withoutGlobalScope('owner')->where('client_id', $client->id);
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query
            ->whereNotNull('due_date')
            ->where('due_date', '<', today())
            ->whereNotIn('status', [
                self::STATUS_PAID,
                self::STATUS_WRITTEN_OFF,
                self::STATUS_DISPUTED,
            ]);
    }

    /**
     * Money still owed. Written-off invoices are excluded, but disputed
     * invoices stay included because the money is technically still owed.
     */
    public function scopeOutstanding(Builder $query): Builder
    {
        return $query
            ->whereNotIn('status', [
                self::STATUS_PAID,
                self::STATUS_WRITTEN_OFF,
            ])
            ->where(function (Builder $q) {
                $q->where('status', '!=', self::STATUS_DRAFT)
                    ->orWhere(function (Builder $q2) {
                        $q2->whereNotNull('due_date')->where('due_date', '<', today());
                    });
            });
    }

    public function scopeDisputed(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_DISPUTED);
    }

    /**
     * Overdue invoices that have not been chased inside the configured
     * reminder interval, so the daily command never spams a client.
     */
    public function scopeAwaitingReminder(Builder $query): Builder
    {
        $interval = max(1, (int) config('stax.invoices.reminder_interval_days', 3));

        return $query->overdue()
            ->where(function (Builder $q) use ($interval) {
                $q->whereNull('last_reminded_at')
                    ->orWhere('last_reminded_at', '<=', now()->subDays($interval));
            });
    }

    /**
     * Invoices due within the next 5 days that have not been settled,
     * written off, or disputed, and are not already overdue.
     */
    public function scopeDueSoon(Builder $query): Builder
    {
        return $query
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [today(), today()->addDays(5)])
            ->whereNotIn('status', [
                self::STATUS_PAID,
                self::STATUS_WRITTEN_OFF,
                self::STATUS_DISPUTED,
                'overdue',
            ]);
    }
}
