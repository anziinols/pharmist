# Agency Users Management Feature

## Overview
A complete CRUD (Create, Read, Update, Delete) feature for managing users within an agency portal. This feature is accessible only by system administrators within the agency.

## Files Created

### Controller
- **File**: `app/Controllers/AgencyUser.php`
- **Purpose**: Handles all CRUD operations for agency users
- **Methods**:
  - `index()` - Display list of users
  - `create()` - Show create user form
  - `store()` - Save new user
  - `show($id)` - View user details
  - `edit($id)` - Show edit user form
  - `update($id)` - Update user information
  - `delete($id)` - Delete user (via AJAX)

### Views
All view files are located in `app/Views/agency/agency_user/`:

1. **agency_user_index.php**
   - Lists all users in the agency
   - Features: DataTables, search, sorting, status badges
   - Actions: View, Edit, Delete
   - Color-coded user type badges

2. **agency_user_create.php**
   - Form to create new users
   - Fields: First name, Last name, Email, Password, Phone, User type, Status
   - Includes user type descriptions
   - Form validation with error display

3. **agency_user_edit.php**
   - Form to edit existing users
   - Same fields as create form
   - Password is optional (leave blank to keep current)
   - Pre-populated with existing data

4. **agency_user_view.php**
   - Detailed view of user information
   - Shows all user details with formatted dates
   - Includes user type information
   - Actions: Edit, Delete

### Routes
Added to `app/Config/Routes.php`:
```php
// Agency User Management Routes
$routes->group('agency', function($routes) {
    $routes->get('users', 'AgencyUser::index');
    $routes->get('users/create', 'AgencyUser::create');
    $routes->post('users/store', 'AgencyUser::store');
    $routes->get('users/view/(:num)', 'AgencyUser::show/$1');
    $routes->get('users/edit/(:num)', 'AgencyUser::edit/$1');
    $routes->post('users/update/(:num)', 'AgencyUser::update/$1');
    $routes->delete('users/delete/(:num)', 'AgencyUser::delete/$1');
});
```

### Template Updates
- **File**: `app/Views/agency/agency_template.php`
- **Change**: Updated "Users Management" menu link to point to `/agency/users`

## Features

### Security
- **Authentication**: Checks if user is logged in
- **Authorization**: Only admin users can access user management
- **Scope**: Users can only manage users within their own agency
- **Self-protection**: Cannot delete own account

### User Types
The system supports five user types:
1. **Administrator**: Full access to manage users, facilities, and settings
2. **Doctor**: View-only access to inventory
3. **Pharmacist**: Manage orders and dispensary
4. **Management**: View multi-facility reports and analytics
5. **Staff**: Limited data entry access

### Data Validation
- Email must be unique
- Password minimum 4 characters
- Phone is optional
- All required fields validated
- Email format validation

### UI/UX Features
- **Responsive Design**: Works on mobile, tablet, and desktop
- **DataTables**: Sortable, searchable user list with pagination
- **Sweet Alert**: Beautiful confirmation dialogs for delete actions
- **Color-coded Badges**: Different colors for each user type
- **Status Indicators**: Visual active/inactive badges
- **User Avatars**: Initial-based avatars for visual identification
- **CSRF Protection**: All forms include CSRF tokens with auto-refresh

## Testing Instructions

### 1. Access the Feature
- Login as an **admin** user in the agency portal
- Navigate to "Users Management" in the sidebar
- URL: `http://localhost/pharmist/agency/users`

### 2. Test Create User
1. Click "Add New User" button
2. Fill in all required fields:
   - First Name: Test
   - Last Name: User
   - Email: testuser@example.com
   - Password: test1234
   - Phone: (optional)
   - User Type: Select any type
   - Status: Active
3. Click "Create User"
4. Verify redirect to users list with success message
5. Verify new user appears in the table

### 3. Test View User
1. Click the "eye" icon on any user in the list
2. Verify all user details are displayed correctly
3. Check that user type information is shown
4. Test the "Edit User" button

### 4. Test Edit User
1. Click the "pencil" icon on any user
2. Modify some fields (e.g., change phone number)
3. Leave password blank to keep current password
4. Click "Update User"
5. Verify redirect with success message
6. Verify changes are saved

### 5. Test Delete User
1. Click the "trash" icon on any user (not yourself)
2. Confirm the deletion in the Sweet Alert dialog
3. Verify success message and user removed from list
4. Try to delete your own account - should fail

### 6. Test Search and Filtering
1. In the users list, use the search box
2. Test searching by name, email, or phone
3. Test sorting by clicking column headers
4. Test pagination if you have many users

### 7. Test Validation
1. Try creating a user with an existing email
2. Try creating a user with invalid email format
3. Try creating a user with password less than 4 characters
4. Try submitting form with missing required fields
5. Verify error messages are displayed correctly

### 8. Test Authorization
1. Logout as admin
2. Login as a non-admin user (doctor, pharmacist, etc.)
3. Try to access `/agency/users`
4. Verify you're redirected with "Access denied" message

### 9. Test Agency Scope
1. As admin, note your agency ID
2. Create a test user in your agency
3. Verify you can only see users from your agency
4. Verify you cannot view/edit users from other agencies

## Database Structure
Uses existing `users` table with fields:
- `id` (primary key)
- `agency_id` (foreign key to agency table)
- `email`
- `password` (hashed)
- `first_name`
- `last_name`
- `phone`
- `user_type` (admin, doctor, pharmacist, management, staff)
- `status` (active, inactive)
- `last_login`
- `created_at`
- `updated_at`

## Notes
- No changes were made to the database structure
- Uses existing UserModel and AgencyModel
- Follows CodeIgniter 4 conventions
- Simple and straightforward implementation
- CSRF token refreshes after AJAX requests
- Responsive design with mobile menu toggle

## Troubleshooting

### "Access denied" error
- Ensure you're logged in as an admin user
- Check session data for user_type

### Users not showing
- Verify users exist in the database for your agency
- Check agency_id matches your session agency_id

### Delete not working
- Check JavaScript console for errors
- Verify CSRF token is present
- Check that AJAX headers are correct

### Validation errors persisting
- Clear old input data
- Check validation rules in UserModel
- Verify form field names match controller

## Future Enhancements
- Assign permissions to users
- Link users to specific facilities
- Bulk user import/export
- User activity logs
- Email notifications on user creation
- Password reset functionality
- Two-factor authentication

