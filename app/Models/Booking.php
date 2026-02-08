<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'therapist_id',
        'service_id',
        'booking_date',
        'booking_time',
        'status',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'booking_date' => 'date',
    ];

    /**
     * Status labels
     */
    public const STATUS_LABELS = [
        'waiting_payment' => 'Menunggu Pembayaran',
        'ready' => 'Siap Dikerjakan',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    /**
     * Status badges
     */
    public const STATUS_BADGES = [
        'waiting_payment' => 'warning',
        'ready' => 'info',
        'confirmed' => 'primary',
        'completed' => 'success',
        'cancelled' => 'danger',
    ];

    /**
     * Get the user that owns the booking.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the therapist for the booking.
     */
    public function therapist()
    {
        return $this->belongsTo(Therapist::class);
    }

    /**
     * Get the service for the booking.
     */
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the payment for the booking.
     */
    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGES[$this->status] ?? 'secondary';
    }

    /**
     * Get formatted booking date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->booking_date->format('d F Y');
    }

    /**
     * Get formatted booking time
     */
    public function getFormattedTimeAttribute(): string
    {
        return substr($this->booking_time, 0, 5);
    }

    /**
     * Check if booking can be paid
     */
    public function canPay(): bool
    {
        return $this->status === 'waiting_payment';
    }

    /**
     * Check if booking can be confirmed by therapist
     */
    public function canConfirm(): bool
    {
        return $this->status === 'ready';
    }

    /**
     * Check if booking can be completed
     */
    public function canComplete(): bool
    {
        return $this->status === 'confirmed';
    }

    /**
     * Check if booking can be cancelled
     */
    public function canCancel(): bool
    {
        return in_array($this->status, ['waiting_payment', 'ready']);
    }

    /**
     * Scope for customer bookings
     */
    public function scopeForCustomer($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for therapist bookings
     */
    public function scopeForTherapist($query, $therapistId)
    {
        return $query->where('therapist_id', $therapistId);
    }

    /**
     * Scope for paid bookings (ready, confirmed, completed)
     */
    public function scopePaid($query)
    {
        return $query->whereIn('status', ['ready', 'confirmed', 'completed']);
    }

    /**
     * Scope for active bookings (not cancelled)
     */
    public function scopeActive($query)
    {
        return $query->where('status', '!=', 'cancelled');
    }
}
