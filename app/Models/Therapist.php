<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Therapist extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'specialization',
        'phone',
        'bio',
        'photo',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the user that owns the therapist.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the schedules for the therapist.
     */
    public function schedules()
    {
        return $this->hasMany(TherapistSchedule::class);
    }

    /**
     * Get the bookings for the therapist.
     */
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Get therapist name from user
     */
    public function getNameAttribute(): string
    {
        return $this->user->name;
    }

    /**
     * Check if therapist is available on specific day and time
     */
    public function isAvailableOn($day, $time): bool
    {
        $schedule = $this->schedules()
            ->where('day', $day)
            ->where('start_time', '<=', $time)
            ->where('end_time', '>=', $time)
            ->first();

        return $schedule !== null;
    }

    /**
     * Get active therapists
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
