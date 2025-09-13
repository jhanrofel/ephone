<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CcTerm extends Model
{
    /** @use HasFactory<\Database\Factories\CcTermFactory> */
    use HasFactory;

    public function ccBankRates(): HasMany
    {
        return $this->hasMany(CcBankRate::class);
    }

    public function tpRates(): HasMany
    {
        return $this->hasMany(TpRate::class);
    }
}
