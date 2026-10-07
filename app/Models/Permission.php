<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permission extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'module',
        'name',
        'description',
    ];
}
