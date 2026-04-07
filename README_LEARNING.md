# Minimal Laravel Blog - User Management Learning Project

This is a minimal Laravel project designed for learning the fundamentals of displaying users with pagination.

## 🚀 Quick Start

1. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Setup environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Run migrations and seed data:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Start the development server:**
   ```bash
   php artisan serve
   ```

5. **Visit the application:**
   - Main page: `http://localhost:8000`
   - Users page: `http://localhost:8000/users`

## 📚 What You'll Learn

### Core Concepts Covered:

1. **Basic Routing** - How to define routes in `routes/web.php`
2. **Controller Basics** - Simple controller with request handling
3. **Database Queries** - Basic Eloquent queries with search
4. **Pagination** - Laravel's built-in pagination system
5. **Blade Templates** - Basic templating with loops and conditionals
6. **Form Handling** - GET forms for search functionality
7. **Seeders** - Populating test data

### Key Files to Study:

```
app/Http/Controllers/UserController.php  # Controller logic
routes/web.php                         # Route definitions
resources/views/users/index.blade.php  # Main view template
database/seeders/DatabaseSeeder.php    # Test data creation
```

## 🔍 Features Demonstrated

- ✅ **Search Functionality** - Search users by name or email
- ✅ **Pagination** - 10 users per page with navigation
- ✅ **Clean UI** - Simple, responsive design
- ✅ **Results Counter** - Shows current page info
- ✅ **Empty States** - Helpful messages when no results
- ✅ **Query Parameters** - Search persists across pages

## 🎯 Learning Path

1. **Start Here:** Visit `/users` and explore the interface
2. **Try Searching:** Search for "John" or "example.com"
3. **Test Pagination:** Click through different pages
4. **Examine Code:** Look at each file mentioned above
5. **Experiment:** Modify the code and see what changes

## 📖 Code Walkthrough

### Controller (`UserController.php`)
```php
public function index(Request $request)
{
    $search = $request->get('search');     // Get search from URL
    $query = User::query();                // Start building query

    if ($search) {                         // Add search condition
        $query->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
    }

    $users = $query->paginate(10);         // Paginate results
    return view('users.index', compact('users', 'search'));
}
```

### View (`users/index.blade.php`)
```php
@forelse($users as $user)                   // Loop through users
    <div class="user-item">
        <h3>{{ $user->name }}</h3>          // Display user data
        <p>{{ $user->email }}</p>
    </div>
@empty                                      // Handle empty results
    <p>No users found.</p>
@endforelse

{{ $users->links() }}                      // Display pagination
```

## 🚀 Next Steps

Once you understand this minimal version, you can expand to:

- Add user creation/editing forms
- Implement sorting options
- Add more advanced search filters
- Include user avatars or profiles
- Add export functionality
- Implement bulk actions

## 📋 Requirements

- PHP 8.1+

- Laravel 10+
- MySQL/PostgreSQL/SQLite
- Composer
- Node.js & NPM (for assets)

Happy learning! 🎉