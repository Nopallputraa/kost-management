<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class MeterReading extends Model
{
    protected $fillable = [
        'contract_id',
        'period_month',
        'period_year',
        'prev_electricity',
        'curr_electricity',
        'prev_water',
        'curr_water',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'prev_electricity' => 'decimal:2',
            'curr_electricity' => 'decimal:2',
            'prev_water' => 'decimal:2',
            'curr_water' => 'decimal:2',
        ];
    }

    public function contract(): BelongsTo
    {
        return $this->belongsTo(Contract::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }
}