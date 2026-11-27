<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserAvailability extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $table = "users_availabilities";


    protected $fillable = [
        'user_id',
        'availabilities_days_id',
        'start_time',
        'end_time',
        'active',
    ];



}
