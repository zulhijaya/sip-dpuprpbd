<?php

namespace App\Models;

use App\Models\Proposal;
use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }
}
