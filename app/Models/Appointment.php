<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'appointment_at',
        'status',
        'notes',
        'reschedule_history',
    ];
    protected $casts = [
        'appointment_at' => 'datetime',
        'reschedule_history' => 'array',
    ];
    public const ALLOWED_TRANSITIONS = [
        'pending'   => ['confirmed', 'rejected', 'cancelled'],
        'confirmed' => ['completed', 'cancelled'],
        'rejected'  => [],
        'cancelled' => [],
        'completed' => [],
    ];


    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
    public function canTransitionTo(string $newStatus): bool
    {
        if ($this->status === $newStatus) {
            return true;
        }

        $allowed = self::ALLOWED_TRANSITIONS[$this->status] ?? [];
        return in_array($newStatus, $allowed, true);
    }
    public function canBeCancelled(): array
    {
        if (!in_array($this->status, ['pending', 'confirmed'], true)) {
            return [
                'allowed' => false,
                'reason'  => "لا يمكن إلغاء موعد حالته الحالية ({$this->status})."
            ];
        }
        if ($this->appointment_at->isPast()) {
            return [
                'allowed' => false,
                'reason'  => 'لا يمكن إلغاء الموعد بعد مرور وقته المحدد.'
            ];
        }
    return ['allowed' => true, 'reason' => null];
    }
    public function canBeRescheduled(): array
    {
        if (in_array($this->status, ['rejected', 'cancelled', 'completed'], true)) {
            return [
                'allowed' => false,
                'reason'  => "لا يمكن إعادة جدولة موعد مرفوض أو ملغى أو مكتمل ({$this->status})."
            ];
        }

        return ['allowed' => true, 'reason' => null];
    }
}
