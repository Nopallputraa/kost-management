<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceTicket extends Model
{
    protected $fillable = [
        'ticket_code',
        'room_id',
        'reported_by',
        'assigned_to',
        'title',
        'description',
        'priority',
        'photo_before',
        'photo_after',
        'repair_cost',
        'technician_note',
        'status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'repair_cost' => 'decimal:2',
            'resolved_at' => 'datetime',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}