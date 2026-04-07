<?php

// namespace Database\Seeders;

// use App\Models\Post;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// use Illuminate\Database\Seeder;

// class PostSeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//          Post::factory(10)->create();

//         Post::factory()->create([
//             'title' => 'Test User',
//             'description' => 'test@example.com',
//         ]);
//     }
// }




namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 100 sample posts for pagination testing
        $titles = [
            'Getting Started with Laravel', 'Advanced Eloquent Techniques', 'Building APIs with Laravel',
            'Database Optimization Tips', 'Frontend Frameworks Integration', 'Testing Best Practices',
            'Security in Laravel Applications', 'Performance Monitoring', 'Deployment Strategies',
            'Working with Queues', 'File Upload Handling', 'Authentication Systems',
            'Authorization and Policies', 'Real-time Applications', 'Caching Strategies',
            'Database Migrations Guide', 'Seeders and Factories', 'Validation Rules',
            'Error Handling', 'Logging Best Practices', 'Working with Mail',
            'Notifications System', 'Task Scheduling', 'Package Development',
            'Laravel Mix Guide', 'Vue.js Integration', 'React with Laravel',
            'API Rate Limiting', 'OAuth Implementation', 'JWT Authentication',
            'GraphQL with Laravel', 'WebSockets Integration', 'Docker Deployment',
            'Kubernetes Orchestration', 'CI/CD Pipelines', 'Code Quality Tools',
            'PHP 8 Features', 'Composer Package Management', 'Artisan Commands',
            'Middleware Explained', 'Service Providers', 'Dependency Injection',
            'Repository Pattern', 'Observer Pattern', 'Strategy Pattern',
            'Factory Pattern', 'Singleton Pattern', 'Decorator Pattern',
            'Laravel Nova Admin', 'Laravel Backpack', 'AdminLTE Integration',
            'DataTables Integration', 'Charts and Graphs', 'PDF Generation',
            'Excel Import/Export', 'Image Processing', 'Video Streaming',
            'Payment Integration', 'Stripe Payment Gateway', 'PayPal Integration',
            'Social Login', 'Google OAuth', 'Facebook Login', 'Twitter API',
            'SMS Notifications', 'Push Notifications', 'Email Templates',
            'Multi-language Support', 'RTL Language Support', 'Currency Handling',
            'Date/Time Management', 'Timezone Support', 'Calendar Integration',
            'Event Management', 'Booking Systems', 'E-commerce Platform',
            'Inventory Management', 'Order Processing', 'Shipping Integration',
            'Tax Calculation', 'Discount Systems', 'Coupon Codes',
            'User Management', 'Role-Based Access', 'Permission Systems',
            'Audit Logging', 'Activity Feeds', 'User Profiles',
            'Content Management', 'Blog Systems', 'News Portal',
            'Forum Systems', 'Comment Systems', 'Rating and Reviews',
            'Search Functionality', 'Filtering Systems', 'Sorting Options',
            'Pagination Best Practices', 'Infinite Scroll', 'Lazy Loading',
            'Progressive Web Apps', 'Service Workers', 'Web App Manifest',
            'Mobile Responsiveness', 'Cross-browser Testing', 'Accessibility',
            'SEO Optimization', 'Meta Tags', 'Structured Data',
            'Google Analytics', 'Conversion Tracking', 'A/B Testing'
        ];

        $descriptions = [
            'Learn the fundamentals of Laravel framework and build your first application.',
            'Explore advanced Eloquent ORM features for complex database operations.',
            'Build robust REST APIs with Laravel resource controllers and transformers.',
            'Optimize your database queries for better performance and scalability.',
            'Integrate popular frontend frameworks like Vue.js and React with Laravel.',
            'Write comprehensive tests to ensure code quality and prevent regressions.',
            'Implement security best practices to protect your Laravel applications.',
            'Monitor application performance and identify bottlenecks.',
            'Deploy Laravel applications to various hosting platforms.',
            'Process background jobs efficiently with Laravel queues.',
            'Handle file uploads securely with validation and storage.',
            'Implement various authentication methods in Laravel.',
            'Control user permissions with Laravel policies and gates.',
            'Build real-time applications with Laravel Echo and WebSockets.',
            'Implement different caching strategies for optimal performance.',
            'Master database migrations for version control of your schema.',
            'Use seeders and factories to populate test data.',
            'Create custom validation rules for complex business logic.',
            'Handle errors gracefully with proper exception handling.',
            'Implement logging strategies for debugging and monitoring.',
            'Send emails with Laravel Mail and custom templates.',
            'Send notifications through multiple channels.',
            'Schedule recurring tasks with Laravel Task Scheduler.',
            'Develop reusable packages for the Laravel ecosystem.',
            'Compile assets with Laravel Mix for production.',
            'Integrate Vue.js components into Laravel applications.',
            'Use React components in Laravel Blade templates.',
            'Implement rate limiting for API endpoints.',
            'Integrate OAuth providers for social login.',
            'Secure your APIs with JWT authentication.',
            'Build GraphQL APIs with Laravel.',
            'Implement real-time features with WebSockets.',
            'Containerize Laravel applications with Docker.',
            'Orchestrate containers with Kubernetes.',
            'Set up continuous integration and deployment.',
            'Use tools like PHPStan and Psalm for code quality.',
            'Leverage PHP 8 features in Laravel applications.',
            'Manage dependencies with Composer.',
            'Create custom Artisan commands.',
            'Understand Laravel middleware flow.',
            'Register services with service providers.',
            'Use dependency injection for loose coupling.',
            'Implement repository pattern for data access.',
            'Use observer pattern for event handling.',
            'Apply strategy pattern for algorithm selection.',
            'Use factory pattern for object creation.',
            'Implement singleton pattern for shared resources.',
            'Use decorator pattern for extending functionality.',
            'Build admin panels with Laravel Nova.',
            'Create admin interfaces with Backpack.',
            'Integrate AdminLTE theme with Laravel.',
            'Implement DataTables for data presentation.',
            'Add charts and graphs to your applications.',
            'Generate PDF documents dynamically.',
            'Import and export Excel files.',
            'Process images with intervention.',
            'Stream videos in Laravel applications.',
            'Integrate payment gateways.',
            'Accept payments with Stripe.',
            'Integrate PayPal payment system.',
            'Implement social login features.',
            'Add Google OAuth authentication.',
            'Enable Facebook login.',
            'Integrate Twitter API.',
            'Send SMS notifications.',
            'Implement push notifications.',
            'Create beautiful email templates.',
            'Add multi-language support.',
            'Support right-to-left languages.',
            'Handle multiple currencies.',
            'Manage dates and times properly.',
            'Support multiple timezones.',
            'Integrate calendar functionality.',
            'Build event management systems.',
            'Create booking and reservation systems.',
            'Build e-commerce platforms.',
            'Manage inventory and stock.',
            'Process orders efficiently.',
            'Integrate shipping providers.',
            'Calculate taxes automatically.',
            'Implement discount systems.',
            'Create and manage coupon codes.',
            'Manage users and accounts.',
            'Implement role-based access control.',
            'Create permission systems.',
            'Log user activities.',
            'Build activity feeds.',
            'Create user profile systems.',
            'Build content management systems.',
            'Create blog platforms.',
            'Build news portals.',
            'Implement forum systems.',
            'Add comment functionality.',
            'Implement rating and review systems.',
            'Add search functionality.',
            'Create filtering systems.',
            'Implement sorting options.',
            'Master pagination techniques.',
            'Implement infinite scroll.',
            'Use lazy loading for performance.',
            'Build progressive web apps.',
            'Implement service workers.',
            'Create web app manifests.',
            'Make applications mobile responsive.',
            'Test across different browsers.',
            'Implement accessibility features.',
            'Optimize for search engines.',
            'Add proper meta tags.',
            'Implement structured data.',
            'Integrate Google Analytics.',
            'Track conversions.',
            'Implement A/B testing.'
        ];

        for ($i = 0; $i < 100; $i++) {
            Post::create([
                'title' => $titles[$i % count($titles)] . ' ' . ($i + 1),
                'description' => $descriptions[$i % count($descriptions)],
                'created_at' => Carbon::now()->subDays(rand(0, 365)),
                'updated_at' => Carbon::now()->subDays(rand(0, 30)),
            ]);
        }

        // Create a few specific test posts
        Post::create([
            'title' => 'Laravel Pagination Guide',
            'description' => 'Complete guide to implementing pagination in Laravel applications with real-world examples.',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        Post::create([
            'title' => 'Database Optimization',
            'description' => 'Learn how to optimize your database queries for better performance.',
            'created_at' => Carbon::now()->subDays(1),
            'updated_at' => Carbon::now()->subDays(1),
        ]);
    }
}