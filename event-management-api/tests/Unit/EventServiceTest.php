<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Models\Attendee;
use App\Services\EventService;
use App\Services\TimezoneService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;
use Mockery;

class EventServiceTest extends TestCase
{
    use RefreshDatabase;

    private EventService $eventService;
    private TimezoneService $timezoneService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->timezoneService = new TimezoneService();
        $this->eventService = new EventService();
    }

    public function test_create_event(): void
    {
        $eventData = [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHours(2),
            'max_capacity' => 100
        ];

        $event = $this->eventService->createEvent($eventData);

        $this->assertInstanceOf(Event::class, $event);
        $this->assertEquals('Test Event', $event->name);
        $this->assertEquals('Test Location', $event->location);
        $this->assertEquals(100, $event->max_capacity);
    }

    public function test_get_upcoming_events(): void
    {
        // Create past event
        Event::factory()->create([
            'start_time' => Carbon::now()->subDays(1),
            'end_time' => Carbon::now()->subDays(1)->addHours(2)
        ]);

        // Create upcoming event
        Event::factory()->create([
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHours(2)
        ]);

        $events = $this->eventService->getUpcomingEvents();

        $this->assertCount(1, $events);
        $this->assertTrue($events->first()->isUpcoming());
    }

    public function test_get_event_by_id(): void
    {
        $event = Event::factory()->create();

        $foundEvent = $this->eventService->getEventById($event->id);

        $this->assertInstanceOf(Event::class, $foundEvent);
        $this->assertEquals($event->id, $foundEvent->id);
    }

    public function test_get_event_by_id_returns_null_for_nonexistent(): void
    {
        $foundEvent = $this->eventService->getEventById(999);

        $this->assertNull($foundEvent);
    }

    public function test_register_attendee_success(): void
    {
        $event = Event::factory()->create(['max_capacity' => 10]);
        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ];

        $attendee = $this->eventService->registerAttendee($event->id, $attendeeData);

        $this->assertInstanceOf(Attendee::class, $attendee);
        $this->assertEquals('John Doe', $attendee->name);
        $this->assertEquals('john@example.com', $attendee->email);
        $this->assertEquals($event->id, $attendee->event_id);
    }

    public function test_register_attendee_throws_exception_for_nonexistent_event(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Event not found.');

        $this->eventService->registerAttendee(999, [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);
    }

    public function test_register_attendee_throws_exception_for_past_event(): void
    {
        $event = Event::factory()->create([
            'start_time' => Carbon::now()->subDays(1),
            'end_time' => Carbon::now()->subDays(1)->addHours(2)
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Cannot register for past events.');

        $this->eventService->registerAttendee($event->id, [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);
    }

    public function test_register_attendee_throws_exception_for_full_event(): void
    {
        $event = Event::factory()->create(['max_capacity' => 1]);

        // Register first attendee
        Attendee::factory()->create(['event_id' => $event->id]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Event is at maximum capacity.');

        $this->eventService->registerAttendee($event->id, [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);
    }

    public function test_register_attendee_throws_exception_for_duplicate_email(): void
    {
        $event = Event::factory()->create();

        // Register first attendee
        Attendee::factory()->create([
            'event_id' => $event->id,
            'email' => 'john@example.com'
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Email already registered for this event.');

        $this->eventService->registerAttendee($event->id, [
            'name' => 'Jane Doe',
            'email' => 'john@example.com'
        ]);
    }

    public function test_get_event_attendees_with_pagination(): void
    {
        $event = Event::factory()->create();

        // Create 20 attendees
        Attendee::factory()->count(20)->create(['event_id' => $event->id]);

        $attendees = $this->eventService->getEventAttendees($event->id, 10);

        $this->assertCount(10, $attendees->items());
        $this->assertEquals(20, $attendees->total());
        $this->assertEquals(2, $attendees->lastPage());
    }

    public function test_get_event_attendees_throws_exception_for_nonexistent_event(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Event not found.');

        $this->eventService->getEventAttendees(999, 15);
    }

    public function test_get_event_stats(): void
    {
        $event = Event::factory()->create(['max_capacity' => 10]);

        // Create 3 attendees
        Attendee::factory()->count(3)->create(['event_id' => $event->id]);

        $stats = $this->eventService->getEventStats($event->id);

        $this->assertEquals(10, $stats['total_capacity']);
        $this->assertEquals(3, $stats['registered_attendees']);
        $this->assertEquals(7, $stats['available_spots']);
        $this->assertFalse($stats['is_full']);
        $this->assertFalse($stats['is_past']);
        $this->assertTrue($stats['is_upcoming']);
    }

    public function test_get_event_stats_throws_exception_for_nonexistent_event(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Event not found.');

        $this->eventService->getEventStats(999);
    }

}
