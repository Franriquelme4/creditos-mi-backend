<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;

class Credit extends AuditableModel implements Auditable
{
    use HasFactory, \OwenIt\Auditing\Auditable;

    protected $fillable = [
        'user_id',
        'client_id',
        'installment_plan_id',
        'installment_type_id',
        'status_id',
        'amount',
        'total_amount',
        'paid_amount',
        'fee_amount',
        'start_date',
        'end_date',
        'description',
        'codebtor_name',
        'codebtor_document',
        'codebtor_address',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'amount' => 'integer',
        'total_amount' => 'integer',
        'paid_amount' => 'integer',
        'fee_amount' => 'integer',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function installmentPlan()
    {
        return $this->belongsTo(InstallmentPlan::class);
    }

    public function installmentType()
    {
        return $this->belongsTo(InstallmentType::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    // Accessors
    public function getRemainingAmountAttribute()
    {
        return $this->total_amount - $this->paid_amount;
    }

    public function getIsFullyPaidAttribute()
    {
        return $this->paid_amount >= $this->total_amount;
    }

    public function getPaymentProgressAttribute()
    {
        if ($this->total_amount == 0) {
            return 0;
        }
        return round(($this->paid_amount / $this->total_amount) * 100, 2);
    }

    public function installments()
    {
        return $this->hasMany(CreditInstallment::class);
    }
}
