<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TenantProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nik',
        'occupation',
        'emergency_contact_name',
        'emergency_contact_phone',
        'ktp_path',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}