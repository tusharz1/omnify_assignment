<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class EventModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_can_be_created(): void
    {
        $event = Event::create([
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHours(2),
            'max_capacity' => 100
        ]);

        $this->assertInstanceOf(Event::class, $event);
        $this->assertEquals('Test Event', $event->name);
        $this->assertEquals('Test Location', $event->location);
        $this->assertEquals(100, $event->max_capacity);
    }

    public function test_event_has_attendees_relationship(): void
    {
        $event = Event::factory()->create();
        $attendee = Attendee::factory()->create(['event_id' => $event->id]);

        $this->assertTrue($event->attendees->contains($attendee));
        $this->assertEquals(1, $event->attendees->count());
    }

    public function test_event_calculates_current_attendee_count(): void
    {
        $event = Event::factory()->create();

        // Create 3 attendees
        Attendee::factory()->count(3)->create(['event_id' => $event->id]);

        $this->assertEquals(3, $event->current_attendee_count);
    }

    public function test_event_has_available_capacity(): void
    {
        $event = Event::factory()->create(['max_capacity' => 5]);

        // Create 3 attendees
        Attendee::factory()->count(3)->create(['event_id' => $event->id]);

        $this->assertTrue($event->hasAvailableCapacity());
        $this->assertEquals(2, $event->max_capacity - $event->current_attendee_count);
    }

    public function test_event_is_at_max_capacity(): void
    {
        $event = Event::factory()->create(['max_capacity' => 2]);

        // Create 2 attendees
        Attendee::factory()->count(2)->create(['event_id' => $event->id]);

        $this->assertFalse($event->hasAvailableCapacity());
        $this->assertEquals(0, $event->max_capacity - $event->current_attendee_count);
    }

    public function test_event_is_past(): void
    {
        $event = Event::factory()->create([
            'start_time' => Carbon::now()->subDays(1),
            'end_time' => Carbon::now()->subDays(1)->addHours(2)
        ]);

        $this->assertTrue($event->isPast());
        $this->assertFalse($event->isUpcoming());
    }

    public function test_event_is_upcoming(): void
    {
        $event = Event::factory()->create([
            'start_time' => Carbon::now()->addDays(1),
            'end_time' => Carbon::now()->addDays(1)->addHours(2)
        ]);

        $this->assertFalse($event->isPast());
        $this->assertTrue($event->isUpcoming());
    }

    public function test_event_scope_upcoming(): void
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

        $upcomingEvents = Event::upcoming()->get();

        $this->assertEquals(1, $upcomingEvents->count());
        $this->assertTrue($upcomingEvents->first()->isUpcoming());
    }

    public function test_event_fillable_attributes(): void
    {
        $event = new Event();
        $fillable = $event->getFillable();

        $expectedFillable = ['name', 'location', 'start_time', 'end_time', 'max_capacity'];

        foreach ($expectedFillable as $attribute) {
            $this->assertContains($attribute, $fillable);
        }
    }

    public function test_event_casts(): void
    {
        $event = Event::factory()->create([
            'max_capacity' => '100' // String input
        ]);

        $this->assertIsInt($event->max_capacity);
        $this->assertInstanceOf(Carbon::class, $event->start_time);
        $this->assertInstanceOf(Carbon::class, $event->end_time);
    }
}
