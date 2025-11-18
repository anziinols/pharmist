# Facilities Management CRUD Feature - Setup Complete

## Overview
A complete CRUD (Create, Read, Update, Delete) feature for managing facilities in the **Agency Portal**. Each agency can manage their own facilities with facility code, name, description, multiple images, and GPS coordinates. Only agency administrators can create, edit, and delete facilities. All agency users can view facilities.

## What Was Created

### 1. Database Migration
**File:** `app/Database/Migrations/2024-11-18-000006_CreateFacilityTable.php`

**Table Structure:** `facility`
- `id` - Primary key
- `agency_id` - Foreign key to agency table (CASCADE on delete/update)
- `facility_code` - Unique facility code (VARCHAR 50)
- `name` - Facility name (VARCHAR 255)
- `description` - Facility description (TEXT, nullable)
- `image_files` - JSON formatted array of image paths (TEXT, nullable)
- `gps_coordinates` - GPS coordinates as "latitude,longitude" (VARCHAR 255, nullable)
- `status` - ENUM('active', 'inactive'), default 'active'
- `created_at` - Timestamp
- `updated_at` - Timestamp

**Status:** ✅ Migrated successfully

### 2. Model
**File:** `app/Models/FacilityModel.php`

**Features:**
- Complete validation rules for all fields
- Custom methods:
  - `getFacilitiesWithAgency()` - Get facilities with joined agency data
  - `getFacilityWithAgency($id)` - Get single facility with agency data
  - `getFacilitiesByAgency($agencyId)` - Filter facilities by agency
  - `getActiveFacilities()` - Get only active facilities
  - `isActive($facilityId)` - Check if facility is active
  - `getTotalCount()` - Get total facility count
  - `getActiveCount()` - Get active facility count
  - `searchFacilities($keyword)` - Search facilities by name, code, description, or agency

### 3. Controller
**File:** `app/Controllers/AgencyFacility.php`

**RESTful Methods:**
- `index()` - Display list of facilities for logged-in agency (GET)
- `create()` - Show create form (GET, admin only)
- `store()` - Save new facility (POST, admin only)
- `show($id)` - View facility details (GET)
- `edit($id)` - Show edit form (GET, admin only)
- `update($id)` - Update facility (POST, admin only)
- `delete($id)` - Delete facility (DELETE, admin only)

**Features:**
- Session-based authentication check (`logged_in`)
- Automatic filtering by logged-in agency
- Admin-only permissions for create, edit, delete
- Multiple file upload support for facility images
- JSON storage for multiple image paths
- Image deletion management (both on edit and delete)
- AJAX-based form submissions
- CSRF token refresh after submissions
- Comprehensive validation
- Security: Users can only access facilities belonging to their agency

### 4. Views
**Directory:** `app/Views/agency/facility/`

#### a. facility_index.php
- Statistics cards showing total and active facilities
- DataTables integration for sorting/searching/pagination
- Thumbnail preview of first image
- Quick actions: View (all users), Edit/Delete (admin only)
- SweetAlert2 confirmation for delete

#### b. facility_create.php (Admin only)
- Form to create new facility
- Agency ID automatically set to logged-in agency
- Multiple image upload with preview
- Remove images before submission
- GPS coordinates input with format hint
- Client-side validation
- AJAX submission with error handling

#### c. facility_edit.php (Admin only)
- Pre-populated form with existing data
- Display existing images with delete option
- Add new images while keeping existing ones
- Tracks deleted images for cleanup
- AJAX submission with error handling
- Can only edit facilities belonging to logged-in agency

#### d. facility_view.php
- Clean, organized layout with information cards
- Display all facility details
- Image gallery with lightbox (SweetAlert2)
- "View on Map" link for GPS coordinates (opens Google Maps)
- Edit button (admin only) and back to list buttons

### 5. Routes
**File:** `app/Config/Routes.php`

