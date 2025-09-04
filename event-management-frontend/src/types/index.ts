export interface Event {
  id: number;
  name: string;
  location: string;
  start_time: string;
  end_time: string;
  max_capacity: number;
  created_at: string;
  updated_at: string;
}

export interface Attendee {
  id: number;
  event_id: number;
  name: string;
  email: string;
  created_at: string;
  updated_at: string;
}

export interface EventStats {
  registered_attendees: number;
  available_spots: number;
  is_full: boolean;
  is_past: boolean;
  is_upcoming: boolean;
}

export interface Pagination {
  current_page: number;
  per_page: number;
  total: number;
  last_page: number;
  has_more: boolean;
}

export interface ApiResponse<T> {
  success: boolean;
  data?: T;
  message?: string;
  error?: string;
  details?: Record<string, string[]>;
}

export interface EventsListResponse {
  success: boolean;
  data: Event[];
  timezone: string;
  total: number;
}

export interface EventDetailsResponse {
  success: boolean;
  data: Event;
  stats: EventStats;
  timezone: string;
}

export interface AttendeesListResponse {
  success: boolean;
  data: Attendee[];
  pagination: Pagination;
}

export interface CreateEventRequest {
  name: string;
  location: string;
  start_time: string;
  end_time: string;
  max_capacity: number;
}

export interface RegisterAttendeeRequest {
  name: string;
  email: string;
}

export const SUPPORTED_TIMEZONES = [
  { value: 'Asia/Kolkata', label: 'India Standard Time (IST)' },
  { value: 'America/New_York', label: 'Eastern Time (ET)' },
  { value: 'America/Chicago', label: 'Central Time (CT)' },
  { value: 'America/Denver', label: 'Mountain Time (MT)' },
  { value: 'America/Los_Angeles', label: 'Pacific Time (PT)' },
  { value: 'Europe/London', label: 'Greenwich Mean Time (GMT)' },
  { value: 'Europe/Paris', label: 'Central European Time (CET)' },
  { value: 'Asia/Tokyo', label: 'Japan Standard Time (JST)' },
  { value: 'Australia/Sydney', label: 'Australian Eastern Time (AEST)' },
  { value: 'UTC', label: 'Coordinated Universal Time (UTC)' },
] as const;

export type Timezone = typeof SUPPORTED_TIMEZONES[number]['value'];

