# Pharmacy Management System - User Stories & Features

## System Overview

A dual-portal pharmacy management system designed to serve multiple Public Housing Agencies (PHAs) and their associated facilities, pharmacies, and healthcare providers.

---

## User Stories

### Epic 1: Super Admin Portal (Dakoii Portal)

#### User Story 1.1: Dakoii Portal Access
**As a** Dakoii super administrator  
**I want to** access a dedicated super admin portal via a secure route  
**So that** I can manage agencies and their administrative users separately from agency operations

**Acceptance Criteria:**
- Portal is accessible via `/dakoii` route
- Login form authenticates against `dakoii_users` table
- Successful authentication redirects to Dakoii dashboard
- Failed authentication displays appropriate error messages
- Session management keeps super admins logged in securely

#### User Story 1.2: Dakoii Dashboard
**As a** Dakoii super administrator  
**I want to** view a comprehensive dashboard upon login  
**So that** I can quickly see system-wide statistics and recent activities

**Acceptance Criteria:**
- Dashboard displays total number of agencies
- Dashboard shows total number of agency admin users
- Dashboard displays recent agency creation activities
- Dashboard includes quick navigation to main features
- Dashboard loads within 2 seconds

#### User Story 1.3: Agency Management
**As a** Dakoii super administrator  
**I want to** perform CRUD operations on agencies  
**So that** I can onboard new PHAs and manage existing ones

**Acceptance Criteria:**
- Can create new agencies with required information (name, contact details, etc.)
- Can view list of all agencies with search and filter capabilities
- Can edit agency details
- Can deactivate/delete agencies (with appropriate warnings)
- All agency data is stored in the `agency` database table
- Form validation ensures data integrity

#### User Story 1.4: Agency Admin User Management
**As a** Dakoii super administrator  
**I want to** create and manage administrative users for each agency  
**So that** agencies can have their own administrators to manage their facilities and users

**Acceptance Criteria:**
- Can create agency admin users linked to specific agencies
- Can assign appropriate permissions to agency admins
- Can view, edit, and deactivate agency admin users
- All agency admin users are stored in the `users` table
- Email notifications are sent to newly created admin users
- Cannot delete an agency admin if they're the last admin for an agency

---

### Epic 2: Agency Portal (Facilities Portal)

#### User Story 2.1: Agency User Access
**As an** agency administrator or authorized user  
**I want to** access the Agency Portal (Facilities Portal)  
**So that** I can manage my agency's facilities, users, and operations

**Acceptance Criteria:**
- Portal accessible via standard login route (not `/dakoii`)
- Authentication validates against `users` table
- Users see features based on their assigned permissions
- Dashboard displays agency-specific information only

#### User Story 2.2: User Management within Agency
**As an** agency administrator  
**I want to** add and manage users within my agency  
**So that** I can control who has access to our facilities and what they can do

**Acceptance Criteria:**
- Can create different user types: doctors, pharmacists, management, staff
- Can assign users to specific facilities
- Can set permission levels for each user
- Can link doctors to pharmacies/facilities for inventory viewing
- Can deactivate or remove users from the agency
- All users stored in `users` table with agency relationship

#### User Story 2.3: Facility Grouping Management
**As an** agency administrator  
**I want to** create multiple groupings for my facilities  
**So that** I can organize facilities logically (by region, type, size, etc.)

**Acceptance Criteria:**
- Can create custom facility groupings
- Can assign facilities to multiple groupings simultaneously
- Can view facilities organized by grouping
- Can assign management users to view specific groupings
- Groupings are flexible and can be modified

---

### Epic 3: Pharmacy Operations

#### User Story 3.1: Pharmacy Order Entry
**As a** pharmacist or authorized facility user  
**I want to** add pharmacy orders through the system  
**So that** I can track incoming inventory and maintain accurate stock levels

**Acceptance Criteria:**
- Order entry form captures all necessary order details
- Can enter multiple line items per order
- System validates data entry
- Orders are timestamped and attributed to the user
- Can save orders as draft or finalize them
- Finalized orders update inventory levels

#### User Story 3.2: Pharmacy Dispensary
**As a** pharmacist  
**I want to** record medication dispensing activities  
**So that** I can track what has been dispensed and maintain accurate inventory

**Acceptance Criteria:**
- Dispensary form allows recording of dispensed medications
- System checks available inventory before allowing dispensing
- Dispensing records include patient information (if applicable)
- Inventory automatically updates upon dispensing
- Can view dispensing history
- Generates audit trail for all dispensing activities

#### User Story 3.3: Inventory Viewing for Doctors
**As a** doctor  
**I want to** view the inventory of the pharmacy/facility I'm linked to  
**So that** I can see available medications when prescribing

**Acceptance Criteria:**
- Doctors see read-only inventory view
- Inventory displays current stock levels
- Can search and filter medications
- View shows real-time or near-real-time stock availability
- Cannot modify inventory data
- View limited to linked facility/pharmacy only

