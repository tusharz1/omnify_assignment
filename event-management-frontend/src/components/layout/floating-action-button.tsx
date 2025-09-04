'use client';

import { AddEventDialog } from '@/components/events/add-event-dialog';

export function FloatingActionButton() {
  const handleSuccess = () => {
    // Success is handled by the dialog itself
  };

  return (
    <div className="fixed bottom-6 right-6 z-50 md:hidden">
      <AddEventDialog onSuccess={handleSuccess} />
    </div>
  );
}
