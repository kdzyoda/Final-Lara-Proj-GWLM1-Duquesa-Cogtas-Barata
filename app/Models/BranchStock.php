<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BranchStock extends Model
{
    use HasFactory;

    public const STATUSES = [
        'in' => 'In stock',
        'low' => 'Low stock',
        'out' => 'Out of stock',
    ];

    protected $fillable = [
        'branch_id',
        'product_id',
        'quantity',
        'reorder_level',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'reorder_level' => 'decimal:2',
        ];
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->whereHas('branch', function (Builder $branches) use ($user) {
            $branches->where('org_type', 'branch');
            if (! $user->isAdmin()) {
                $branches->whereKey($user->branch_id)->where('is_active', true);
            }
        });
    }

    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        return match ($status) {
            'out' => $query->where('quantity', '<=', 0),
            'low' => $query->where('quantity', '>', 0)->whereColumn('quantity', '<=', 'reorder_level'),
            'in' => $query->whereColumn('quantity', '>', 'reorder_level'),
        };
    }

    public function stockStatus(): string
    {
        if ($this->quantity <= 0) {
            return 'out';
        }

        return $this->quantity <= $this->reorder_level ? 'low' : 'in';
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'branch_id');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
