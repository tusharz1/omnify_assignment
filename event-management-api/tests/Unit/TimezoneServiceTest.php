<?php

namespace Tests\Unit;

use App\Services\TimezoneService;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class TimezoneServiceTest extends TestCase
{
    use RefreshDatabase;

    private TimezoneService $timezoneService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->timezoneService = new TimezoneService();
    }

    public function test_convert_to_timezone(): void
    {
        $utcTime = Carbon::now()->utc();
        $convertedTime = $this->timezoneService->convertToTimezone($utcTime, 'America/New_York');

        $this->assertEquals('America/New_York', $convertedTime->timezone->getName());
        $this->assertEquals('UTC', $utcTime->timezone->getName());
    }

    public function test_convert_between_timezones(): void
    {
        $utcTime = Carbon::now()->utc();
        $convertedTime = $this->timezoneService->convertBetweenTimezones(
            $utcTime,
            'UTC',
            'Asia/Tokyo'
        );

        $this->assertEquals('Asia/Tokyo', $convertedTime->timezone->getName());
    }

    public function test_get_current_time_in_timezone(): void
    {
        $currentTime = $this->timezoneService->getCurrentTimeInTimezone('Europe/London');

        $this->assertEquals('Europe/London', $currentTime->timezone->getName());
        $this->assertInstanceOf(Carbon::class, $currentTime);
    }

    public function test_is_valid_timezone(): void
    {
        $this->assertTrue($this->timezoneService->isValidTimezone('Asia/Kolkata'));
        $this->assertTrue($this->timezoneService->isValidTimezone('America/New_York'));
        $this->assertTrue($this->timezoneService->isValidTimezone('UTC'));

        $this->assertFalse($this->timezoneService->isValidTimezone('Invalid/Timezone'));
        $this->assertFalse($this->timezoneService->isValidTimezone('NotATimezone'));
    }

    public function test_get_supported_timezones(): void
    {
        $timezones = $this->timezoneService->getSupportedTimezones();

        $this->assertIsArray($timezones);
        $this->assertArrayHasKey('Asia/Kolkata', $timezones);
        $this->assertArrayHasKey('America/New_York', $timezones);
        $this->assertArrayHasKey('UTC', $timezones);
        $this->assertArrayHasKey('Europe/London', $timezones);
    }

    public function test_format_for_timezone(): void
    {
        $utcTime = Carbon::now()->utc();
        $formatted = $this->timezoneService->formatForTimezone($utcTime, 'Asia/Tokyo', 'Y-m-d H:i:s T');

        $this->assertStringContainsString('JST', $formatted);
        $this->assertIsString($formatted);
    }

    public function test_format_for_timezone_with_default_format(): void
    {
        $utcTime = Carbon::now()->utc();
        $formatted = $this->timezoneService->formatForTimezone($utcTime, 'Europe/Paris');

        $this->assertTrue(str_contains($formatted, 'CET') || str_contains($formatted, 'CEST'));
        $this->assertIsString($formatted);
    }

    public function test_timezone_conversion_preserves_absolute_time(): void
    {
        $utcTime = Carbon::createFromFormat('Y-m-d H:i:s', '2024-12-01 12:00:00', 'UTC');

        $estTime = $this->timezoneService->convertToTimezone($utcTime, 'America/New_York');
        $pstTime = $this->timezoneService->convertToTimezone($utcTime, 'America/Los_Angeles');

        // Both should represent the same absolute moment in time
        $this->assertEquals($utcTime->timestamp, $estTime->timestamp);
        $this->assertEquals($utcTime->timestamp, $pstTime->timestamp);

        // But should have different timezone representations
        $this->assertEquals('America/New_York', $estTime->timezone->getName());
        $this->assertEquals('America/Los_Angeles', $pstTime->timezone->getName());
    }

    public function test_supported_timezones_are_valid(): void
    {
        $supportedTimezones = $this->timezoneService->getSupportedTimezones();

        foreach (array_keys($supportedTimezones) as $timezone) {
            $this->assertTrue($this->timezoneService->isValidTimezone($timezone));
        }
    }

    public function test_default_timezone_constant(): void
    {
        $this->assertEquals('Asia/Kolkata', TimezoneService::DEFAULT_TIMEZONE);
    }

    public function test_convert_event_times(): void
    {
        // Create test events
        $event1 = Event::factory()->create([
            'start_time' => Carbon::createFromFormat('Y-m-d H:i:s', '2024-12-01 12:00:00', 'UTC'),
            'end_time' => Carbon::createFromFormat('Y-m-d H:i:s', '2024-12-01 18:00:00', 'UTC'),
        ]);

        $event2 = Event::factory()->create([
            'start_time' => Carbon::createFromFormat('Y-m-d H:i:s', '2024-12-02 09:00:00', 'UTC'),
            'end_time' => Carbon::createFromFormat('Y-m-d H:i:s', '2024-12-02 17:00:00', 'UTC'),
        ]);

        $events = collect([$event1, $event2]);
        $convertedEvents = $this->timezoneService->convertEventTimes($events, 'America/New_York');

        $this->assertCount(2, $convertedEvents);
        
        // Check that times are converted to the correct timezone
        $this->assertEquals('America/New_York', $convertedEvents[0]->start_time->timezone->getName());
        $this->assertEquals('America/New_York', $convertedEvents[0]->end_time->timezone->getName());
        $this->assertEquals('America/New_York', $convertedEvents[1]->start_time->timezone->getName());
        $this->assertEquals('America/New_York', $convertedEvents[1]->end_time->timezone->getName());

        // Verify that the absolute time is preserved
        $this->assertEquals($event1->start_time->timestamp, $convertedEvents[0]->start_time->timestamp);
        $this->assertEquals($event1->end_time->timestamp, $convertedEvents[0]->end_time->timestamp);
        $this->assertEquals($event2->start_time->timestamp, $convertedEvents[1]->start_time->timestamp);
        $this->assertEquals($event2->end_time->timestamp, $convertedEvents[1]->end_time->timestamp);
    }
}
