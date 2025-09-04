'use client';

import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Calendar, MapPin, Clock, Users, UserCheck } from 'lucide-react';
import { Event, EventStats, Timezone } from '@/types';
import { formatEventDateTime, getEventStatus } from '@/lib/date-utils';
import { RegistrationForm } from './registration-form';

interface EventDetailsProps {
  event: Event;
  stats: EventStats;
  timezone: Timezone;
  onRegistrationSuccess?: () => void;
}

export function EventDetails({ event, stats, timezone, onRegistrationSuccess }: EventDetailsProps) {
  const status = getEventStatus(event.start_time, event.end_time);
  const statusColors = {
    upcoming: 'bg-green-100 text-green-800 hover:bg-green-200',
    ongoing: 'bg-blue-100 text-blue-800 hover:bg-blue-200',
    past: 'bg-gray-100 text-gray-800 hover:bg-gray-200',
  };

  const isRegistrationOpen = status === 'upcoming' && !stats.is_full;

  return (
    <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
      {/* Event Information */}
      <div className="lg:col-span-2 space-y-6">
        <Card>
          <CardHeader>
            <div className="flex items-start justify-between">
              <div>
                <CardTitle className="text-2xl mb-2">{event.name}</CardTitle>
                <Badge className={statusColors[status]}>
                  {status.charAt(0).toUpperCase() + status.slice(1)}
                </Badge>
              </div>
            </div>
          </CardHeader>
          <CardContent className="space-y-6">
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div className="flex items-center space-x-3">
                <MapPin className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-sm font-medium">Location</p>
                  <p className="text-sm text-muted-foreground">{event.location}</p>
                </div>
              </div>
              
              <div className="flex items-center space-x-3">
                <Calendar className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-sm font-medium">Start Time</p>
                  <p className="text-sm text-muted-foreground">
                    {formatEventDateTime(event.start_time, timezone)}
                  </p>
                </div>
              </div>
              
              <div className="flex items-center space-x-3">
                <Clock className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-sm font-medium">End Time</p>
                  <p className="text-sm text-muted-foreground">
                    {formatEventDateTime(event.end_time, timezone)}
                  </p>
                </div>
              </div>
              
              <div className="flex items-center space-x-3">
                <Users className="h-5 w-5 text-muted-foreground" />
                <div>
                  <p className="text-sm font-medium">Capacity</p>
                  <p className="text-sm text-muted-foreground">
                    {event.max_capacity} attendees
                  </p>
                </div>
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Event Statistics */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center space-x-2">
              <UserCheck className="h-5 w-5" />
              <span>Event Statistics</span>
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div className="text-center p-4 bg-muted rounded-lg">
                <p className="text-2xl font-bold text-primary">{stats.registered_attendees}</p>
                <p className="text-sm text-muted-foreground">Registered</p>
              </div>
              <div className="text-center p-4 bg-muted rounded-lg">
                <p className="text-2xl font-bold text-green-600">{stats.available_spots}</p>
                <p className="text-sm text-muted-foreground">Available</p>
              </div>
              <div className="text-center p-4 bg-muted rounded-lg">
                <p className="text-2xl font-bold text-orange-600">
                  {Math.round((stats.registered_attendees / event.max_capacity) * 100)}%
                </p>
                <p className="text-sm text-muted-foreground">Capacity</p>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Registration Form */}
      <div className="lg:col-span-1">
        {isRegistrationOpen ? (
          <RegistrationForm eventId={event.id} onSuccess={onRegistrationSuccess} />
        ) : (
          <Card>
            <CardHeader>
              <CardTitle>Registration</CardTitle>
            </CardHeader>
            <CardContent>
              {stats.is_full ? (
                <div className="text-center py-6">
                  <Users className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
                  <h3 className="text-lg font-semibold mb-2">Event Full</h3>
                  <p className="text-muted-foreground">
                    This event has reached its maximum capacity.
                  </p>
                </div>
              ) : status === 'past' ? (
                <div className="text-center py-6">
                  <Clock className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
                  <h3 className="text-lg font-semibold mb-2">Event Ended</h3>
                  <p className="text-muted-foreground">
                    Registration is closed as this event has already ended.
                  </p>
                </div>
              ) : (
                <div className="text-center py-6">
                  <Calendar className="h-12 w-12 mx-auto text-muted-foreground mb-4" />
                  <h3 className="text-lg font-semibold mb-2">Registration Closed</h3>
                  <p className="text-muted-foreground">
                    Registration is not available at this time.
                  </p>
                </div>
              )}
            </CardContent>
          </Card>
        )}
      </div>
    </div>
  );
}