Added routes under `agency` group:
```php
// Facility Management Routes
$routes->get('facilities', 'AgencyFacility::index');
$routes->get('facilities/create', 'AgencyFacility::create');
$routes->post('facilities/store', 'AgencyFacility::store');
$routes->get('facilities/view/(:num)', 'AgencyFacility::show/$1');
$routes->get('facilities/edit/(:num)', 'AgencyFacility::edit/$1');
$routes->post('facilities/update/(:num)', 'AgencyFacility::update/$1');
$routes->delete('facilities/delete/(:num)', 'AgencyFacility::delete/$1');
```

### 6. Menu Integration
**File:** `app/Views/agency/agency_template.php`

Updated "Facilities" menu item in the Agency Portal sidebar navigation:
- URL: `agency/facilities`
- Icon: Hospital (bi-hospital)
- Visibility: Admin users only
- Position: Between "Users Management" and "Facility Groupings"
- Active state management

### 7. Uploads Directory
**Directory:** `public/uploads/facility_images/`

Created directory for storing facility images with proper path structure.

## Key Features

### Access Control
- **View facilities:** All agency users
- **Create/Edit/Delete facilities:** Agency administrators only
- **Agency isolation:** Users can only see and manage facilities for their own agency
- Automatic `agency_id` assignment based on logged-in user's agency

### Multiple Image Upload
- Upload multiple images at once
- Preview images before submission
- Remove individual images from preview
- Maximum 2MB per image
- Supported formats: JPG, JPEG, PNG, GIF

### Image Management
- Images stored in: `public/uploads/facility_images/`
- File paths stored in database as JSON array
- Automatic cleanup on facility deletion
- Individual image deletion during edit

### GPS Coordinates
- Format: "latitude,longitude" (e.g., "9.0820,8.6753")
- "View on Map" link that opens Google Maps
- Optional field

### Security
- CSRF protection on all forms
- Session-based authentication
- Role-based access control (admin vs regular users)
- Agency-level data isolation
- AJAX token refresh after submissions
- Input validation and sanitization

### UI/UX Features
- Responsive design (Bootstrap 5)
- DataTables for list view (sorting, searching, pagination)
- SweetAlert2 for confirmations and notifications
- Image preview and lightbox
- Clean, modern interface matching Agency Portal design
- Statistics cards showing facility counts

## How to Test

### Prerequisites
1. Ensure XAMPP is running (Apache and MySQL)
2. Ensure you have at least one agency in the system
3. Log in to the **Agency Portal** as an agency administrator

### Testing Steps

1. **Access Facilities List**
   - URL: `http://localhost/pharmist/agency/facilities`
   - Or click "Facilities" in the Agency Portal sidebar (visible to admin users)
   - Verify: Statistics cards display, facilities for your agency only

2. **Create New Facility** (Admin only)
   - Click "Add New Facility" button
   - Fill in required fields:
     - Enter facility code (unique)
     - Enter facility name
   - Optional fields:
     - Description
     - GPS coordinates (format: lat,long)
     - Upload multiple images
   - Select status (Active/Inactive)
   - Click "Create Facility"
   - Verify: Success message and redirect to list
   - Verify: Facility is attached to your agency

3. **View Facility** (All users)
   - Click the eye icon (View) on any facility
   - Verify: All details display correctly
   - If GPS coordinates provided: Click "View on Map"
   - If images uploaded: Click on any image to view in lightbox

4. **Edit Facility** (Admin only)
   - Click the pencil icon (Edit) on any facility
   - Modify any fields
   - Test image management:
     - Remove existing images
     - Add new images
   - Click "Update Facility"
   - Verify: Changes saved correctly

5. **Delete Facility** (Admin only)
   - Click the trash icon (Delete) on any facility
   - Confirm deletion in popup
   - Verify: Facility removed from list
   - Check: Images deleted from `public/uploads/facility_images/`

