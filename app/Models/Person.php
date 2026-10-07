<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Person extends AuditableModel
{
    use HasFactory;
    protected $fillable = [
        'name',
        'last_name',
        'document',
        'email',
        'phone',
        'address',
        'city',
    ];

    public function getFullNameAttribute()
    {
        return $this->name . ' ' . $this->last_name;
    }

    public function user()
    {
        return $this->hasOne(User::class, 'person_id');
    }
}
