'use client';

import { useState, useEffect, useCallback } from 'react';
import { useSearchParams, useRouter } from 'next/navigation';
import { Attendee, Pagination, Event } from '@/types';
import { apiClient } from '@/lib/api';
import { AttendeesTable } from '@/components/attendees/attendees-table';
import { AttendeesPagination } from '@/components/attendees/attendees-pagination';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Users, RefreshCw, Calendar } from 'lucide-react';
import { toast } from 'sonner';

export function AttendeesPageContent() {
  const searchParams = useSearchParams();
  const router = useRouter();
  
  const [attendees, setAttendees] = useState<Attendee[]>([]);
  const [pagination, setPagination] = useState<Pagination | null>(null);
  const [events, setEvents] = useState<Event[]>([]);
  const [selectedEventId, setSelectedEventId] = useState<string>('');
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const currentPage = parseInt(searchParams.get('page') || '1');
  const perPage = parseInt(searchParams.get('per_page') || '15');

  const fetchEvents = useCallback(async () => {
    try {
      const response = await apiClient.getEvents();
      if (response.success) {
        setEvents(response.data);
        // Set first event as default if none selected
        if (response.data.length > 0 && !selectedEventId) {
          setSelectedEventId(response.data[0].id.toString());
        }
      }
    } catch (err) {
      console.error('Failed to fetch events:', err);
    }
  }, [selectedEventId]);

  const fetchAttendees = useCallback(async () => {
    if (!selectedEventId) return;

    try {
      setLoading(true);
      setError(null);
      
      const response = await apiClient.getEventAttendees(
        parseInt(selectedEventId),
        currentPage,
        perPage
      );
      
      if (response.success) {
        setAttendees(response.data);
        setPagination(response.pagination);
      } else {
        setError('Failed to fetch attendees');
        toast.error('Failed to fetch attendees');
      }
    } catch (err) {
      const errorMessage = err instanceof Error ? err.message : 'An error occurred';
      setError(errorMessage);
      toast.error('Failed to fetch attendees: ' + errorMessage);
    } finally {
      setLoading(false);
    }
  }, [selectedEventId, currentPage, perPage]);

  useEffect(() => {
    fetchEvents();
  }, [fetchEvents]);

  useEffect(() => {
    if (selectedEventId) {
      fetchAttendees();
    }
  }, [selectedEventId, fetchAttendees]);

  const handleEventChange = (eventId: string) => {
    setSelectedEventId(eventId);
    // Reset to first page when changing events
    const newSearchParams = new URLSearchParams(searchParams);
    newSearchParams.set('page', '1');
    router.push(`/attendees?${newSearchParams.toString()}`);
  };

  const handlePageChange = (page: number) => {
    const newSearchParams = new URLSearchParams(searchParams);
    newSearchParams.set('page', page.toString());
    router.push(`/attendees?${newSearchParams.toString()}`);
  };

  const handlePerPageChange = (newPerPage: number) => {
    const newSearchParams = new URLSearchParams(searchParams);
    newSearchParams.set('per_page', newPerPage.toString());
    newSearchParams.set('page', '1'); // Reset to first page
    router.push(`/attendees?${newSearchParams.toString()}`);
  };

  const handleRefresh = () => {
    fetchAttendees();
  };

  const selectedEvent = events.find(event => event.id.toString() === selectedEventId);

  if (events.length === 0) {
    return (
      <div className="container py-8">
        <div className="flex items-center justify-between mb-8">
          <div>
            <h1 className="text-3xl font-bold">Attendees</h1>
            <p className="text-muted-foreground">Manage event attendees</p>
          </div>
        </div>
        
        <div className="text-center py-12">
          <Calendar className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
          <h3 className="text-lg font-semibold mb-2">No events found</h3>
          <p className="text-muted-foreground mb-4">
            There are no events available to view attendees.
          </p>
          <Button onClick={() => router.push('/')}>
            View Events
          </Button>
        </div>
      </div>
    );
  }

  return (
    <div className="container py-8">
      <div className="flex items-center justify-between mb-8">
        <div>
          <h1 className="text-3xl font-bold">Attendees</h1>
          <p className="text-muted-foreground">Manage event attendees</p>
        </div>
        <Button variant="outline" onClick={handleRefresh} disabled={loading}>
          <RefreshCw className={`h-4 w-4 mr-2 ${loading ? 'animate-spin' : ''}`} />
          Refresh
        </Button>
      </div>

      <div className="space-y-6">
        {/* Event Selection */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center space-x-2">
              <Users className="h-5 w-5" />
              <span>Select Event</span>
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="flex items-center space-x-4">
              <Select value={selectedEventId} onValueChange={handleEventChange}>
                <SelectTrigger className="w-[400px]">
                  <SelectValue placeholder="Select an event" />
                </SelectTrigger>
                <SelectContent>
                  {events.map((event) => (
                    <SelectItem key={event.id} value={event.id.toString()}>
                      {event.name} - {event.location}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>
          </CardContent>
        </Card>

        {/* Event Info */}
        {selectedEvent && (
          <Card>
            <CardHeader>
              <CardTitle>Event Information</CardTitle>
            </CardHeader>
            <CardContent>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <p className="text-sm font-medium text-muted-foreground">Event Name</p>
                  <p className="text-lg font-semibold">{selectedEvent.name}</p>
                </div>
                <div>
                  <p className="text-sm font-medium text-muted-foreground">Location</p>
                  <p className="text-lg font-semibold">{selectedEvent.location}</p>
                </div>
                <div>
                  <p className="text-sm font-medium text-muted-foreground">Capacity</p>
                  <p className="text-lg font-semibold">{selectedEvent.max_capacity} attendees</p>
                </div>
              </div>
            </CardContent>
          </Card>
        )}

        {/* Attendees Table */}
        {error ? (
          <Card>
            <CardContent className="pt-6">
              <div className="text-center py-12">
                <Users className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
                <h3 className="text-lg font-semibold mb-2">Failed to load attendees</h3>
                <p className="text-muted-foreground mb-4">{error}</p>
                <Button onClick={handleRefresh}>
                  <RefreshCw className="h-4 w-4 mr-2" />
                  Try Again
                </Button>
              </div>
            </CardContent>
          </Card>
        ) : (
          <>
            <AttendeesTable attendees={attendees} loading={loading} />
            {pagination && (
              <AttendeesPagination
                pagination={pagination}
                onPageChange={handlePageChange}
                onPerPageChange={handlePerPageChange}
                loading={loading}
              />
            )}
          </>
        )}
      </div>
    </div>
  );
}
