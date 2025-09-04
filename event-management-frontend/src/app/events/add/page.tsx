'use client';

import { useRouter } from 'next/navigation';
import { Button } from '@/components/ui/button';
import { ArrowLeft } from 'lucide-react';
import { AddEventForm } from '@/components/events/add-event-form';

export default function AddEventPage() {
  const router = useRouter();

  const handleSuccess = () => {
    // The form will handle navigation to the new event
  };

  const handleCancel = () => {
    router.push('/');
  };

  return (
    <div className="container py-8">
      <div className="max-w-2xl mx-auto">
        <div className="flex items-center space-x-4 mb-8">
          <Button variant="outline" onClick={() => router.back()}>
            <ArrowLeft className="h-4 w-4 mr-2" />
            Back
          </Button>
          <div>
            <h1 className="text-3xl font-bold">Create New Event</h1>
            <p className="text-muted-foreground">Fill in the details to create a new event</p>
          </div>
        </div>

        <AddEventForm onSuccess={handleSuccess} onCancel={handleCancel} />
      </div>
    </div>
  );
}
