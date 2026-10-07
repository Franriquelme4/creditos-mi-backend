<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class PaymentType extends AuditableModel
{
    use HasFactory;

    protected $table = 'payment_types';

    protected $fillable = [
        'name',
        'slug',
        'description',
    ];
}
