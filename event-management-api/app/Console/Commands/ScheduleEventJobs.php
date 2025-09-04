<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Jobs\SendEventReminderJob;
use App\Jobs\ProcessEventCapacityJob;
use Illuminate\Console\Command;
use Carbon\Carbon;

class ScheduleEventJobs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'events:schedule-jobs {--dry-run : Show what would be scheduled without actually scheduling}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Schedule async jobs for events (reminders, capacity checks, etc.)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->info('Running in dry-run mode - no jobs will be scheduled');
        }

        $this->info('Scheduling event jobs...');

        // Schedule reminder jobs
        $this->scheduleReminderJobs($dryRun);
        
        // Schedule capacity check jobs
        $this->scheduleCapacityJobs($dryRun);

        $this->info('Event job scheduling completed!');
    }

    /**
     * Schedule reminder jobs for upcoming events.
     */
    private function scheduleReminderJobs(bool $dryRun): void
    {
        $this->info('Scheduling reminder jobs...');

        // Find events starting in 24 hours
        $events24h = Event::where('start_time', '>=', now()->addHours(23))
                          ->where('start_time', '<=', now()->addHours(25))
                          ->whereDoesntHave('attendees', function($query) {
                              $query->where('reminder_sent_at', '!=', null);
                          })
                          ->get();

        foreach ($events24h as $event) {
            if (!$dryRun) {
                SendEventReminderJob::dispatch($event, '24h')
                    ->delay(now()->addMinutes(5)); // Delay by 5 minutes
            }
            
            $this->line("Scheduled 24h reminder for: {$event->name} (ID: {$event->id})");
        }

        // Find events starting in 1 hour
        $events1h = Event::where('start_time', '>=', now()->addMinutes(55))
                         ->where('start_time', '<=', now()->addMinutes(65))
                         ->get();

        foreach ($events1h as $event) {
            if (!$dryRun) {
                SendEventReminderJob::dispatch($event, '1h')
                    ->delay(now()->addMinutes(2)); // Delay by 2 minutes
            }
            
            $this->line("Scheduled 1h reminder for: {$event->name} (ID: {$event->id})");
        }

        $this->info("Scheduled {$events24h->count()} 24h reminders and {$events1h->count()} 1h reminders");
    }

    /**
     * Schedule capacity check jobs for events.
     */
    private function scheduleCapacityJobs(bool $dryRun): void
    {
        $this->info('Scheduling capacity check jobs...');

        // Find events that need capacity checks
        $events = Event::where('start_time', '>', now())
                      ->where(function($query) {
                          $query->whereNull('last_capacity_check')
                                ->orWhere('last_capacity_check', '<', now()->subHours(1));
                      })
                      ->get();

        foreach ($events as $event) {
            if (!$dryRun) {
                ProcessEventCapacityJob::dispatch($event->id)
                    ->delay(now()->addMinutes(1)); // Delay by 1 minute
            }
            
            $this->line("Scheduled capacity check for: {$event->name} (ID: {$event->id})");
        }

        $this->info("Scheduled {$events->count()} capacity check jobs");
    }
}
