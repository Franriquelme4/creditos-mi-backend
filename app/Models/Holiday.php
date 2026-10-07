<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Holiday extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'date',
    ];

    public static function isHoliday(string $date): bool
    {
        return self::where('date', $date)->exists();
    }

}
