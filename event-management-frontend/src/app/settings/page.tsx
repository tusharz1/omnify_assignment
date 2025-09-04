'use client';

import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { TimezoneSelector } from '@/components/events/timezone-selector';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';
import { Settings, Globe, Info, CheckCircle } from 'lucide-react';
import { useTimezone } from '@/hooks/use-timezone';
import { SUPPORTED_TIMEZONES } from '@/types';
import { toast } from 'sonner';

export default function SettingsPage() {
  const { timezone, setTimezone } = useTimezone();

  const handleTimezoneChange = (newTimezone: string) => {
    setTimezone(newTimezone as typeof timezone);
    toast.success('Timezone updated successfully');
  };

  const getCurrentTime = () => {
    try {
      return new Date().toLocaleString('en-US', {
        timeZone: timezone,
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
      });
    } catch {
      return 'Invalid timezone';
    }
  };

  return (
    <div className="container py-8">
      <div className="max-w-4xl mx-auto space-y-8">
        <div>
          <h1 className="text-3xl font-bold">Settings</h1>
          <p className="text-muted-foreground">Manage your application preferences</p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* Timezone Settings */}
          <Card>
            <CardHeader>
              <CardTitle className="flex items-center space-x-2">
                <Globe className="h-5 w-5" />
                <span>Timezone Settings</span>
              </CardTitle>
            </CardHeader>
            <CardContent className="space-y-6">
              <div>
                <p className="text-sm text-muted-foreground mb-4">
                  Select your preferred timezone for displaying event times and dates.
                </p>
                <TimezoneSelector value={timezone} onValueChange={handleTimezoneChange} />
              </div>

              <div className="p-4 bg-muted rounded-lg">
                <div className="flex items-center space-x-2 mb-2">
                  <CheckCircle className="h-4 w-4 text-green-600" />
                  <span className="text-sm font-medium">Current Time</span>
                </div>
                <p className="text-sm text-muted-foreground">
                  {getCurrentTime()}
                </p>
                <p className="text-xs text-muted-foreground mt-1">
                  Timezone: {SUPPORTED_TIMEZONES.find(tz => tz.value === timezone)?.label}
                </p>
              </div>
            </CardContent>
          </Card>

          {/* Application Info */}
          <Card>
            <CardHeader>
              <CardTitle className="flex items-center space-x-2">
                <Info className="h-5 w-5" />
                <span>Application Information</span>
              </CardTitle>
            </CardHeader>
            <CardContent className="space-y-4">
              <div className="space-y-3">
                <div className="flex justify-between items-center">
                  <span className="text-sm text-muted-foreground">Version</span>
                  <Badge variant="secondary">1.0.0</Badge>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-sm text-muted-foreground">Framework</span>
                  <Badge variant="outline">Next.js 15</Badge>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-sm text-muted-foreground">UI Library</span>
                  <Badge variant="outline">Shadcn UI</Badge>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-sm text-muted-foreground">Backend</span>
                  <Badge variant="outline">Laravel 12</Badge>
                </div>
              </div>

              <div className="pt-4 border-t">
                <h4 className="text-sm font-medium mb-2">Features</h4>
                <div className="space-y-2">
                  <div className="flex items-center space-x-2">
                    <CheckCircle className="h-4 w-4 text-green-600" />
                    <span className="text-sm">Event Management</span>
                  </div>
                  <div className="flex items-center space-x-2">
                    <CheckCircle className="h-4 w-4 text-green-600" />
                    <span className="text-sm">Attendee Registration</span>
                  </div>
                  <div className="flex items-center space-x-2">
                    <CheckCircle className="h-4 w-4 text-green-600" />
                    <span className="text-sm">Timezone Support</span>
                  </div>
                  <div className="flex items-center space-x-2">
                    <CheckCircle className="h-4 w-4 text-green-600" />
                    <span className="text-sm">Real-time Updates</span>
                  </div>
                </div>
              </div>
            </CardContent>
          </Card>
        </div>

        {/* API Information */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center space-x-2">
              <Settings className="h-5 w-5" />
              <span>API Configuration</span>
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="space-y-4">
              <div>
                <p className="text-sm text-muted-foreground mb-2">
                  Backend API Endpoint
                </p>
                <code className="text-sm bg-muted px-2 py-1 rounded">
                  {process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api'}
                </code>
              </div>
              
              <div className="flex space-x-4">
                <Button variant="outline" size="sm">
                  Test Connection
                </Button>
                <Button variant="outline" size="sm">
                  View API Docs
                </Button>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  );
}
