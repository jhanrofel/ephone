<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CcBank extends Model
{
    /** @use HasFactory<\Database\Factories\CcBankFactory> */
    use HasFactory;

    public function ccBankRates(): HasMany
    {
        return $this->hasMany(CcBankRate::class);
    }
}
