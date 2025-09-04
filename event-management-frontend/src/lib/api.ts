import axios, { AxiosInstance, AxiosResponse } from 'axios';
import {
  Event,
  Attendee,
  CreateEventRequest,
  RegisterAttendeeRequest,
  EventsListResponse,
  EventDetailsResponse,
  AttendeesListResponse,
  ApiResponse,
  Timezone,
} from '@/types';

class ApiClient {
  private client: AxiosInstance;

  constructor() {
    this.client = axios.create({
      baseURL: process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api',
      timeout: 10000,
      headers: {
        'Content-Type': 'application/json',
      },
    });

    // Request interceptor
    this.client.interceptors.request.use(
      (config) => {
        console.log(`Making ${config.method?.toUpperCase()} request to ${config.url}`);
        return config;
      },
      (error) => {
        console.error('Request error:', error);
        return Promise.reject(error);
      }
    );

    // Response interceptor
    this.client.interceptors.response.use(
      (response: AxiosResponse) => {
        console.log(`Response received: ${response.status} ${response.config.url}`);
        return response;
      },
      (error) => {
        console.error('Response error:', error.response?.data || error.message);
        return Promise.reject(error);
      }
    );
  }

  // Events API
  async getEvents(timezone: Timezone = 'Asia/Kolkata'): Promise<EventsListResponse> {
    const response = await this.client.get('/events', {
      params: { timezone },
    });
    return response.data;
  }

  async getEventById(id: number, timezone: Timezone = 'Asia/Kolkata'): Promise<EventDetailsResponse> {
    const response = await this.client.get(`/events/${id}`, {
      params: { timezone },
    });
    return response.data;
  }

  async createEvent(eventData: CreateEventRequest): Promise<ApiResponse<Event>> {
    const response = await this.client.post('/events', eventData);
    return response.data;
  }

  // Attendees API
  async registerAttendee(eventId: number, attendeeData: RegisterAttendeeRequest): Promise<ApiResponse<Attendee>> {
    const response = await this.client.post(`/events/${eventId}/register`, attendeeData);
    return response.data;
  }

  async getEventAttendees(
    eventId: number,
    page: number = 1,
    perPage: number = 15
  ): Promise<AttendeesListResponse> {
    const response = await this.client.get(`/events/${eventId}/attendees`, {
      params: { page, per_page: perPage },
    });
    return response.data;
  }

  // Utility methods
  async checkHealth(): Promise<boolean> {
    try {
      await this.client.get('/health');
      return true;
    } catch {
      return false;
    }
  }
}

// Create and export a singleton instance
export const apiClient = new ApiClient();
export default apiClient;