#### User Story 3.4: Multi-Facility Inventory View for Management
**As a** management user  
**I want to** view inventory across multiple facilities in my assigned groupings  
**So that** I can monitor stock levels and make informed decisions

**Acceptance Criteria:**
- Can view consolidated inventory across grouped facilities
- Can filter view by facility, grouping, or medication
- View shows stock levels, reorder points, and alerts
- Can export reports for analysis
- Read-only access (no modification capabilities)
- Performance optimized for large datasets

---

### Epic 4: User Mobility and Permissions

#### User Story 4.1: Doctor Transfer Between Facilities
**As an** agency administrator  
**I want to** move doctors between facilities within my agency  
**So that** I can respond to staffing changes and organizational needs

**Acceptance Criteria:**
- Can transfer doctor to new facility
- New facility imports doctor's profile
- Doctor's access automatically updates to new facility's inventory
- Access to previous facility is revoked upon transfer
- Transfer is logged for audit purposes
- Doctor receives notification of transfer

#### User Story 4.2: User Transfer Between Agencies
**As a** Dakoii super administrator  
**I want to** move users (doctors, pharmacists) between agencies  
**So that** the system can accommodate organizational changes

**Acceptance Criteria:**
- Can transfer user to different agency
- New agency imports user profile
- User's permissions reset to new agency's default
- Previous agency access is revoked
- Transfer requires confirmation due to significant impact
- All relevant stakeholders are notified

#### User Story 4.3: Role-Based Access Control
**As a** system  
**I want to** enforce permission-based access to features  
**So that** users only see and can use features appropriate to their role

**Acceptance Criteria:**
- Permissions assigned at user level
- UI dynamically shows/hides features based on permissions
- API endpoints validate permissions before processing requests
- Permissions include: view inventory, add orders, dispense, manage users, view reports, etc.
- Permission changes take effect immediately
- Audit log tracks permission changes

---

## Features List

### Dakoii Portal Features

#### 1. Authentication & Access
- `/dakoii` route for super admin access
- Secure login form
- Authentication against `dakoii_users` table
- Session management
- Password reset functionality
- Multi-factor authentication (optional)

#### 2. Dashboard
- Total agencies count
- Total agency admin users count
- Recent activities feed
- System health indicators
- Quick action buttons
- Analytics overview

#### 3. Agency Management (CRUD)
- **Create Agency**
  - Agency registration form
  - Data validation
  - Automatic ID generation
  - Initial configuration setup
  
- **Read/View Agencies**
  - Agencies list view with pagination
  - Search functionality
  - Filter by status, region, etc.
  - Detailed agency view
  - Agency activity history
  
- **Update Agency**
  - Edit agency details
  - Update contact information
  - Modify agency settings
  - Change agency status
  
- **Delete/Deactivate Agency**
  - Soft delete option
  - Deactivation with reason
  - Data retention policies
  - Cascade effects warning

#### 4. Agency Admin User Management (CRUD)
- **Create Agency Admin Users**
  - User registration form
  - Link to specific agency
  - Email invitation system
  - Initial password setup
  - Permission assignment
  
- **Read/View Users**
  - User list with search/filter
  - View user details
  - Activity history
  - Login history
  
- **Update Users**
  - Edit user information
  - Change permissions
  - Reset passwords
  - Modify agency assignment
  
- **Delete/Deactivate Users**
  - Deactivate user accounts
  - Transfer responsibilities before deletion
  - Audit trail preservation

#### 5. System Administration
- System configuration
- Database maintenance tools
- Audit logs viewer
- Report generation
- Data export capabilities

---

### Agency Portal (Facilities Portal) Features

#### 1. Authentication & Authorization
- Standard login route (main portal)
- Authentication against `users` table
- Role-based dashboard
- Permission-based feature visibility
- Single sign-on (optional)

#### 2. User Management
- **Add Users**
  - Create doctors, pharmacists, staff
  - Assign to facilities
  - Set permissions
  - Define access levels
  
- **Manage Users**
  - View all agency users
  - Edit user profiles
  - Change facility assignments
  - Update permissions
  - Deactivate users
  
- **User Types**
  - Doctors (view-only inventory access)
  - Pharmacists (order & dispensary access)
  - Management (multi-facility view)
  - Agency admins (full agency management)
  - Staff (limited data entry)

#### 3. Facility Management
- **Facility Grouping**
  - Create custom groupings
  - Assign facilities to multiple groups
  - Edit grouping definitions
  - View facilities by grouping
  
- **Facility Operations**
  - Add new facilities
  - Edit facility details
  - Link facilities to groupings
  - Assign users to facilities
  - Set facility-specific permissions

#### 4. Pharmacy Order Management
- **Order Entry Form**
  - Add new pharmacy orders
  - Multi-line item entry
  - Supplier information
  - Expected delivery date
  - Order status tracking
  
