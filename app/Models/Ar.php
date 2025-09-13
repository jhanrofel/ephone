<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ar extends Model
{
    /** @use HasFactory<\Database\Factories\ArFactory> */
    use HasFactory;

    protected $fillable = [
        'sales_order_id',
    ];

    public function salesOrder(): BelongsTo
    {
        return $this-belongsTo(SalesOrder::class);
    }
}
