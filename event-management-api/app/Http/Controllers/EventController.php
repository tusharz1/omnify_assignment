<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateEventRequest;
use App\Services\EventService;
use App\Services\TimezoneService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Annotations as OA;

class EventController extends Controller
{
    public function __construct(
        private EventService $eventService,
        private TimezoneService $timezoneService
    ) {}

    /**
     * @OA\Get(
     *     path="/events",
     *     summary="List all upcoming events",
     *     description="Retrieve a list of all upcoming events with optional timezone conversion",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="Timezone for time conversion (default: Asia/Kolkata)",
     *         required=false,
     *         @OA\Schema(type="string", example="America/New_York")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Event")),
     *             @OA\Property(property="timezone", type="string", example="America/New_York"),
     *             @OA\Property(property="total", type="integer", example=5)
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Invalid timezone",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $timezone = $request->query('timezone', TimezoneService::DEFAULT_TIMEZONE);
            
            if (!$this->timezoneService->isValidTimezone($timezone)) {
                return response()->json([
                    'error' => 'Invalid timezone provided.',
                    'supported_timezones' => $this->timezoneService->getSupportedTimezones()
                ], 400);
            }

            $events = $this->eventService->getUpcomingEvents($timezone);

            return response()->json([
                'success' => true,
                'data' => $events,
                'timezone' => $timezone,
                'total' => $events->count()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/events",
     *     summary="Create a new event",
     *     description="Create a new event with validation for all required fields",
     *     tags={"Events"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "location", "start_time", "end_time", "max_capacity"},
     *             @OA\Property(property="name", type="string", example="Tech Conference 2024"),
     *             @OA\Property(property="location", type="string", example="Mumbai Convention Center"),
     *             @OA\Property(property="start_time", type="string", format="date-time", example="2024-12-01T09:00:00+05:30"),
     *             @OA\Property(property="end_time", type="string", format="date-time", example="2024-12-01T17:00:00+05:30"),
     *             @OA\Property(property="max_capacity", type="integer", example=500)
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Event created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Event created successfully."),
     *             @OA\Property(property="data", ref="#/components/schemas/Event")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function store(CreateEventRequest $request): JsonResponse
    {
        try {
            $event = $this->eventService->createEvent($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Event created successfully.',
                'data' => $event
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Get(
     *     path="/events/{id}",
     *     summary="Get event details",
     *     description="Retrieve detailed information about a specific event including statistics",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Event ID",
     *         required=true,
     *         @OA\Schema(type="integer", format="int64", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="timezone",
     *         in="query",
     *         description="Timezone for time conversion (default: Asia/Kolkata)",
     *         required=false,
     *         @OA\Schema(type="string", example="America/New_York")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", ref="#/components/schemas/Event"),
     *             @OA\Property(property="stats", ref="#/components/schemas/EventStats"),
     *             @OA\Property(property="timezone", type="string", example="America/New_York")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Event not found",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function show(Request $request, string $id): JsonResponse
    {
        try {
            $event = $this->eventService->getEventById((int) $id);
            
            if (!$event) {
                return response()->json([
                    'success' => false,
                    'error' => 'Event not found.'
                ], 404);
            }

            $timezone = $request->query('timezone', TimezoneService::DEFAULT_TIMEZONE);
            
            if (!$this->timezoneService->isValidTimezone($timezone)) {
                return response()->json([
                    'error' => 'Invalid timezone provided.',
                    'supported_timezones' => $this->timezoneService->getSupportedTimezones()
                ], 400);
            }

            $event = $this->timezoneService->convertEventTimes(collect([$event]), $timezone)->first();

            $stats = $this->eventService->getEventStats($event->id);

            return response()->json([
                'success' => true,
                'data' => $event,
                'stats' => $stats,
                'timezone' => $timezone
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Post(
     *     path="/events/{id}/register",
     *     summary="Register attendee for event",
     *     description="Register a new attendee for a specific event with duplicate prevention and capacity checking",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Event ID",
     *         required=true,
     *         @OA\Schema(type="integer", format="int64", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email"},
     *             @OA\Property(property="name", type="string", example="John Doe"),
     *             @OA\Property(property="email", type="string", format="email", example="john.doe@example.com")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Attendee registered successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Successfully registered for the event."),
     *             @OA\Property(property="data", ref="#/components/schemas/Attendee")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Registration failed (event full, past event, duplicate email)",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function register(Request $request, string $id): JsonResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255'
            ]);

            $attendee = $this->eventService->registerAttendee(
                (int) $id,
                $request->only(['name', 'email'])
            );

            return response()->json([
                'success' => true,
                'message' => 'Successfully registered for the event.',
                'data' => $attendee
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'error' => 'Validation failed.',
                'details' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * @OA\Get(
     *     path="/events/{id}/attendees",
     *     summary="Get event attendees",
     *     description="Retrieve paginated list of attendees for a specific event",
     *     tags={"Events"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="Event ID",
     *         required=true,
     *         @OA\Schema(type="integer", format="int64", example=1)
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of attendees per page (default: 15)",
     *         required=false,
     *         @OA\Schema(type="integer", example=15)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number (default: 1)",
     *         required=false,
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful response",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Attendee")),
     *             @OA\Property(property="pagination", ref="#/components/schemas/Pagination")
     *         )
     *     ),
     *     @OA\Response(
     *         response=400,
     *         description="Event not found",
     *         @OA\JsonContent(ref="#/components/schemas/Error")
     *     )
     * )
     */
    public function attendees(Request $request, string $id): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 15);
            $attendees = $this->eventService->getEventAttendees((int) $id, $perPage);

            return response()->json([
                'success' => true,
                'data' => $attendees->items(),
                'pagination' => [
                    'current_page' => $attendees->currentPage(),
                    'per_page' => $attendees->perPage(),
                    'total' => $attendees->total(),
                    'last_page' => $attendees->lastPage(),
                    'has_more' => $attendees->hasMorePages()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }
}
