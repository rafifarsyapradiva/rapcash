<?php

namespace App\Models;

use App\Enums\TransactionType;
use Database\Factories\TransactionFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    /** @use HasFactory<TransactionFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'wallet_id',
        'target_wallet_id',
        'category_id',
        'type',
        'amount',
        'transaction_date',
        'note',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    /**
     * Get the user that recorded the transaction.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the primary or source wallet for the transaction.
     */
    public function wallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'wallet_id');
    }

    /**
     * Get the destination wallet for transfer transactions.
     */
    public function targetWallet(): BelongsTo
    {
        return $this->belongsTo(Wallet::class, 'target_wallet_id');
    }

    /**
     * Get the category associated with the transaction.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope transactions by normalized filter parameters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (($filters['search'] ?? '') !== '') {
            $escaped = addcslashes((string) $filters['search'], '%_\\');
            $query->where('note', 'like', "%{$escaped}%");
        }

        if (($filters['type'] ?? 'all') !== 'all') {
            $query->where('type', $filters['type']);
        }

        if (($filters['wallet_id'] ?? null) !== null) {
            $walletId = (int) $filters['wallet_id'];
            $query->where(function (Builder $subQuery) use ($walletId): void {
                $subQuery->where('wallet_id', $walletId)
                    ->orWhere('target_wallet_id', $walletId);
            });
        }

        if (($filters['category_id'] ?? null) !== null) {
            $query->where('category_id', (int) $filters['category_id']);
        }

        if (($filters['resolved_from'] ?? null) !== null) {
            $query->whereDate('transaction_date', '>=', $filters['resolved_from']);
        }

        if (($filters['resolved_to'] ?? null) !== null) {
            $query->whereDate('transaction_date', '<=', $filters['resolved_to']);
        }

        return $query;
    }

    /**
     * Scope transactions ordered chronologically from newest to oldest.
     */
    public function scopeOrderedForLedger(Builder $query): Builder
    {
        return $query->orderByDesc('transaction_date')->orderByDesc('id');
    }
}
