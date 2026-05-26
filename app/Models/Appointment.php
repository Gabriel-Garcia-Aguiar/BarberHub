<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'service_id',
        'appointment_at',
        'duration_minutes',
        'price_cents',
        'status',
        'notes',
    ];

    protected $casts = [
        'appointment_at' => 'datetime',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['scheduled', 'confirmed']);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('appointment_at', today());
    }

    public function endAt()
    {
        return $this->appointment_at->copy()->addMinutes((int) $this->duration_minutes);
    }
}
