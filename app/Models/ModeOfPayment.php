<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModeOfPayment extends Model
{
    /** @use HasFactory<\Database\Factories\ModeOfPaymentFactory> */
    use HasFactory;

    public function salesOrders(): HasMany
    {
        return $this->hasMany(SalesOrder::class);
    }
}
