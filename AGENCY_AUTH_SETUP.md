# Agency Portal Authentication Setup

## Overview

The agency portal authentication system has been successfully set up! Users from the `users` table can now log in through the homepage form and access the agency dashboard.

**Developed by:** Dakoii Systems  
**Website:** www.dakoiims.com  
**Email:** info@dakoiims.com

---

## What Was Created

### 1. **Database Model** (`app/Models/UserModel.php`)
- Manages users from the `users` table
- Handles password hashing automatically
- Provides authentication methods
- Includes methods to get user details with agency information

### 2. **Authentication Controller** (`app/Controllers/Auth.php`)
- Handles login requests from the homepage
- Validates user credentials
- Manages user sessions
- Handles logout functionality

### 3. **Dashboard Controller** (`app/Controllers/Dashboard.php`)
- Displays the agency dashboard
- Checks user authentication
- Provides user-specific data to the view

### 4. **Dashboard View** (`app/Views/dashboard/dashboard_index.php`)
- Beautiful, responsive dashboard interface
- Role-based menu items (Admin, Pharmacist, Doctor, Management, Staff)
- Shows user information and agency details
- Quick action buttons based on user type

### 5. **Updated Routes** (`app/Config/Routes.php`)
- `POST /login` - Process login (from homepage form)
- `GET /logout` - Logout user
- `GET /dashboard` - Agency dashboard (requires authentication)

### 6. **User Seeder** (`app/Database/Seeds/UserSeeder.php`)
- Creates test users for each role type
- Uses the first agency in the database

---

## Setup Instructions

### Step 1: Run Migrations

First, ensure all database tables are created:

```bash
php spark migrate
```

