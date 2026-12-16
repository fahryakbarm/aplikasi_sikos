<?php

namespace App\Models;

use App\Models\Concerns\MilikTenant;
use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    use MilikTenant;

    protected $guarded = [];
}