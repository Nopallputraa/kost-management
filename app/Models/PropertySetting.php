<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertySetting extends Model
{
    protected $fillable = [
        'property_name',
        'property_address',
        'electricity_rate_per_kwh',
        'water_rate_per_m3',
        'default_due_day',
        'late_fee_per_day',
        'bank_account_info',
    ];

    protected function casts(): array
    {
        return [
            'electricity_rate_per_kwh' => 'decimal:2',
            'water_rate_per_m3' => 'decimal:2',
            'late_fee_per_day' => 'decimal:2',
        ];
    }
}