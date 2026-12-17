<?php

namespace App\Models;

use App\Models\Concerns\MilikTenant;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use MilikTenant;

    protected $guarded = [];
}