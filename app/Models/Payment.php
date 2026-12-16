<?php

namespace App\Models;

use App\Models\Concerns\MilikTenant;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use MilikTenant;

    protected $guarded = [];

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }
}