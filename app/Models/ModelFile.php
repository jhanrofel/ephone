<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ModelFile extends Model
{
    /** @use HasFactory<\Database\Factories\ModelFileFactory> */
    use HasFactory;

    protected $fillable = [
        'description',
    ];

    public function customerDeposit(): HasMany
    {
        return $this->hasMany(CustomerDeposit::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function salesOrderItems(): BelongsTo
    {
        return $this->hasMany(SaleOrderItem::class);
    }
}
