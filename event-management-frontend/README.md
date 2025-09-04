# Event Management Frontend

A modern, responsive frontend application for the Event Management System built with Next.js 15, TypeScript, and Shadcn UI components.

## 🚀 Features

- **Event Management**: View and manage events with beautiful cards and detailed views
- **Attendee Registration**: Register attendees with real-time form validation
- **Attendee Management**: View and manage attendees with pagination
- **Timezone Support**: Full timezone conversion with 10 supported timezones
- **Responsive Design**: Mobile-first design that works on all devices
- **Real-time Updates**: Live data updates and error handling
- **Modern UI**: Built with Shadcn UI components and Tailwind CSS

## 🛠️ Tech Stack

- **Framework**: Next.js 15 with App Router
- **Language**: TypeScript
- **Styling**: Tailwind CSS
- **UI Components**: Shadcn UI
- **Forms**: React Hook Form with Zod validation
- **HTTP Client**: Axios
- **Icons**: Lucide React
- **Date Handling**: date-fns

## 📋 Prerequisites

- Node.js 18+ 
- npm or yarn
- Backend API running (Laravel backend)

## 🚀 Getting Started

### 1. Install Dependencies

```bash
npm install
```

### 2. Environment Configuration

Create a `.env.local` file in the root directory:

```env
# Backend API URL
NEXT_PUBLIC_API_URL=http://localhost:8000/api

# Application Settings
NEXT_PUBLIC_APP_NAME=EventManager
NEXT_PUBLIC_APP_VERSION=1.0.0

# Default Timezone
NEXT_PUBLIC_DEFAULT_TIMEZONE=Asia/Kolkata
```

### 3. Start the Development Server

```bash
npm run dev
```

Open [http://localhost:3000](http://localhost:3000) in your browser.

## 📱 Pages & Features

### Home Page (`/`)
- **Event Cards**: Beautiful cards displaying event information
- **Timezone Selector**: Switch between different timezones
- **Real-time Updates**: Refresh events data
- **Responsive Grid**: Adapts to different screen sizes

### Event Details (`/events/[id]`)
- **Event Information**: Complete event details with statistics
- **Registration Form**: Real-time attendee registration
- **Capacity Management**: Visual capacity indicators
- **Status Badges**: Event status (upcoming, ongoing, past)

### Attendees Page (`/attendees`)
- **Event Selection**: Choose which event's attendees to view
- **Attendees Table**: Paginated table with attendee information
- **Search & Filter**: Find specific attendees
- **Export Options**: Download attendee lists

### Settings Page (`/settings`)
- **Timezone Management**: Set your preferred timezone
- **Application Info**: Version and feature information
- **API Configuration**: Backend connection settings

## 🎨 UI Components

### Built with Shadcn UI
- **Cards**: Event cards and information displays
- **Forms**: Registration and settings forms
- **Tables**: Attendees listing with pagination
- **Buttons**: Action buttons and navigation
- **Dialogs**: Modals and confirmations
- **Badges**: Status indicators and labels
- **Alerts**: Error and success messages

### Responsive Design
- **Mobile First**: Optimized for mobile devices
- **Breakpoints**: sm, md, lg, xl responsive breakpoints
- **Flexible Layouts**: Adapts to different screen sizes
- **Touch Friendly**: Optimized for touch interactions

## 🌍 Timezone Support

The application supports 10 major timezones:

- **Asia/Kolkata** - India Standard Time (Default)
- **America/New_York** - Eastern Time
- **America/Chicago** - Central Time
- **America/Denver** - Mountain Time
- **America/Los_Angeles** - Pacific Time
- **Europe/London** - Greenwich Mean Time
- **Europe/Paris** - Central European Time
- **Asia/Tokyo** - Japan Standard Time
- **Australia/Sydney** - Australian Eastern Time
- **UTC** - Coordinated Universal Time

## 🔧 API Integration

### Backend Communication
- **RESTful API**: Communicates with Laravel backend
- **Error Handling**: Comprehensive error management
- **Loading States**: User-friendly loading indicators
- **Retry Logic**: Automatic retry on failed requests

### Endpoints Used
- `GET /api/events` - Fetch all events
- `GET /api/events/{id}` - Get event details
- `POST /api/events/{id}/register` - Register attendee
- `GET /api/events/{id}/attendees` - Get event attendees

## 📱 Mobile Responsiveness

### Breakpoints
- **Mobile**: < 640px (sm)
- **Tablet**: 640px - 1024px (md)
- **Desktop**: > 1024px (lg)

### Mobile Features
- **Touch Navigation**: Optimized for touch devices
- **Responsive Tables**: Horizontal scroll on small screens
- **Stacked Layouts**: Vertical stacking on mobile
- **Full-width Buttons**: Easy-to-tap buttons

## 🎯 Key Features

### Event Management
- View all upcoming events
- Detailed event information
- Real-time capacity tracking
- Event status indicators

### Attendee Management
- Register new attendees
- View attendee lists
- Pagination support
- Search and filter

### User Experience
- Intuitive navigation
- Loading states
- Error handling
- Success feedback
- Responsive design
