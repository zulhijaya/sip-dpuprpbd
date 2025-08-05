<?php

namespace App\Models;

use App\Models\Proposal;
use Illuminate\Database\Eloquent\Model;

class GeneralDisposition extends Model
{
    public function Proposal()
    {
        return $this->belongsTo(Proposal::class);
    }
}
