import { format, parseISO, isValid } from 'date-fns';
import { Timezone } from '@/types';

export const formatEventDate = (dateString: string, _timezone: Timezone = 'Asia/Kolkata'): string => {
  try {
    const date = parseISO(dateString);
    if (!isValid(date)) {
      return 'Invalid Date';
    }
    
    return format(date, 'MMM dd, yyyy');
  } catch (error) {
    console.error('Error formatting date:', error);
    return 'Invalid Date';
  }
};

export const formatEventTime = (dateString: string, _timezone: Timezone = 'Asia/Kolkata'): string => {
  try {
    const date = parseISO(dateString);
    if (!isValid(date)) {
      return 'Invalid Time';
    }
    
    return format(date, 'h:mm a');
  } catch (error) {
    console.error('Error formatting time:', error);
    return 'Invalid Time';
  }
};

export const formatEventDateTime = (dateString: string, _timezone: Timezone = 'Asia/Kolkata'): string => {
  try {
    const date = parseISO(dateString);
    if (!isValid(date)) {
      return 'Invalid Date/Time';
    }
    
    return format(date, 'MMM dd, yyyy h:mm a');
  } catch (error) {
    console.error('Error formatting datetime:', error);
    return 'Invalid Date/Time';
  }
};

export const isEventUpcoming = (startTime: string): boolean => {
  try {
    const startDate = parseISO(startTime);
    return isValid(startDate) && startDate > new Date();
  } catch {
    return false;
  }
};

export const isEventPast = (endTime: string): boolean => {
  try {
    const endDate = parseISO(endTime);
    return isValid(endDate) && endDate < new Date();
  } catch {
    return false;
  }
};

export const getEventStatus = (startTime: string, endTime: string): 'upcoming' | 'ongoing' | 'past' => {
  const now = new Date();
  const start = parseISO(startTime);
  const end = parseISO(endTime);

  if (!isValid(start) || !isValid(end)) {
    return 'past';
  }

  if (now < start) {
    return 'upcoming';
  } else if (now >= start && now <= end) {
    return 'ongoing';
  } else {
    return 'past';
  }
};

export const getTimezoneLabel = (timezone: Timezone): string => {
  const timezoneMap: Record<Timezone, string> = {
    'Asia/Kolkata': 'IST',
    'America/New_York': 'ET',
    'America/Chicago': 'CT',
    'America/Denver': 'MT',
    'America/Los_Angeles': 'PT',
    'Europe/London': 'GMT',
    'Europe/Paris': 'CET',
    'Asia/Tokyo': 'JST',
    'Australia/Sydney': 'AEST',
    'UTC': 'UTC',
  };
  
  return timezoneMap[timezone] || timezone;
};