This will create the following tables:
- `dakoii_users` (Dakoii super admin users)
- `agency` (Agencies/PHAs)
- `users` (Agency users - the one we're using for authentication)
- `permissions` and `user_permissions` (for future permission system)

### Step 2: Create Test Agency (if not exists)

You need at least one agency in the database for users to be associated with. If you haven't created an agency yet, you can:

**Option A: Via Dakoii Portal**
1. Access: `http://localhost/pharmist/dakoii`
2. Login with Dakoii super admin credentials
3. Go to Agencies and create a new agency

**Option B: Direct Database Insert**
```sql
INSERT INTO agency (agency_code, name, description, status, created_at, updated_at) 
VALUES ('PHA001', 'Test Pharmacy Agency', 'Test agency for development', 'active', NOW(), NOW());
```

### Step 3: Seed Test Users

Run the user seeder to create test users:

```bash
php spark db:seed UserSeeder
```

This will create 4 test users with different roles:

| Role | Email | Password | Access Level |
|------|-------|----------|--------------|
| **Admin** | admin@agency.com | password123 | Full access - manage users, facilities, inventory, orders |
| **Pharmacist** | pharmacist@agency.com | password123 | Inventory, orders, dispensary |
| **Doctor** | doctor@agency.com | password123 | View inventory only (read-only) |
| **Management** | management@agency.com | password123 | Reports and analytics |

---

## Testing the Authentication

### Test 1: Login from Homepage

1. Open your browser and navigate to: `http://localhost/pharmist/`
2. You'll see the login form on the homepage (right side)
3. Enter one of the test user credentials:
   - **Email:** `admin@agency.com`
   - **Password:** `password123`
4. Click "Sign In"
5. You should be redirected to the dashboard at `/dashboard`
6. You'll see a welcome message with the user's name

### Test 2: Dashboard Access

Once logged in, you should see:
- ✓ Sidebar with navigation menu (menu items vary by user role)
- ✓ Top navbar with user dropdown
- ✓ Welcome card with user's name and current date
- ✓ Statistics cards (will be 0 for now - to be populated later)
- ✓ Quick action buttons based on user role

### Test 3: Role-Based Menu Items

Login with different user types to see different menu items:

**Admin User** sees:
- Dashboard
- Users Management
- Facilities
- Facility Groupings
- Inventory
- Orders
- Dispensary
- Reports & Analytics
- Settings

**Pharmacist** sees:
- Dashboard
- Inventory
- Orders
- Dispensary
- Settings

**Doctor** sees:
- Dashboard
- View Inventory
- Settings

**Management** sees:
- Dashboard
- Reports & Analytics
- Settings

### Test 4: Logout

1. Click on your name in the top-right corner
2. Click "Logout"
3. You should be redirected back to the homepage
4. You'll see a success message: "You have been logged out successfully"

### Test 5: Protected Routes

Try accessing the dashboard without logging in:
1. Make sure you're logged out
2. Try to access: `http://localhost/pharmist/dashboard`
3. You should be redirected to the homepage with an error message

---

## Session Data Stored

When a user logs in successfully, the following data is stored in the session:

```php
[
    'user_id' => 1,
    'email' => 'admin@agency.com',
    'first_name' => 'Agency',
    'last_name' => 'Administrator',
    'user_type' => 'admin',
    'agency_id' => 1,
    'agency_name' => 'Test Pharmacy Agency',
    'agency_code' => 'PHA001',
    'agency_logo' => 'public/uploads/logos/agency_logo.png',
    'logged_in' => true
]
```

This data can be accessed throughout the application using:
```php
$session = \Config\Services::session();
$userId = $session->get('user_id');
$agencyId = $session->get('agency_id');
```

---

## Features Implemented

### ✓ Security Features
- Password hashing using PHP's `password_hash()` with `PASSWORD_DEFAULT`
- Password verification using `password_verify()`
- CSRF protection on login form
- Session-based authentication
- Protected routes (redirects to homepage if not logged in)

### ✓ User Experience
- Clean, modern dashboard design
- Role-based interface (different menus for different user types)
- Welcome messages with user's name
- Auto-dismissing alerts (5 seconds)
- Loading state on form submission
- Password show/hide toggle
- Remember me checkbox (frontend only - to be implemented)
- Forgot password link (to be implemented)

### ✓ Code Quality
- Follows CodeIgniter 4 best practices
- Separation of concerns (Model-View-Controller)
- Reusable authentication methods
- Proper validation and error handling
- Clean, readable code with comments

---

## Next Steps

### To-Do List

1. **Create Authentication Filter**
   - Create a filter to protect all dashboard routes
   - Implement role-based access control

2. **Implement Permission System**
   - Use the `permissions` and `user_permissions` tables
   - Create middleware for checking permissions

3. **Add Remember Me Functionality**
   - Implement "Remember Me" using cookies
   - Auto-login on return visits

4. **Implement Forgot Password**
   - Password reset email functionality
   - Token-based password reset

5. **User Profile Management**
   - Allow users to update their profile
   - Change password functionality

6. **Build Core Features**
   - User Management (for admins)
   - Facility Management
   - Inventory Management
   - Orders Management
   - Dispensary Module
   - Reports & Analytics

---

## Troubleshooting

### Issue: "No agencies found" when running seeder
**Solution:** Create at least one agency first (see Step 2 above)

### Issue: Login form not submitting
**Solution:** Check that CSRF token is enabled in `app/Config/App.php` and `app/Config/Security.php`

### Issue: Redirected back to homepage after login
**Solution:** Check if session is properly configured in `app/Config/App.php`. Also check browser console for JavaScript errors.

### Issue: "Please login to continue" when accessing dashboard
**Solution:** Make sure you're logged in and session data is being stored properly. Check session configuration.

---

## File Structure

```
pharmist/
├── app/
│   ├── Config/
│   │   └── Routes.php                     # Updated with auth routes
│   ├── Controllers/
│   │   ├── Auth.php                       # NEW: Authentication controller
│   │   └── Dashboard.php                  # NEW: Dashboard controller
│   ├── Models/
│   │   └── UserModel.php                  # NEW: User model
│   ├── Views/
│   │   ├── dashboard/
│   │   │   └── dashboard_index.php        # NEW: Dashboard view
│   │   └── landing.php                    # UPDATED: Added login form
│   └── Database/
│       └── Seeds/
│           └── UserSeeder.php             # NEW: User seeder
└── AGENCY_AUTH_SETUP.md                   # This file
```

---

## API Endpoints

### Authentication Endpoints

| Method | Endpoint | Description | Access |
|--------|----------|-------------|--------|
| POST | `/login` | Process login | Public |
| GET | `/logout` | Logout user | Authenticated |
| GET | `/dashboard` | Dashboard | Authenticated |

---

## Support

For any issues or questions, please contact:
- **Email:** info@dakoiims.com
- **Website:** www.dakoiims.com

---

**Last Updated:** <?= date('F j, Y') ?>

