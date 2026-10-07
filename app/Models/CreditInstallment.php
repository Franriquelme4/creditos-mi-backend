<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CreditInstallment extends AuditableModel
{
    use HasFactory;

    protected $table = 'credit_installments';

    protected $fillable = [
        'credit_id',
        'status_id',
        'amount',
        'paid_amount',
        'expiration_date',
        'number',
    ];


    protected $casts = [
        'expiration_date' => 'date',
        'paid_at' => 'date',
        'amount' => 'integer',
        'paid_amount' => 'integer',
        'number' => 'integer',
    ];

    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
