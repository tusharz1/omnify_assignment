<?php

namespace App\Jobs;

use App\Models\Event;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProcessEventCapacityJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public function __construct(
        private int $eventId
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $event = Event::find($this->eventId);
            
            if (!$event) {
                Log::warning("Event not found for capacity processing", [
                    'event_id' => $this->eventId
                ]);
                return;
            }

            $this->processEventCapacity($event);
            
        } catch (\Exception $e) {
            Log::error("Failed to process event capacity", [
                'event_id' => $this->eventId,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    /**
     * Process event capacity and send notifications.
     */
    private function processEventCapacity(Event $event): void
    {
        $currentCount = $event->current_attendee_count;
        $maxCapacity = $event->max_capacity;
        $capacityPercentage = ($currentCount / $maxCapacity) * 100;

        Log::info("Processing event capacity", [
            'event_id' => $event->id,
            'event_name' => $event->name,
            'current_count' => $currentCount,
            'max_capacity' => $maxCapacity,
            'capacity_percentage' => round($capacityPercentage, 2)
        ]);

        // Send notifications based on capacity thresholds
        if ($capacityPercentage >= 90) {
            $this->sendCapacityAlert($event, 'high', $capacityPercentage);
        } elseif ($capacityPercentage >= 75) {
            $this->sendCapacityAlert($event, 'medium', $capacityPercentage);
        }

        // Check if event is full
        if ($currentCount >= $maxCapacity) {
            $this->handleEventFull($event);
        }

        // Update event capacity status
        $this->updateEventCapacityStatus($event, $capacityPercentage);
    }

    /**
     * Send capacity alert.
     */
    private function sendCapacityAlert(Event $event, string $level, float $percentage): void
    {
        Log::info("Sending capacity alert", [
            'event_id' => $event->id,
            'level' => $level,
            'percentage' => $percentage
        ]);

        // Here you would send alerts to event organizers
        // via email, SMS, or push notifications
    }

    /**
     * Handle event full scenario.
     */
    private function handleEventFull(Event $event): void
    {
        Log::info("Event is at full capacity", [
            'event_id' => $event->id,
            'event_name' => $event->name
        ]);

        // Here you could:
        // 1. Send notification to organizers
        // 2. Update event status
        // 3. Start a waiting list
        // 4. Close registration
    }

    /**
     * Update event capacity status.
     */
    private function updateEventCapacityStatus(Event $event, float $percentage): void
    {
        $event->update([
            'capacity_percentage' => $percentage,
            'last_capacity_check' => now()
        ]);
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return [
            'event-capacity',
            'event:' . $this->eventId
        ];
    }

    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public function backoff(): array
    {
        return [60, 300, 900]; // 1m, 5m, 15m
    }
}
