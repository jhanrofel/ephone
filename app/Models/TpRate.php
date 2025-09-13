<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TpRate extends Model
{
    /** @use HasFactory<\Database\Factories\TpRateFactory> */
    use HasFactory;

    public function thirdParty(): BelongsTo
    {
        return $this->belongsTo(ThirdParty::class);
    }

    public function ccTerm(): BelongsTo
    {
        return $this->belongsTo(CcTerm::class);
    }
}
