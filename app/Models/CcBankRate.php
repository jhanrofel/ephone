<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CcBankRate extends Model
{
    /** @use HasFactory<\Database\Factories\CcBankRateFactory> */
    use HasFactory;

    public function ccBank(): BelongsTo
    {
        return $this->belongsTo(CcBank::class);
    }

    public function ccTerm(): BelongsTo
    {
        return $this->belongsTo(CcTerm::class);
    }
}
