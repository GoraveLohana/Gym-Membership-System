# Gym Membership System (GMS)

A comprehensive Laravel-based gym membership management system with separate admin and member portals.

## Features

- ✅ **CRUD Operations** - Full Create, Read, Update, Delete for all resources
- ✅ **Search Functionality** - Search across users, memberships, payments, and attendance
- ✅ **Separate Authentication** - Distinct login/register for admin and members
- ✅ **reCAPTCHA** - Google reCAPTCHA integration for security
- ✅ **Modern UI** - Beautiful dark theme with gradient colors and responsive design using Tailwind CSS
- ✅ **Input Validation** - Comprehensive form validation
- ✅ **Role-Based Access** - Admin and Member roles with middleware protection

## Database Schema

The system includes the following tables:

1. **users** - Admin and member accounts
2. **membership_plans** - Available membership plans
3. **memberships** - User memberships linked to plans
4. **payments** - Payment records
5. **attendances** - Gym attendance tracking
6. **social_accounts** - Social account linking (for future use)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd GMS
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure .env file**
   Add the following to your `.env` file:
   ```env
   DB_CONNECTION=mysql
   # OR use MySQL/PostgreSQL
   # DB_CONNECTION=mysql
   # DB_HOST=127.0.0.1
   # DB_PORT=3306
   # DB_DATABASE=gms
   # DB_USERNAME=root
   # DB_PASSWORD=

   # Google reCAPTCHA
   RECAPTCHA_SITE_KEY=your_recaptcha_site_key
   RECAPTCHA_SECRET_KEY=your_recaptcha_secret_key
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Build assets**
   ```bash
   npm run build
   # OR for development
   npm run dev
   ```

7. **Start the server**
   ```bash
   php artisan serve
   ```

## Google reCAPTCHA Setup

1. Go to [Google reCAPTCHA](https://www.google.com/recaptcha/admin)
2. Register a new site
3. Choose reCAPTCHA v2
4. Add your domain
5. Copy Site Key and Secret Key to `.env`

## Usage

### Admin Portal

- **URL**: `/admin/login`
- **Features**:
  - Dashboard with statistics
  - User management (CRUD)
  - Membership plan management
  - Membership management
  - Payment tracking
  - Attendance monitoring
  - Search functionality

### Member Portal

- **URL**: `/member/login`
- **Features**:
  - Personal dashboard
  - View memberships
  - Payment history
  - Attendance records
  - Check-in/Check-out functionality
  - Browse membership plans

## Routes

### Admin Routes (Protected by `admin` middleware)
- `/admin/dashboard` - Admin dashboard
- `/admin/users` - User management
- `/admin/membership-plans` - Plan management
- `/admin/memberships` - Membership management
- `/admin/payments` - Payment management
- `/admin/attendances` - Attendance management

### Member Routes (Protected by `member` middleware)
- `/member/dashboard` - Member dashboard
- `/member/memberships` - View memberships
- `/member/payments` - Payment history
- `/member/attendances` - Attendance records

## Default Credentials

After running migrations, you'll need to register an admin account through `/admin/register` or create one via tinker:

```php
php artisan tinker
User::create([
    'name' => 'Admin',
    'email' => 'admin@example.com',
    'password' => Hash::make('password'),
    'role' => 'admin',
    'status' => 'active'
]);
```

## Technologies Used

- **Laravel 12** - PHP Framework
- **Tailwind CSS** - Utility-first CSS framework
- **Google reCAPTCHA** - Bot protection
- **SQLite/MySQL** - Database

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
