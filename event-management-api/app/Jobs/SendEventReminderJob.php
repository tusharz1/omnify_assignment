<?php

namespace App\Jobs;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendEventReminderJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public function __construct(
        private Event $event,
        private string $reminderType = '24h'
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $attendees = $this->event->attendees;
            
            Log::info("Sending event reminder", [
                'event_id' => $this->event->id,
                'event_name' => $this->event->name,
                'reminder_type' => $this->reminderType,
                'attendee_count' => $attendees->count(),
                'timestamp' => now()
            ]);

            foreach ($attendees as $attendee) {
                $this->sendReminderToAttendee($attendee);
            }

            // Update event reminder status
            $this->updateEventReminderStatus();
            
        } catch (\Exception $e) {
            Log::error("Failed to send event reminder", [
                'event_id' => $this->event->id,
                'reminder_type' => $this->reminderType,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    /**
     * Send reminder to individual attendee.
     */
    private function sendReminderToAttendee(Attendee $attendee): void
    {
        // Simulate sending reminder (email, SMS, push notification, etc.)
        Log::info("Event reminder sent to attendee", [
            'attendee_id' => $attendee->id,
            'attendee_email' => $attendee->email,
            'event_name' => $this->event->name,
            'reminder_type' => $this->reminderType
        ]);

        // Here you would integrate with actual notification services
        // like Mail, SMS, Push notifications, etc.
    }

    /**
     * Update event reminder status.
     */
    private function updateEventReminderStatus(): void
    {
        // Update event with reminder sent status
        $this->event->update([
            'reminder_sent_at' => now(),
            'reminder_type' => $this->reminderType
        ]);
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return [
            'event-reminder',
            'event:' . $this->event->id,
            'type:' . $this->reminderType
        ];
    }

    /**
     * Calculate the number of seconds to wait before retrying the job.
     */
    public function backoff(): array
    {
        return [30, 60, 120]; // 30s, 1m, 2m
    }
}
