<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Attendee;
use App\Jobs\SendEventNotificationJob;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class EventService
{
    /**
     * Create a new event.
     */
    public function createEvent(array $data): Event
    {
        return Event::create($data);
    }

    /**
     * Get all upcoming events with timezone conversion.
     */
    public function getUpcomingEvents(?string $timezone = null): Collection
    {
        $events = Event::upcoming()->orderBy('start_time')->get();
        
        if ($timezone) {
            $events->each(function ($event) use ($timezone) {
                $event->start_time = $event->start_time->setTimezone($timezone);
                $event->end_time = $event->end_time->setTimezone($timezone);
            });
        }
        
        return $events;
    }

    /**
     * Get a specific event by ID.
     */
    public function getEventById(int $id): ?Event
    {
        return Event::find($id);
    }

    /**
     * Register an attendee for an event.
     */
    public function registerAttendee(int $eventId, array $attendeeData): Attendee
    {
        $event = $this->getEventById($eventId);
        
        if (!$event) {
            throw new \Exception('Event not found.');
        }

        if ($event->isPast()) {
            throw new \Exception('Cannot register for past events.');
        }

        if (!$event->hasAvailableCapacity()) {
            throw new \Exception('Event is at maximum capacity.');
        }

        // Check for duplicate email registration
        if ($event->attendees()->where('email', $attendeeData['email'])->exists()) {
            throw new \Exception('Email already registered for this event.');
        }

        $attendee = $event->attendees()->create($attendeeData);
        
        // Dispatch async notification job
        SendEventNotificationJob::dispatch($event, $attendee, 'registered');
        
        return $attendee;
    }

    /**
     * Get attendees for an event with pagination.
     */
    public function getEventAttendees(int $eventId, int $perPage = 15): LengthAwarePaginator
    {
        $event = $this->getEventById($eventId);
        
        if (!$event) {
            throw new \Exception('Event not found.');
        }

        return $event->attendees()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get event statistics.
     */
    public function getEventStats(int $eventId): array
    {
        $event = $this->getEventById($eventId);
        
        if (!$event) {
            throw new \Exception('Event not found.');
        }

        return [
            'total_capacity' => $event->max_capacity,
            'registered_attendees' => $event->current_attendee_count,
            'available_spots' => $event->max_capacity - $event->current_attendee_count,
            'is_full' => !$event->hasAvailableCapacity(),
            'is_past' => $event->isPast(),
            'is_upcoming' => $event->isUpcoming()
        ];
    }

    /**
     * Convert event times to a specific timezone.
     */
    public function convertEventToTimezone(Event $event, string $timezone): Event
    {
        $event->start_time = $event->start_time->setTimezone($timezone);
        $event->end_time = $event->end_time->setTimezone($timezone);
        return $event;
    }
}
