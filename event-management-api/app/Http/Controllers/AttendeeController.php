<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterAttendeeRequest;
use App\Services\EventService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendeeController extends Controller
{
    public function __construct(
        private EventService $eventService
    ) {}

    /**
     * Register an attendee for an event.
     */
    public function store(RegisterAttendeeRequest $request, string $eventId): JsonResponse
    {
        try {
            $attendee = $this->eventService->registerAttendee(
                (int) $eventId,
                $request->validated()
            );

            return response()->json([
                'success' => true,
                'message' => 'Successfully registered for the event.',
                'data' => $attendee
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 400);
        }
    }

    /**
     * Get attendees for an event with pagination.
     */
    public function index(Request $request, string $eventId): JsonResponse
    {
        try {
            $perPage = $request->query('per_page', 15);
            $attendees = $this->eventService->getEventAttendees((int) $eventId, $perPage);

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