- **Order Features**
  - Save as draft
  - Finalize orders
  - Edit pending orders
  - Cancel orders
  - Order history
  - Receive/reconcile orders

#### 5. Pharmacy Dispensary
- **Dispensing Interface**
  - Record medication dispensing
  - Patient information capture
  - Quantity tracking
  - Stock validation
  - Prescription linking
  
- **Dispensary Features**
  - Real-time inventory check
  - Automatic stock updates
  - Dispensing history
  - Return/adjustment entries
  - Batch tracking
  - Expiry date monitoring

#### 6. Inventory Management
- **View Access (Doctors)**
  - Read-only inventory view
  - Linked facility access only
  - Search medications
  - Check availability
  - View stock levels
  
- **View Access (Management)**
  - Multi-facility inventory view
  - Grouping-based access
  - Consolidated reports
  - Stock level alerts
  - Trend analysis
  
- **Inventory Features**
  - Real-time stock levels
  - Low stock alerts
  - Expiry tracking
  - Medication search
  - Filter and sort options
  - Export capabilities

#### 7. Reporting & Analytics
- Inventory reports
- Dispensing reports
- Order history reports
- User activity reports
- Facility performance metrics
- Custom report builder

#### 8. Permissions System
- Granular permission controls
- Feature-level access
- Data-level access (facility/grouping)
- Permission templates by role
- Custom permission assignment
- Permission audit trail

---

## Database Schema Overview

### Tables Referenced

#### `dakoii_users`
- Stores Dakoii super admin users
- Separate from agency users
- Access to Dakoii Portal only

#### `agency`
- Stores all agencies (PHAs)
- Agency-level configuration
- Managed by Dakoii Portal

#### `users`
- Stores all agency admin users
- Stores all agency staff (doctors, pharmacists, management)
- Links to `agency` table
- Permission assignments
- Facility associations

---

## Permission Matrix

| User Type | Dakoii Portal | Agency CRUD | User Management | Orders | Dispensary | View Inventory | Multi-Facility View |
|-----------|---------------|-------------|-----------------|--------|------------|----------------|---------------------|
| Dakoii Super Admin | ✓ | ✓ | Agency Admins Only | ✗ | ✗ | ✗ | ✗ |
| Agency Admin | ✗ | ✗ | ✓ (Agency Users) | ✗ | ✗ | ✓ | ✓ (All Facilities) |
| Pharmacist | ✗ | ✗ | ✗ | ✓ | ✓ | ✓ (Own Facility) | ✗ |
| Doctor | ✗ | ✗ | ✗ | ✗ | ✗ | ✓ (Linked Facility) | ✗ |
| Management | ✗ | ✗ | ✗ | ✗ | ✗ | ✓ (Assigned Groupings) | ✓ (Assigned Groupings) |

---

## Navigation Flow

### Dakoii Portal
```
/dakoii (Login)
  → Dashboard
    → Agencies
      → Create Agency
      → View Agencies
      → Edit Agency
      → Deactivate Agency
    → Agency Admin Users
      → Create User
      → View Users
      → Edit User
      → Deactivate User
    → System Settings
    → Reports
```

### Agency Portal
```
/ (Login)
  → Dashboard (Role-based)
    → User Management (Admin)
      → Add Users
      → Manage Users
      → Assign Permissions
    → Facilities (Admin)
      → Manage Facilities
      → Create Groupings
      → Assign Groupings
    → Pharmacy Orders (Pharmacist)
      → Add Order
      → View Orders
      → Receive Orders
    → Dispensary (Pharmacist)
      → Dispense Medications
      → View Dispensing History
    → Inventory (All Users)
      → View Stock (Role-based scope)
      → Search Medications
    → Reports (Management/Admin)
      → Generate Reports
      → Export Data
```

---

## Technical Considerations

### Security
- Role-based access control (RBAC)
- Permission-based feature gates
- Secure password policies
- Session timeout management
- Audit logging for all actions
- Data encryption at rest and in transit

### Performance
- Optimized queries for multi-facility views
- Caching for frequently accessed data
- Pagination for large datasets
- Asynchronous processing for reports
- Real-time updates for inventory

### Scalability
- Support for multiple agencies
- Handle thousands of facilities
- Manage tens of thousands of users
- Process high-volume transactions
- Flexible grouping system

### User Experience
- Intuitive navigation
- Role-appropriate interfaces
- Responsive design
- Clear permission indicators
- Helpful error messages
- Progressive disclosure of complexity

---

## Future Enhancements (Out of Scope for MVP)

- Mobile application
- Barcode scanning for inventory
- Integration with external pharmacy systems
- Advanced analytics and AI-powered insights
- Automated reordering
- Patient portal integration
- Telemedicine integration
- Multi-language support
- Advanced reporting with custom dashboards

---

**Document Version:** 1.0  
**Last Updated:** November 18, 2025  
**Status:** Draft for Review