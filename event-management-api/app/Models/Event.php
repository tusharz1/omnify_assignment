<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'start_time',
        'end_time',
        'max_capacity'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'max_capacity' => 'integer'
    ];

    /**
     * Get the attendees for the event.
     */
    public function attendees(): HasMany
    {
        return $this->hasMany(Attendee::class);
    }

    /**
     * Get the current number of registered attendees.
     */
    public function getCurrentAttendeeCountAttribute(): int
    {
        return $this->attendees()->count();
    }

    /**
     * Check if the event has available capacity.
     */
    public function hasAvailableCapacity(): bool
    {
        return $this->current_attendee_count < $this->max_capacity;
    }

    /**
     * Check if the event is in the past.
     */
    public function isPast(): bool
    {
        return $this->end_time->isPast();
    }

    /**
     * Check if the event is upcoming.
     */
    public function isUpcoming(): bool
    {
        return $this->start_time->isFuture();
    }

    /**
     * Scope to get only upcoming events.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_time', '>', now());
    }

    /**
     * Convert times to a specific timezone.
     */
    public function convertToTimezone(string $timezone): self
    {
        $event = new self();
        $event->id = $this->id;
        $event->name = $this->name;
        $event->location = $this->location;
        $event->max_capacity = $this->max_capacity;
        $event->created_at = $this->created_at;
        $event->updated_at = $this->updated_at;
        
        // Convert times to the specified timezone
        $convertedStartTime = $this->start_time->copy()->setTimezone($timezone);
        $convertedEndTime = $this->end_time->copy()->setTimezone($timezone);
        
        // Set the raw attributes to avoid casting issues
        $event->attributes['start_time'] = $convertedStartTime;
        $event->attributes['end_time'] = $convertedEndTime;
        
        // Add timezone information to the serialized output
        $event->timezone = $timezone;
        
        return $event;
    }
}
