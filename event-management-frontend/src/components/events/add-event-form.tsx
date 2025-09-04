'use client';

import { useState } from 'react';
import { useForm } from 'react-hook-form';
import { zodResolver } from '@hookform/resolvers/zod';
import { z } from 'zod';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Alert, AlertDescription } from '@/components/ui/alert';
import { Loader2, CheckCircle, XCircle, Calendar, MapPin, Users, Clock } from 'lucide-react';
import { apiClient } from '@/lib/api';
import { toast } from 'sonner';
import { useRouter } from 'next/navigation';

const addEventSchema = z.object({
  name: z.string().min(3, 'Event name must be at least 3 characters'),
  location: z.string().min(3, 'Location must be at least 3 characters'),
  start_time: z.string().min(1, 'Start time is required'),
  end_time: z.string().min(1, 'End time is required'),
  max_capacity: z.number().min(1, 'Capacity must be at least 1').max(10000, 'Capacity cannot exceed 10,000'),
}).refine((data) => {
  const startTime = new Date(data.start_time);
  const endTime = new Date(data.end_time);
  return endTime > startTime;
}, {
  message: "End time must be after start time",
  path: ["end_time"],
});

type AddEventFormData = z.infer<typeof addEventSchema>;

interface AddEventFormProps {
  onSuccess?: () => void;
  onCancel?: () => void;
}

export function AddEventForm({ onSuccess, onCancel }: AddEventFormProps) {
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submissionStatus, setSubmissionStatus] = useState<'idle' | 'success' | 'error'>('idle');
  const [errorMessage, setErrorMessage] = useState('');
  const router = useRouter();

  const {
    register,
    handleSubmit,
    formState: { errors },
    reset,
    watch,
  } = useForm<AddEventFormData>({
    resolver: zodResolver(addEventSchema),
    defaultValues: {
      max_capacity: 100,
    },
  });

  const watchedStartTime = watch('start_time');

  const onSubmit = async (data: AddEventFormData) => {
    try {
      setIsSubmitting(true);
      setSubmissionStatus('idle');
      setErrorMessage('');

      // Format the datetime strings for the API
      const formattedData = {
        ...data,
        start_time: new Date(data.start_time).toISOString(),
        end_time: new Date(data.end_time).toISOString(),
      };

      const response = await apiClient.createEvent(formattedData);

      if (response.success) {
        setSubmissionStatus('success');
        toast.success('Event created successfully!');
        reset();
        onSuccess?.();
        // Navigate to the new event details page
        if (response.data?.id) {
          router.push(`/events/${response.data.id}`);
        }
      } else {
        setSubmissionStatus('error');
        setErrorMessage(response.error || 'Failed to create event');
        toast.error(response.error || 'Failed to create event');
      }
    } catch (error) {
      setSubmissionStatus('error');
      const message = error instanceof Error ? error.message : 'Failed to create event';
      setErrorMessage(message);
      toast.error(message);
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleCancel = () => {
    reset();
    onCancel?.();
  };

  if (submissionStatus === 'success') {
    return (
      <Card>
        <CardContent className="pt-6">
          <div className="text-center">
            <CheckCircle className="h-12 w-12 text-green-500 mx-auto mb-4" />
            <h3 className="text-lg font-semibold mb-2">Event Created Successfully!</h3>
            <p className="text-muted-foreground mb-4">
              Your event has been created and is now available for attendees to register.
            </p>
            <div className="flex justify-center space-x-4">
              <Button onClick={() => setSubmissionStatus('idle')}>
                Create Another Event
              </Button>
              <Button variant="outline" onClick={() => router.push('/')}>
                View All Events
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>
    );
  }

  return (
    <Card>
      <CardHeader>
        <CardTitle className="flex items-center space-x-2">
          <Calendar className="h-5 w-5" />
          <span>Create New Event</span>
        </CardTitle>
      </CardHeader>
      <CardContent>
        <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
          {submissionStatus === 'error' && (
            <Alert variant="destructive">
              <XCircle className="h-4 w-4" />
              <AlertDescription>{errorMessage}</AlertDescription>
            </Alert>
          )}

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <Label htmlFor="name">Event Name *</Label>
              <Input
                id="name"
                {...register('name')}
                placeholder="Enter event name"
                disabled={isSubmitting}
              />
              {errors.name && (
                <p className="text-sm text-destructive">{errors.name.message}</p>
              )}
            </div>

            <div className="space-y-2">
              <Label htmlFor="location">Location *</Label>
              <div className="relative">
                <MapPin className="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="location"
                  {...register('location')}
                  placeholder="Enter event location"
                  disabled={isSubmitting}
                  className="pl-10"
                />
              </div>
              {errors.location && (
                <p className="text-sm text-destructive">{errors.location.message}</p>
              )}
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div className="space-y-2">
              <Label htmlFor="start_time">Start Time *</Label>
              <div className="relative">
                <Clock className="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="start_time"
                  type="datetime-local"
                  {...register('start_time')}
                  disabled={isSubmitting}
                  className="pl-10"
                />
              </div>
              {errors.start_time && (
                <p className="text-sm text-destructive">{errors.start_time.message}</p>
              )}
            </div>

            <div className="space-y-2">
              <Label htmlFor="end_time">End Time *</Label>
              <div className="relative">
                <Clock className="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
                <Input
                  id="end_time"
                  type="datetime-local"
                  {...register('end_time')}
                  disabled={isSubmitting}
                  className="pl-10"
                  min={watchedStartTime || undefined}
                />
              </div>
              {errors.end_time && (
                <p className="text-sm text-destructive">{errors.end_time.message}</p>
              )}
            </div>
          </div>

          <div className="space-y-2">
            <Label htmlFor="max_capacity">Maximum Capacity *</Label>
            <div className="relative">
              <Users className="absolute left-3 top-3 h-4 w-4 text-muted-foreground" />
              <Input
                id="max_capacity"
                type="number"
                {...register('max_capacity', { valueAsNumber: true })}
                placeholder="Enter maximum number of attendees"
                disabled={isSubmitting}
                className="pl-10"
                min="1"
                max="10000"
              />
            </div>
            {errors.max_capacity && (
              <p className="text-sm text-destructive">{errors.max_capacity.message}</p>
            )}
            <p className="text-xs text-muted-foreground">
              Maximum 10,000 attendees allowed
            </p>
          </div>

          <div className="flex justify-end space-x-4 pt-4">
            <Button
              type="button"
              variant="outline"
              onClick={handleCancel}
              disabled={isSubmitting}
            >
              Cancel
            </Button>
            <Button type="submit" disabled={isSubmitting}>
              {isSubmitting ? (
                <>
                  <Loader2 className="h-4 w-4 mr-2 animate-spin" />
                  Creating Event...
                </>
              ) : (
                'Create Event'
              )}
            </Button>
          </div>
        </form>
      </CardContent>
    </Card>
  );
}

