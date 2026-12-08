<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contract extends Model
{
    protected $fillable = [
        'contract_code',
        'room_id',
        'tenant_id',
        'start_date',
        'end_date',
        'agreed_monthly_price',
        'deposit_amount',
        'initial_electricity_meter',
        'initial_water_meter',
        'status',
        'checked_out_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'agreed_monthly_price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'initial_electricity_meter' => 'decimal:2',
            'initial_water_meter' => 'decimal:2',
            'checked_out_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function meterReadings(): HasMany
    {
        return $this->hasMany(MeterReading::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}