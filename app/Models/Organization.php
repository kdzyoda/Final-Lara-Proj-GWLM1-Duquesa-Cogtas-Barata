<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'org_type',
        'code',
        'name',
        'contact_person',
        'phone',
        'email',
        'address',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function scopeSuppliers(Builder $query): Builder
    {
        return $query->where('org_type', 'supplier');
    }

    public function scopeActiveSuppliers(Builder $query): Builder
    {
        return $query->suppliers()->where('is_active', true);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'branch_id');
    }

    public function branchStocks(): HasMany
    {
        return $this->hasMany(BranchStock::class, 'branch_id');
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(Shift::class, 'branch_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class, 'branch_id');
    }

    public function suppliedTransactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'supplier_id');
    }
}
