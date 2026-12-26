<?php

namespace App\Models;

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
