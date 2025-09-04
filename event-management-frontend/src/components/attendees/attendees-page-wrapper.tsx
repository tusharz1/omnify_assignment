'use client';

import { Suspense } from 'react';
import { AttendeesPageContent } from './attendees-page-content';
import { Card, CardContent } from '@/components/ui/card';
import { Loader2 } from 'lucide-react';

export function AttendeesPageWrapper() {
  return (
    <Suspense
      fallback={
        <div className="container py-8">
          <div className="flex items-center justify-center py-12">
            <Card className="w-full max-w-md">
              <CardContent className="pt-6">
                <div className="flex items-center justify-center space-x-2">
                  <Loader2 className="h-6 w-6 animate-spin" />
                  <span>Loading attendees...</span>
                </div>
              </CardContent>
            </Card>
          </div>
        </div>
      }
    >
      <AttendeesPageContent />
    </Suspense>
  );
}
