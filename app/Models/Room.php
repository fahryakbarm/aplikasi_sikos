<?php

namespace App\Models;

use App\Models\Concerns\MilikTenant;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use MilikTenant;

    protected $guarded = [];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}