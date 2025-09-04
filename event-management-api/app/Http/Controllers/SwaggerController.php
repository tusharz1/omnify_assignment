<?php

namespace App\Http\Controllers;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="Event Management System API",
 *     version="1.0.0",
 *     description="A comprehensive API for managing events and attendee registrations with timezone support, pagination, and async processing.",
 *     @OA\Contact(
 *         email="admin@eventmanagement.com"
 *     ),
 *     @OA\License(
 *         name="MIT",
 *         url="https://opensource.org/licenses/MIT"
 *     )
 * )
 * 
 * @OA\Server(
 *     url="http://localhost:8000/api",
 *     description="Development server"
 * )
 * 
 * @OA\Tag(
 *     name="Events",
 *     description="Event management operations"
 * )
 * 
 * @OA\Tag(
 *     name="Attendees",
 *     description="Attendee registration and management"
 * )
 * 
 * @OA\Schema(
 *     schema="Event",
 *     type="object",
 *     required={"name", "location", "start_time", "end_time", "max_capacity"},
 *     @OA\Property(property="id", type="integer", format="int64", example=1),
 *     @OA\Property(property="name", type="string", example="Tech Conference 2024"),
 *     @OA\Property(property="location", type="string", example="Mumbai Convention Center"),
 *     @OA\Property(property="start_time", type="string", format="date-time", example="2024-12-01T09:00:00+05:30"),
 *     @OA\Property(property="end_time", type="string", format="date-time", example="2024-12-01T17:00:00+05:30"),
 *     @OA\Property(property="max_capacity", type="integer", example=500),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 * 
 * @OA\Schema(
 *     schema="Attendee",
 *     type="object",
 *     required={"name", "email"},
 *     @OA\Property(property="id", type="integer", format="int64", example=1),
 *     @OA\Property(property="event_id", type="integer", format="int64", example=1),
 *     @OA\Property(property="name", type="string", example="John Doe"),
 *     @OA\Property(property="email", type="string", format="email", example="john.doe@example.com"),
 *     @OA\Property(property="created_at", type="string", format="date-time"),
 *     @OA\Property(property="updated_at", type="string", format="date-time")
 * )
 * 
 * @OA\Schema(
 *     schema="EventStats",
 *     type="object",
 *     @OA\Property(property="total_capacity", type="integer", example=500),
 *     @OA\Property(property="registered_attendees", type="integer", example=25),
 *     @OA\Property(property="available_spots", type="integer", example=475),
 *     @OA\Property(property="is_full", type="boolean", example=false),
 *     @OA\Property(property="is_past", type="boolean", example=false),
 *     @OA\Property(property="is_upcoming", type="boolean", example=true)
 * )
 * 
 * @OA\Schema(
 *     schema="Pagination",
 *     type="object",
 *     @OA\Property(property="current_page", type="integer", example=1),
 *     @OA\Property(property="per_page", type="integer", example=15),
 *     @OA\Property(property="total", type="integer", example=100),
 *     @OA\Property(property="last_page", type="integer", example=7),
 *     @OA\Property(property="has_more", type="boolean", example=true)
 * )
 * 
 * @OA\Schema(
 *     schema="Error",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=false),
 *     @OA\Property(property="error", type="string", example="Error message description")
 * )
 * 
 * @OA\Schema(
 *     schema="Success",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Operation completed successfully")
 * )
 */
class SwaggerController extends Controller
{
    //
}
