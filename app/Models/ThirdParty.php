<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ThirdParty extends Model
{
    /** @use HasFactory<\Database\Factories\ThirdPartyFactory> */
    use HasFactory;

    public function tpRates(): HasMany
    {
        return $this->hasMany(TpRate::class);
    }
}
