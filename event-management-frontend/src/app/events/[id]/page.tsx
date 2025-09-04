'use client';

import { useState, useEffect, useCallback } from 'react';
import { useParams, useRouter } from 'next/navigation';
import { Event, EventStats } from '@/types';
import { apiClient } from '@/lib/api';
import { EventDetails } from '@/components/events/event-details';
import { TimezoneSelector } from '@/components/events/timezone-selector';
import { Button } from '@/components/ui/button';
import { ArrowLeft, RefreshCw, Loader2 } from 'lucide-react';
import { toast } from 'sonner';
import { useTimezone } from '@/hooks/use-timezone';

export default function EventDetailsPage() {
  const params = useParams();
  const router = useRouter();
  const eventId = parseInt(params.id as string);

  const [event, setEvent] = useState<Event | null>(null);
  const [stats, setStats] = useState<EventStats | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const { timezone, setTimezone } = useTimezone();

  const fetchEventDetails = useCallback(async () => {
    try {
      setLoading(true);
      setError(null);
      
      const response = await apiClient.getEventById(eventId, timezone);
      
      if (response.success) {
        setEvent(response.data);
        setStats(response.stats);
      } else {
        setError('Failed to fetch event details');
        toast.error('Failed to fetch event details');
      }
    } catch (err) {
      const errorMessage = err instanceof Error ? err.message : 'An error occurred';
      setError(errorMessage);
      toast.error('Failed to fetch event details: ' + errorMessage);
    } finally {
      setLoading(false);
    }
  }, [eventId, timezone]);

  useEffect(() => {
    if (eventId) {
      fetchEventDetails();
    }
  }, [eventId, fetchEventDetails]);

  const handleRegistrationSuccess = () => {
    // Refresh event details to update statistics
    fetchEventDetails();
  };

  if (loading) {
    return (
      <div className="container py-8">
        <div className="flex items-center justify-between mb-8">
          <div className="flex items-center space-x-4">
            <Button variant="outline" onClick={() => router.back()}>
              <ArrowLeft className="h-4 w-4 mr-2" />
              Back
            </Button>
            <div>
              <h1 className="text-3xl font-bold">Loading Event...</h1>
              <p className="text-muted-foreground">Please wait while we fetch the event details</p>
            </div>
          </div>
          <div className="flex items-center space-x-4">
            <TimezoneSelector value={timezone} onValueChange={setTimezone} />
            <Button variant="outline" disabled>
              <RefreshCw className="h-4 w-4 mr-2" />
              Refresh
            </Button>
          </div>
        </div>
        
        <div className="flex items-center justify-center py-12">
          <Loader2 className="h-8 w-8 animate-spin" />
        </div>
      </div>
    );
  }

  if (error || !event || !stats) {
    return (
      <div className="container py-8">
        <div className="flex items-center justify-between mb-8">
          <div className="flex items-center space-x-4">
            <Button variant="outline" onClick={() => router.back()}>
              <ArrowLeft className="h-4 w-4 mr-2" />
              Back
            </Button>
            <div>
              <h1 className="text-3xl font-bold">Event Not Found</h1>
              <p className="text-muted-foreground">The requested event could not be found</p>
            </div>
          </div>
          <div className="flex items-center space-x-4">
            <TimezoneSelector value={timezone} onValueChange={setTimezone} />
            <Button variant="outline" onClick={fetchEventDetails}>
              <RefreshCw className="h-4 w-4 mr-2" />
              Refresh
            </Button>
          </div>
        </div>
        
        <div className="text-center py-12">
          <h3 className="text-lg font-semibold mb-2">Event Not Found</h3>
          <p className="text-muted-foreground mb-4">
            {error || 'The event you are looking for does not exist or has been removed.'}
          </p>
          <div className="flex justify-center space-x-4">
            <Button onClick={() => router.back()}>
              <ArrowLeft className="h-4 w-4 mr-2" />
              Go Back
            </Button>
            <Button variant="outline" onClick={() => router.push('/')}>
              View All Events
            </Button>
          </div>
        </div>
      </div>
    );
  }

  return (
    <div className="container py-8">
      <div className="flex items-center justify-between mb-8">
        <div className="flex items-center space-x-4">
          <Button variant="outline" onClick={() => router.back()}>
            <ArrowLeft className="h-4 w-4 mr-2" />
            Back
          </Button>
          <div>
            <h1 className="text-3xl font-bold">{event.name}</h1>
            <p className="text-muted-foreground">Event Details</p>
          </div>
        </div>
        <div className="flex items-center space-x-4">
          <TimezoneSelector value={timezone} onValueChange={setTimezone} />
          <Button variant="outline" onClick={fetchEventDetails}>
            <RefreshCw className="h-4 w-4 mr-2" />
            Refresh
          </Button>
        </div>
      </div>

      <EventDetails
        event={event}
        stats={stats}
        timezone={timezone}
        onRegistrationSuccess={handleRegistrationSuccess}
      />
    </div>
  );
}
