<?php

namespace App\Models;

use App\Models\Progress;
use App\Models\Disposition;
use App\Models\GeneralDisposition;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function general_disposition()
    {
        return $this->hasOne(GeneralDisposition::class);
    }

    public function disposition()
    {
        return $this->hasOne(Disposition::class);
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class);
    }
}