6. **Search and Filter**
   - In the facilities list, use the DataTable search
   - Try searching by:
     - Facility code
     - Facility name
   - Test sorting by clicking column headers

7. **Test Access Control**
   - Login as non-admin user (pharmacist, doctor, etc.)
   - Verify: "Facilities" menu NOT visible
   - Try accessing `http://localhost/pharmist/agency/facilities` directly
   - Verify: Can view facilities if they navigate directly
   - Verify: Cannot see Create/Edit/Delete buttons

8. **Test Agency Isolation**
   - Login as admin from Agency A
   - Create facilities for Agency A
   - Logout and login as admin from Agency B
   - Verify: Cannot see Agency A's facilities
   - Verify: Can only create facilities for Agency B

## File Paths Reference

```
pharmist/
├── app/
│   ├── Controllers/
│   │   ├── AgencyFacility.php (NEW)
│   │   └── DakoiiFacility.php (created but not used)
│   ├── Models/
│   │   └── FacilityModel.php (NEW)
│   ├── Views/
│   │   ├── agency/
│   │   │   ├── agency_template.php (UPDATED - menu link)
│   │   │   └── facility/ (NEW)
│   │   │       ├── facility_index.php
│   │   │       ├── facility_create.php
│   │   │       ├── facility_edit.php
│   │   │       └── facility_view.php
│   │   └── dakoii/
│   │       ├── dakoii_template.php (UPDATED - removed facilities link)
│   │       └── facility/ (created but not used in this portal)
│   ├── Config/
│   │   └── Routes.php (UPDATED - added agency facility routes)
│   └── Database/
│       └── Migrations/
│           └── 2024-11-18-000006_CreateFacilityTable.php (NEW)
└── public/
    └── uploads/
        └── facility_images/ (NEW directory)
```

## Database Schema

```sql
CREATE TABLE `facility` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `agency_id` int(11) unsigned NOT NULL,
  `facility_code` varchar(50) NOT NULL UNIQUE,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_files` text DEFAULT NULL COMMENT 'JSON formatted array of image file paths',
  `gps_coordinates` varchar(255) DEFAULT NULL COMMENT 'GPS coordinates (latitude,longitude)',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `agency_id` (`agency_id`),
  CONSTRAINT `facility_ibfk_1` FOREIGN KEY (`agency_id`) REFERENCES `agency` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
);
```

## Portal Configuration

### Agency Portal (Current Implementation) ✅
- **Access:** `http://localhost/pharmist/agency/facilities`
- **Menu:** Visible to agency administrators only
- **Scope:** Each agency manages their own facilities
- **Permissions:**
  - View: All agency users (if they access the URL directly)
  - Create/Edit/Delete: Agency administrators only

### Dakoii Portal (System Admin) ❌
- Facilities feature is NOT available in Dakoii Portal
- System administrators manage agencies, not individual facilities
- Dakoii files created but not integrated/used

## Notes

- All forms use AJAX submissions for better UX
- CSRF token is automatically refreshed after each submission
- Images are stored with random filenames for security
- File path prefix "public/" is automatically added as per project convention
- The feature follows the existing CodeIgniter 4 RESTful patterns
- Only agency administrators can create/edit/delete facilities
- Agency ID is automatically assigned from logged-in user's session
- Users can only access facilities belonging to their own agency
- Facilities are CASCADE deleted if parent agency is deleted

## Future Enhancements (Optional)

- Make facilities visible to all agency user types in the sidebar
- Export facilities list to Excel/PDF
- Bulk import facilities via CSV
- Facility categories/types
- Advanced GPS map integration with pins
- Facility equipment/inventory tracking
- Facility activity logs
- Search by GPS radius
- Facility assignment to users/staff

---

**Status:** ✅ COMPLETE AND READY FOR TESTING

**Portal:** Agency Portal (NOT Dakoii Portal)

**Last Updated:** November 18, 2025
