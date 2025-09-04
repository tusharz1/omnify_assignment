'use client';

import { useState, useEffect } from 'react';
import { Timezone, SUPPORTED_TIMEZONES } from '@/types';

const TIMEZONE_STORAGE_KEY = 'event-manager-timezone';

export function useTimezone() {
  const [timezone, setTimezone] = useState<Timezone>('Asia/Kolkata');

  useEffect(() => {
    // Load timezone from localStorage on mount
    const stored = localStorage.getItem(TIMEZONE_STORAGE_KEY);
    if (stored && SUPPORTED_TIMEZONES.some(tz => tz.value === stored)) {
      setTimezone(stored as Timezone);
    }
  }, []);

  const updateTimezone = (newTimezone: Timezone) => {
    setTimezone(newTimezone);
    localStorage.setItem(TIMEZONE_STORAGE_KEY, newTimezone);
  };

  return {
    timezone,
    setTimezone: updateTimezone,
  };
}

