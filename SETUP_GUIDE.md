# C.A.T.S System Setup & Troubleshooting Guide

## Overview
C.A.T.S (Cybersecurity Awareness Training Simulator) is a Laravel-based cybersecurity training platform with Livewire components for real-time interactions.

---

## ✅ Completed Setup

### 1. **Database Configuration**
- **Type**: SQLite (database.sqlite)
- **Status**: ✅ Database created and migrations run
- **Features**: 
  - User authentication with roles (admin/user)
  - Two-factor authentication support
  - Session management
  - Job queue system

### 2. **Authentication System**
- **Email/Password Login**: ✅ Configured and working
- **Google OAuth**: ✅ Configured (requires credentials)
- **User Roles**: ✅ Implemented (admin/user)
- **RBAC (Role-Based Access Control)**: ✅ Automatic dashboard routing based on role

### 3. **UI/CSS Updates**
- **Login Page**: ✅ Updated with professional gradient background and modern styling
- **Register Page**: ✅ Updated with matching professional design
- **Features**:
  - Light gray gradient background (from-gray-100 to-gray-200)
  - White card with rounded corners and shadow
  - Two-column layout (brand info + form)
  - Mobile responsive design
  - Professional form styling with focus states
  - Google OAuth integration button

---

## 🚀 Getting Started

### Prerequisites
- PHP 8.1+
- Composer
- Node.js & npm
- Laragon/XAMPP running

### Initial Setup Steps

```bash
# 1. Navigate to project directory
cd c:\C.A.T.S\laragon\www\cats_test1

# 2. Install PHP dependencies (if not already done)
composer install

# 3. Install JavaScript dependencies
npm install

# 4. Create .env file (copy from .env.example)
copy .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Run migrations
php artisan migrate

# 7. Seed database with test data
php artisan db:seed

# 8. Build assets
npm run build

# 9. Start development server
npm run dev

# 10. In another terminal, serve Laravel
php artisan serve
```

---

## 🔐 Authentication

### Test Credentials (After Seeding)
```
Email: test@example.com
Password: password
Role: user
```

### Create Additional Test Users

```bash
php artisan tinker

# Inside tinker shell:
$user = App\Models\User::create([
    'name' => 'Admin User',
    'email' => 'admin@example.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);
```

---

## 🔗 Google OAuth Setup

### Step 1: Get Google Credentials
1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project
3. Enable Google+ API
4. Create OAuth 2.0 credentials (Web application)
5. Add authorized redirect URIs:
   - `http://localhost/auth/google/callback`
   - `http://yourapp.local/auth/google/callback`

### Step 2: Update .env File
```env
GOOGLE_CLIENT_ID=your-client-id-here
GOOGLE_CLIENT_SECRET=your-client-secret-here
GOOGLE_REDIRECT_URI=http://localhost/auth/google/callback
```

### Step 3: Test OAuth Flow
1. Visit `/login`
2. Click "Sign in with Google"
3. Complete Google authentication
4. Should be redirected to dashboard

---

## 📁 Project Structure

```
resources/views/
├── livewire/
│   ├── auth/
│   │   ├── login.blade.php          ✅ Updated with new CSS
│   │   └── register.blade.php       ✅ Updated with new CSS
│   ├── training/
│   │   └── phishing-simulation.blade.php
│   └── ...
└── dashboard.blade.php              (User dashboard)

app/
├── Http/
│   └── Controllers/
│       └── Auth/
│           └── GoogleController.php  ✅ Configured
├── Models/
│   └── User.php                     ✅ Updated with google_id & role
└── Livewire/
    └── (Livewire components)

database/
├── migrations/
│   ├── 0001_01_01_000000_create_users_table.php
│   ├── 2025_11_15_000000_add_google_id_to_users_table.php  ✅ New
│   └── ...
└── seeders/
    └── DatabaseSeeder.php           ✅ Creates test user
```

---

## 🎨 CSS Features - Login Page

### Layout Components
- **Background**: Gradient (from-gray-100 to-gray-200)
- **Container**: `min-h-screen flex items-center justify-center`
- **Card**: `bg-white rounded-2xl shadow-lg`
- **Grid**: `grid-cols-1 md:grid-cols-2` (responsive)

