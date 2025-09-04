<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Attendee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Carbon\Carbon;

class EventManagementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_can_create_event(): void
    {
        $eventData = [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'start_time' => Carbon::now()->addDays(1)->toISOString(),
            'end_time' => Carbon::now()->addDays(1)->addHours(2)->toISOString(),
            'max_capacity' => 100
        ];

        $response = $this->postJson('/api/events', $eventData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'name',
                        'location',
                        'start_time',
                        'end_time',
                        'max_capacity'
                    ]
                ]);

        $this->assertDatabaseHas('events', [
            'name' => 'Test Event',
            'location' => 'Test Location',
            'max_capacity' => 100
        ]);
    }

    public function test_can_list_upcoming_events(): void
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

        $response = $this->getJson('/api/events');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data',
                    'timezone',
                    'total'
                ]);

        $this->assertEquals(1, $response->json('total'));
    }

    public function test_can_register_attendee(): void
    {
        $event = Event::factory()->create([
            'max_capacity' => 10
        ]);

        $attendeeData = [
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'event_id',
                        'name',
                        'email'
                    ]
                ]);

        $this->assertDatabaseHas('attendees', [
            'event_id' => $event->id,
            'name' => 'John Doe',
            'email' => 'john@example.com'
        ]);
    }

    public function test_cannot_register_duplicate_email(): void
    {
        $event = Event::factory()->create();
        
        Attendee::factory()->create([
            'event_id' => $event->id,
            'email' => 'john@example.com'
        ]);

        $attendeeData = [
            'name' => 'Jane Doe',
            'email' => 'john@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'error' => 'Email already registered for this event.'
                ]);
    }

    public function test_cannot_exceed_max_capacity(): void
    {
        $event = Event::factory()->create(['max_capacity' => 1]);
        
        // Register first attendee
        Attendee::factory()->create([
            'event_id' => $event->id
        ]);

        $attendeeData = [
            'name' => 'Second Attendee',
            'email' => 'second@example.com'
        ];

        $response = $this->postJson("/api/events/{$event->id}/register", $attendeeData);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'error' => 'Event is at maximum capacity.'
                ]);
    }

    public function test_can_get_event_attendees_with_pagination(): void
    {
        $event = Event::factory()->create();
        
        // Create 20 attendees
        Attendee::factory()->count(20)->create([
            'event_id' => $event->id
        ]);

        $response = $this->getJson("/api/events/{$event->id}/attendees?per_page=10");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data',
                    'pagination' => [
                        'current_page',
                        'per_page',
                        'total',
                        'last_page',
                        'has_more'
                    ]
                ]);

        $this->assertEquals(10, count($response->json('data')));
        $this->assertEquals(20, $response->json('pagination.total'));
        $this->assertEquals(2, $response->json('pagination.last_page'));
    }

    public function test_timezone_conversion(): void
    {
        $event = Event::factory()->create([
            'start_time' => Carbon::now()->addDays(1)->utc(),
            'end_time' => Carbon::now()->addDays(1)->addHours(2)->utc()
        ]);

        $response = $this->getJson('/api/events?timezone=America/New_York');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'data',
                    'timezone'
                ]);

        $this->assertEquals('America/New_York', $response->json('timezone'));
    }
}
