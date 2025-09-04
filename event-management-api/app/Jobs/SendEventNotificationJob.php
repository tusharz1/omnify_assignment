<?php

namespace App\Jobs;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendEventNotificationJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public function __construct(
        private Event $event,
        private Attendee $attendee,
        private string $action = 'registered'
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Simulate sending notification (email, SMS, etc.)
            Log::info("Event notification sent", [
                'event_id' => $this->event->id,
                'event_name' => $this->event->name,
                'attendee_email' => $this->attendee->email,
                'action' => $this->action,
                'timestamp' => now()
            ]);

            // Here you would integrate with actual notification services
            // like Mail, SMS, Push notifications, etc.
            
        } catch (\Exception $e) {
            Log::error("Failed to send event notification", [
                'event_id' => $this->event->id,
                'attendee_email' => $this->attendee->email,
                'error' => $e->getMessage()
            ]);
            
            // Re-throw to mark job as failed
            throw $e;
        }
    }
}
