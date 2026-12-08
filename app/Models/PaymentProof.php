<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentProof extends Model
{
    protected $fillable = [
        'invoice_id',
        'uploaded_by',
        'file_path',
        'transfer_date',
        'amount_paid',
        'status',
        'verified_by',
        'verified_at',
        'rejection_note',
    ];

    protected function casts(): array
    {
        return [
            'transfer_date' => 'date',
            'amount_paid' => 'decimal:2',
            'verified_at' => 'datetime',
        ];
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}