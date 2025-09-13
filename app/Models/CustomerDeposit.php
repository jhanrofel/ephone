<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerDeposit extends Model
{
    /** @use HasFactory<\Database\Factories\CustomerDepositFactory> */
    use HasFactory;

    protected $fillable = [
        'company_id',
        'branch_id',
        'control_no',
        'receipt_no',
        'transaction_date',
        'customer_id',
        'model_file_id',
        'address',
        'amount',
        'remarks',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function modelFile(): BelongsTo
    {
        return $this->belongsTo(ModelFile::class);
    }
}
