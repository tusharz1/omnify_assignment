'use client';

import { useState, useEffect, useCallback } from 'react';
import { Event } from '@/types';
import { apiClient } from '@/lib/api';
import { EventCard } from '@/components/events/event-card';
import { TimezoneSelector } from '@/components/events/timezone-selector';
import { EventsLoading } from '@/components/events/events-loading';
import { Button } from '@/components/ui/button';
import { Calendar, RefreshCw } from 'lucide-react';
import { toast } from 'sonner';
import { useTimezone } from '@/hooks/use-timezone';

export default function HomePage() {
  const [events, setEvents] = useState<Event[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const { timezone, setTimezone } = useTimezone();

  const fetchEvents = useCallback(async () => {
    try {
      setLoading(true);
      setError(null);
      const response = await apiClient.getEvents(timezone);
      
      if (response.success) {
        setEvents(response.data);
      } else {
        setError('Failed to fetch events');
        toast.error('Failed to fetch events');
      }
    } catch (err) {
      const errorMessage = err instanceof Error ? err.message : 'An error occurred';
      setError(errorMessage);
      toast.error('Failed to fetch events: ' + errorMessage);
    } finally {
      setLoading(false);
    }
  }, [timezone]);

  useEffect(() => {
    fetchEvents();
  }, [fetchEvents]);

  const handleRefresh = () => {
    fetchEvents();
  };

  const handleRegistrationSuccess = () => {
    // Refresh events to update any capacity changes
    fetchEvents();
  };

  if (loading) {
    return (
      <div className="container py-8">
        <div className="flex items-center justify-between mb-8">
          <div>
            <h1 className="text-3xl font-bold">Events</h1>
            <p className="text-muted-foreground">Discover and manage upcoming events</p>
          </div>
          <div className="flex items-center space-x-4">
            <TimezoneSelector value={timezone} onValueChange={setTimezone} />
            <Button variant="outline" onClick={handleRefresh} disabled>
              <RefreshCw className="h-4 w-4 mr-2" />
              Refresh
            </Button>
          </div>
        </div>
        <EventsLoading />
      </div>
    );
  }

  if (error) {
    return (
      <div className="container py-8">
        <div className="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
          <div>
            <h1 className="text-2xl sm:text-3xl font-bold">Events</h1>
            <p className="text-muted-foreground">Discover and manage upcoming events</p>
          </div>
          <div className="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
            <TimezoneSelector value={timezone} onValueChange={setTimezone} />
            <Button variant="outline" onClick={handleRefresh} className="w-full sm:w-auto">
              <RefreshCw className="h-4 w-4 mr-2" />
              Refresh
            </Button>
          </div>
        </div>
        
        <div className="text-center py-12">
          <Calendar className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
          <h3 className="text-lg font-semibold mb-2">Failed to load events</h3>
          <p className="text-muted-foreground mb-4">{error}</p>
          <Button onClick={handleRefresh}>
            <RefreshCw className="h-4 w-4 mr-2" />
            Try Again
          </Button>
        </div>
      </div>
    );
  }

  return (
    <div className="container py-8">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
        <div>
          <h1 className="text-2xl sm:text-3xl font-bold">Events</h1>
          <p className="text-muted-foreground">
            Discover and manage upcoming events ({events.length} found)
          </p>
        </div>
        <div className="flex flex-col sm:flex-row items-stretch sm:items-center space-y-2 sm:space-y-0 sm:space-x-4">
          <TimezoneSelector value={timezone} onValueChange={setTimezone} />
          <Button variant="outline" onClick={handleRefresh} className="w-full sm:w-auto">
            <RefreshCw className="h-4 w-4 mr-2" />
            Refresh
          </Button>
        </div>
      </div>

      {events.length === 0 ? (
        <div className="text-center py-12">
          <Calendar className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
          <h3 className="text-lg font-semibold mb-2">No events found</h3>
          <p className="text-muted-foreground">
            There are no upcoming events at the moment. Check back later!
          </p>
        </div>
      ) : (
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
          {events.map((event) => (
            <EventCard 
              key={event.id} 
              event={event} 
              timezone={timezone} 
              onRegistrationSuccess={handleRegistrationSuccess}
            />
          ))}
        </div>
      )}
    </div>
  );
}