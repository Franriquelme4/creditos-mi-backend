<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Role extends AuditableModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'full_name',
    ];

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }
}
