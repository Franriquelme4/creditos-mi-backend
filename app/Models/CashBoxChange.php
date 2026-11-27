<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CashBoxChange extends Model
{
    use \App\Models\Concerns\StableOrder;

    use HasFactory;

    protected $fillable = [
        'cash_box_id',
        'user_id',
        'event',
        'previous_balance',
        'new_balance',
        'delta',
        'direction',
        'changed_fields',
        'old_values',
        'new_values',
    ];

    protected $casts = [
        'previous_balance' => 'integer',
        'new_balance' => 'integer',
        'delta' => 'integer',
        'changed_fields' => 'array',
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    public function cashBox(): BelongsTo
    {
        return $this->belongsTo(CashBox::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
