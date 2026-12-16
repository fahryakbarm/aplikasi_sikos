<?php

namespace App\Models;

use App\Models\Concerns\MilikTenant;
use Illuminate\Database\Eloquent\Model;

class Lease extends Model
{
    use MilikTenant;

    protected $guarded = [];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }
}