<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AvailabilitiesDay extends AuditableModel
{
    use HasFactory;

    protected $table = "availabilities_days";


    protected $fillable = [
        'name',
        'num'
    ];



}
