<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SalesOrder extends Model
{
    /** @use HasFactory<\Database\Factories\SalesOrderFactory> */
    use HasFactory;

    protected $fillable = [
        'company_id',
        'branch_id',
        'control_no',
        'invoice_no',
        'invoice_date',
        'customer_id',
        'mode_of_payment_id',
        'total_amount',
        'remarks',
        'cc_terminal_id',
        'cc_bank_id',
        'cc_term_id',
        'bank_rate',
        'bank_rate_amount',
        'cwt_rate',
        'cwt_amount',
        'charge_slip_no',
        'cash_receive',
        'third_party_id',
        'tp_term_id',
        'tp_rate',
        'tp_rate_amount',
        'tp_cwt',
        'tp_cwt_amount',
        'ti_item_id',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function modeOfPayment(): BelongsTo
    {
        return $this->belongsTo(ModeOfPayment::class);
    }

    public function salesOrderItems(): HasMany
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function ar(): HasOne
    {
        return $this->hasOne(Ar::class);
    }
}
