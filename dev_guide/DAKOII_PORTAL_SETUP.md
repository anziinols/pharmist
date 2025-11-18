# Dakoii Portal - Setup & Testing Guide

## Overview
The Dakoii Portal is the Super Administrator access point for managing multiple Public Housing Agencies (PHAs) and their administrative users.

## Features Implemented

### 1. Authentication & Access
- ✅ Portal accessible via `/dakoii` route
- ✅ Secure login form
- ✅ Authentication against `dakoii_users` table
- ✅ Session management for super admins
- ✅ Successful authentication redirects to Dakoii dashboard
- ✅ Failed authentication displays appropriate error messages

### 2. Dashboard
- ✅ Welcome message with user information
- ✅ Statistics cards (ready for data integration)
- ✅ Quick actions menu
- ✅ Recent activities section
- ✅ User profile dropdown with logout option

## Database Setup

### Step 1: Run Migration
Run the migration to create the `dakoii_users` table:

```bash
php spark migrate
```

### Step 2: Seed Default Super Admin User
Run the seeder to create a default super admin account:

```bash
php spark db:seed DakoiiUserSeeder
```

This will create a default super admin with the following credentials:
- **Username:** `dakoii_admin`
- **Email:** `admin@dakoiims.com`
- **Password:** `Admin@123`

**Important:** Change this password after first login in production!

## Testing the Dakoii Portal

### 1. Access the Login Page
Navigate to: `http://localhost/pharmist/dakoii` (adjust based on your XAMPP setup)

### 2. Login with Default Credentials
- **Username:** `dakoii_admin` or `admin@dakoiims.com`
- **Password:** `Admin@123`

### 3. Test Features

#### Login Tests
- ✅ Try logging in with correct credentials
- ✅ Try logging in with incorrect credentials (should show error)
- ✅ Try leaving fields empty (should show validation errors)
- ✅ Try using email instead of username (should work)
- ✅ Test "Remember me" checkbox
- ✅ Test password visibility toggle

#### Dashboard Tests
- ✅ Verify successful redirect after login
- ✅ Check welcome message displays correct user name
- ✅ Verify all sidebar menu items are visible
- ✅ Test user dropdown menu
- ✅ Test logout functionality

#### Session Tests
- ✅ Try accessing `/dakoii/dashboard` without logging in (should redirect to login)
- ✅ Login and close browser, reopen (test session persistence)
- ✅ Logout and verify redirect to login page

## File Structure

```
app/
├── Controllers/
│   └── Dakoii.php                          # Main Dakoii controller
├── Models/
│   └── DakoiiUserModel.php                 # Dakoii user model
├── Views/
│   └── dakoii/
│       ├── dakoii_login.php                # Login page
│       └── dakoii_dashboard.php            # Dashboard page
├── Database/
│   ├── Migrations/
│   │   └── 2024-11-18-000001_CreateDakoiiUsersTable.php
│   └── Seeds/
│       └── DakoiiUserSeeder.php            # Default user seeder
└── Config/
    └── Routes.php                          # Route definitions
```

## Routes

| Method | Route | Controller Method | Description |
|--------|-------|-------------------|-------------|
| GET | `/dakoii` | `Dakoii::index` | Display login page |
| POST | `/dakoii/login` | `Dakoii::login` | Process login |
| GET | `/dakoii/dashboard` | `Dakoii::dashboard` | Display dashboard |
| GET | `/dakoii/logout` | `Dakoii::logout` | Logout user |

## Security Features

1. **Password Hashing:** All passwords are hashed using PHP's `password_hash()` with `PASSWORD_DEFAULT`
2. **CSRF Protection:** All forms include CSRF tokens
3. **Session Management:** Secure session handling for authenticated users
4. **Status Checking:** Only active users can login
5. **Input Validation:** Form validation for all user inputs

## Session Variables

When a user successfully logs in, the following session variables are set:

- `dakoii_user_id` - User ID
- `dakoii_username` - Username
- `dakoii_email` - Email address
- `dakoii_first_name` - First name
- `dakoii_last_name` - Last name
- `dakoii_logged_in` - Boolean flag (true when logged in)

## Design Features

### Login Page
- Modern gradient background
- Clean, centered login card
- Animated entrance effect
- Password visibility toggle
- Remember me option
- Auto-dismissing alerts
- Responsive design
- Link back to main portal

### Dashboard
- Fixed sidebar navigation
- Top navigation bar with user menu
- Welcome card with gradient
- Statistics cards (hover effects)
- Quick actions section
- Recent activities section
- Fully responsive layout
- Professional color scheme

## Acceptance Criteria Status

Based on User Story 1.1 (Dakoii Portal Access):

- ✅ Portal is accessible via `/dakoii` route
- ✅ Login form authenticates against `dakoii_users` table
- ✅ Successful authentication redirects to Dakoii dashboard
- ✅ Failed authentication displays appropriate error messages
- ✅ Session management keeps super admins logged in securely

## Next Steps

The following features are ready to be implemented:

1. **Agency Management (CRUD)**
   - Create, Read, Update, Delete agencies
   - Agency listing with search and filter

2. **Agency Admin User Management (CRUD)**
   - Create, Read, Update, Delete agency admin users
   - Link users to specific agencies

3. **Dashboard Statistics**
   - Display real agency counts
   - Show agency admin user counts
   - Display recent activities

4. **System Settings**
   - System configuration
   - Audit logs viewer
   - Report generation

## Troubleshooting

### Common Issues

1. **404 Error when accessing /dakoii**
   - Ensure you've updated `app/Config/Routes.php`
   - Check your `.htaccess` file for proper rewrite rules

2. **Database Error**
   - Ensure migration has been run: `php spark migrate`
   - Check database connection in `.env` file

3. **Login not working**
   - Ensure seeder has been run: `php spark db:seed DakoiiUserSeeder`
   - Verify database has the user record

4. **Session not persisting**
   - Check session configuration in `app/Config/Session.php`
   - Ensure `writable/session` folder exists and is writable

5. **CSRF Token Mismatch**
   - Check CSRF configuration in `app/Config/Security.php`
   - Ensure forms include `<?= csrf_field() ?>`

## Support

For issues or questions, refer to:
- CodeIgniter 4 Documentation: https://codeigniter.com/user_guide/
- User Stories: `dev_guide/1st_Features_User_Story.md`

---

**Created:** November 18, 2025  
**Version:** 1.0  
**Status:** Completed & Ready for Testing

