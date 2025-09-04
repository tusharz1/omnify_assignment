<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class TimezoneService
{
    /**
     * Default timezone for the application.
     */
    public const DEFAULT_TIMEZONE = 'Asia/Kolkata';

    /**
     * List of supported timezones.
     */
    public const SUPPORTED_TIMEZONES = [
        'Asia/Kolkata' => 'India Standard Time',
        'America/New_York' => 'Eastern Time',
        'America/Chicago' => 'Central Time',
        'America/Denver' => 'Mountain Time',
        'America/Los_Angeles' => 'Pacific Time',
        'Europe/London' => 'Greenwich Mean Time',
        'Europe/Paris' => 'Central European Time',
        'Asia/Tokyo' => 'Japan Standard Time',
        'Australia/Sydney' => 'Australian Eastern Time',
        'UTC' => 'Coordinated Universal Time'
    ];

    /**
     * Convert a datetime to a specific timezone.
     */
    public function convertToTimezone(Carbon $datetime, string $timezone): Carbon
    {
        return $datetime->copy()->setTimezone($timezone);
    }

    /**
     * Convert a datetime from one timezone to another.
     */
    public function convertBetweenTimezones(Carbon $datetime, string $fromTimezone, string $toTimezone): Carbon
    {
        return $datetime->copy()->setTimezone($fromTimezone)->setTimezone($toTimezone);
    }

    /**
     * Get current time in a specific timezone.
     */
    public function getCurrentTimeInTimezone(string $timezone): Carbon
    {
        return now()->setTimezone($timezone);
    }

    /**
     * Check if a timezone is valid.
     */
    public function isValidTimezone(string $timezone): bool
    {
        return in_array($timezone, array_keys(self::SUPPORTED_TIMEZONES));
    }

    /**
     * Get all supported timezones.
     */
    public function getSupportedTimezones(): array
    {
        return self::SUPPORTED_TIMEZONES;
    }


    /**
     * Format datetime for display in a specific timezone.
     */
    public function formatForTimezone(Carbon $datetime, string $timezone, string $format = 'Y-m-d H:i:s T'): string
    {
        return $this->convertToTimezone($datetime, $timezone)->format($format);
    }

    /**
     * Convert event times in a collection to a specific timezone.
     */
    public function convertEventTimes(Collection $events, string $timezone): Collection
    {
        return $events->map(function ($event) use ($timezone) {
            if (method_exists($event, 'convertToTimezone')) {
                $convertedEvent = $event->convertToTimezone($timezone);
                
                // Format times as strings with timezone information for JSON serialization
                $convertedEvent->start_time_formatted = $this->formatForTimezone($event->start_time, $timezone, 'Y-m-d\TH:i:sP');
                $convertedEvent->end_time_formatted = $this->formatForTimezone($event->end_time, $timezone, 'Y-m-d\TH:i:sP');
                
                return $convertedEvent;
            }
            
            // Fallback: manually convert times if the method doesn't exist
            if (isset($event->start_time)) {
                $event->start_time = $this->convertToTimezone($event->start_time, $timezone);
                $event->start_time_formatted = $this->formatForTimezone($event->start_time, $timezone, 'Y-m-d\TH:i:sP');
            }
            if (isset($event->end_time)) {
                $event->end_time = $this->convertToTimezone($event->end_time, $timezone);
                $event->end_time_formatted = $this->formatForTimezone($event->end_time, $timezone, 'Y-m-d\TH:i:sP');
            }
            
            return $event;
        });
    }
}
