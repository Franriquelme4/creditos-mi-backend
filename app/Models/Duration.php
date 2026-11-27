<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Duration extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $table = "durations";

    protected $fillable = [
        'name',
        'time',
    ];

    // Relationship with UserDuration
    public function userDurations()
    {
        return $this->hasMany(UserDuration::class);
    }
}
