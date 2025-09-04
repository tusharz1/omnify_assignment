export function Footer() {
  return (
    <footer className="border-t bg-background">
      <div className="container py-8">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
          <div>
            <h3 className="text-lg font-semibold mb-4">EventManager</h3>
            <p className="text-muted-foreground text-sm">
              A comprehensive event management system built with Next.js and Laravel.
            </p>
          </div>
          
          <div>
            <h4 className="text-sm font-semibold mb-4">Features</h4>
            <ul className="space-y-2 text-sm text-muted-foreground">
              <li>Event Creation & Management</li>
              <li>Attendee Registration</li>
              <li>Timezone Support</li>
              <li>Real-time Updates</li>
            </ul>
          </div>
          
          <div>
            <h4 className="text-sm font-semibold mb-4">Support</h4>
            <ul className="space-y-2 text-sm text-muted-foreground">
              <li>Documentation</li>
              <li>API Reference</li>
              <li>Contact Support</li>
              <li>GitHub Repository</li>
            </ul>
          </div>
        </div>
        
        <div className="border-t mt-8 pt-8 text-center text-sm text-muted-foreground">
          <p>&copy; 2024 EventManager. Built with ❤️ using Next.js and Laravel.</p>
        </div>
      </div>
    </footer>
  );
}

