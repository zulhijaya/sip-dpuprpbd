<?php

namespace App\Models;

use App\Models\Proposal;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Disposition extends Model
{
    public function Proposal(): BelongsTo
    {
        return $this->belongsTo(Proposal::class);
    }
}