### Left Column (Brand Info)
- Logo with shield icon
- App title "C.A.T.S"
- Tagline "Train. Test. Defend."
- Description text
- Copyright footer

### Right Column (Form)
- Form title
- Email input with placeholder
- Password input with eye icon toggle
- Remember me checkbox
- Sign In button with loading state
- Google OAuth button
- Register link

### Responsive Design
- Mobile: Single column, stacked layout
- Desktop: Two columns side-by-side
- Hidden elements: Brand column hidden on mobile

---

## 🔄 Routing & Navigation

### Public Routes
- `/` → Welcome page
- `/login` → Login page (redirects to dashboard if authenticated)
- `/register` → Registration page
- `/auth/google/redirect` → Google OAuth redirect
- `/auth/google/callback` → Google OAuth callback

### Protected Routes (Requires Authentication)
- `/dashboard` → User dashboard
- `/settings/*` → User settings
- `/training/phishing` → Phishing training module
- `/admin/dashboard` → Admin dashboard (admin only)

### Automatic Redirects (RBAC)
```php
// After login:
- If user.role === 'admin' → Redirect to /admin/dashboard
- If user.role === 'user' → Redirect to /dashboard
```

---

## 🛠️ Troubleshooting

### Issue: "Connection refused" when accessing application

**Solutions**:
1. Make sure Laragon is running (right-click → Start all)
2. Verify PHP is running: `php -v`
3. Start Laravel development server: `php artisan serve`
4. Check port 8000 is not in use

### Issue: Database migrations not running

```bash
# Force run migrations
php artisan migrate --force

# Rollback and re-run
php artisan migrate:rollback
php artisan migrate
```

### Issue: Assets not loading (CSS/JS)

```bash
# Rebuild frontend assets
npm run dev

# or for production
npm run build
```

### Issue: "Column not found: google_id"

```bash
# The migration was added, run it:
php artisan migrate
```

### Issue: Google OAuth "Invalid Client" error

- Verify GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in .env
- Check redirect URI matches exactly in Google Cloud Console
- Clear cache: `php artisan config:cache`

### Issue: Users not getting role assigned

```bash
# Create user with role:
$user = User::create([
    'name' => 'Test',
    'email' => 'test@test.com',
    'password' => bcrypt('password'),
    'role' => 'admin'  // or 'user'
]);
```

---

## 📊 Database Schema

### Users Table
```
id (PK)
name
email (UNIQUE)
email_verified_at
password
role (default: 'user')
google_id (nullable)
two_factor_secret (for 2FA)
two_factor_recovery_codes (for 2FA)
remember_token
created_at
updated_at
```

---

## 🚦 System Health Check

```bash
# Check system status
php artisan up

# Check database connection
php artisan db:show

# View all routes
php artisan route:list

# Test email configuration
php artisan tinker
>>> Mail::raw('test', function($m) { $m->to('test@test.com'); });
```

---

## 📝 Common Tasks

### Reset Database
```bash
php artisan migrate:refresh --seed
```

### Create Admin User
```bash
php artisan tinker
>>> App\Models\User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => bcrypt('password'), 'role' => 'admin']);
```

### View Application Logs
```bash
tail -f storage/logs/laravel.log
```

### Clear All Caches
```bash
php artisan cache:clear
php artisan config:cache
php artisan route:cache
```

---

## 📞 Support & Resources

### Documentation
- [Laravel Documentation](https://laravel.com/docs)
- [Livewire Documentation](https://livewire.laravel.com)
- [Tailwind CSS](https://tailwindcss.com/docs)
- [Laravel Socialite](https://laravel.com/docs/socialite)

### Useful Commands
```bash
# Generate new migration
php artisan make:migration add_column_to_table

# Generate new Livewire component
php artisan make:livewire ComponentName

# Generate API resource
php artisan make:resource ResourceName
```

---

## ✨ Next Steps

1. **Configure Email**: Update MAIL_* env variables for notifications
2. **Set Up Admin Panel**: Create admin dashboard views
3. **Add Training Modules**: Expand phishing simulation
4. **Implement 2FA**: Enable two-factor authentication
5. **Add User Analytics**: Track training progress
6. **Deploy**: Prepare for production deployment

---

**Last Updated**: November 15, 2025
**System Version**: Laravel 11 + Livewire
**Status**: ✅ Ready for Development
