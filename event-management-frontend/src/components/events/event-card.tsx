'use client';

import Link from 'next/link';
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Calendar, MapPin, Users, Clock } from 'lucide-react';
import { Event } from '@/types';
import { formatEventDateTime, getEventStatus } from '@/lib/date-utils';
import { Timezone } from '@/types';
import { QuickRegisterDialog } from './quick-register-dialog';

interface EventCardProps {
  event: Event;
  timezone: Timezone;
  onRegistrationSuccess?: () => void;
}

export function EventCard({ event, timezone, onRegistrationSuccess }: EventCardProps) {
  const status = getEventStatus(event.start_time, event.end_time);
  const statusColors = {
    upcoming: 'bg-green-100 text-green-800 hover:bg-green-200',
    ongoing: 'bg-blue-100 text-blue-800 hover:bg-blue-200',
    past: 'bg-gray-100 text-gray-800 hover:bg-gray-200',
  };

  return (
    <Card className="h-full transition-all duration-200 hover:shadow-lg hover:scale-[1.02]">
      <CardHeader className="pb-3">
        <div className="flex items-start justify-between">
          <CardTitle className="text-lg font-semibold line-clamp-2">
            {event.name}
          </CardTitle>
          <Badge className={statusColors[status]}>
            {status.charAt(0).toUpperCase() + status.slice(1)}
          </Badge>
        </div>
      </CardHeader>
      
      <CardContent className="space-y-4">
        <div className="flex items-center space-x-2 text-sm text-muted-foreground">
          <MapPin className="h-4 w-4 flex-shrink-0" />
          <span className="line-clamp-1">{event.location}</span>
        </div>
        
        <div className="flex items-center space-x-2 text-sm text-muted-foreground">
          <Calendar className="h-4 w-4 flex-shrink-0" />
          <span>{formatEventDateTime(event.start_time, timezone)}</span>
        </div>
        
        <div className="flex items-center space-x-2 text-sm text-muted-foreground">
          <Clock className="h-4 w-4 flex-shrink-0" />
          <span>
            {formatEventDateTime(event.end_time, timezone)}
          </span>
        </div>
        
        <div className="flex items-center space-x-2 text-sm text-muted-foreground">
          <Users className="h-4 w-4 flex-shrink-0" />
          <span>Max {event.max_capacity} attendees</span>
        </div>
      </CardContent>
      
      <CardFooter className="pt-0">
        <div className="flex space-x-2 w-full">
          <Button asChild variant="outline" className="flex-1">
            <Link href={`/events/${event.id}`}>
              View Details
            </Link>
          </Button>
          {status === 'upcoming' && (
            <QuickRegisterDialog 
              event={event} 
              onSuccess={onRegistrationSuccess}
            />
          )}
        </div>
      </CardFooter>
    </Card>
  );
}
