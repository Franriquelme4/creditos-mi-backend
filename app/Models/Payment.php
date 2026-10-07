<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends AuditableModel
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'credit_installment_id',
        'payment_type_id',
        'user_id',
        'cash_closing_id',
        'amount',
        'payment_date',
        'description',
    ];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function creditInstallment()
    {
        return $this->belongsTo(CreditInstallment::class);
    }

    public function paymentType()
    {
        return $this->belongsTo(PaymentType::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cashClosing()
    {
        return $this->belongsTo(CashClosing::class);
    }
}
