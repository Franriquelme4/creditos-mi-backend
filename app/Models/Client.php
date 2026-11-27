<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $table = "clients";

    protected $fillable = [
        'user_id',
        'name',
        'last_name',
        'document',
        'email',
        'phone',
        'address',
        'city',
        'occupation',
        'location_url',
        'has_informconf',
    ];

    // Sin este cast MySQL devuelve 0/1 y PostgreSQL true/false.
    protected $casts = [
        'has_informconf' => 'boolean',
    ];

    /**
     * Relación con el usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con los archivos adjuntos
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function credits(): HasMany
    {
        return $this->hasMany(Credit::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->name} {$this->last_name}";
    }
}
