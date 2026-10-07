<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ResponseCode extends AuditableModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id',
        'name',
        'abbreviation',
    ];

    public function scopeOK($query)
    {
        return $query->where('abbreviation', 'OK')->first()->id;
    }

    public function scopeERRP($query)
    {
        return $query->where('abbreviation', 'ERRP')->first()->id;
    }

    public function scopeERRI($query)
    {
        return $query->where('abbreviation', 'ERRI')->first()->id;
    }
}
