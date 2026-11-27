<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDuration extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $table = "users_durations";


    protected $fillable = [
        'user_id',
        'duration_id',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function duration()
    {
        return $this->belongsTo(Duration::class);
    }
}
