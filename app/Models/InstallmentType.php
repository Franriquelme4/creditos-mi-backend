<?php

namespace App\Models;

use App\Enum\StatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstallmentType extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $table = "installment_types";

    protected $fillable = [
        'name',
        'slug',
        'description',
        'interval_days',
        'total',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'interval_days' => 'integer',
        'total' => 'integer',
    ];

    // Relationship with InstallmentPlan
    public function installmentPlans()
    {
        return $this->hasMany(InstallmentPlan::class);
    }

    public function credits()
    {
        return $this->hasMany(Credit::class)->where('status_id', Status::where('slug', StatusEnum::ACTIVO->value)->first()->id);
    }
}
