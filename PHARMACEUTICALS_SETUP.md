# Pharmaceuticals Management Setup Guide

This document provides complete instructions for setting up and using the Pharmaceuticals Management feature in the Dakoii Portal.

## Overview

The Pharmaceuticals Management system allows you to:
- Manage pharmaceutical categories
- Manage pharmaceutical products
- Track product information including pricing, dosage, manufacturer, etc.
- Monitor inventory levels and reorder points
- Set expiry alerts for products

## Database Setup

### Step 1: Execute SQL Script

1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Select the `pharmist_db` database
3. Click on the "SQL" tab
4. Open the file `database_setup_pharmaceuticals.sql` from the project root
5. Copy all the SQL content and paste it into the SQL query box
6. Click "Go" to execute the script

This will create:
- `pharmaceutical_categories` table
- `pharmaceuticals` table
- Sample pharmaceutical categories (Analgesics, Antibiotics, etc.)

### Database Tables Structure

#### pharmaceutical_categories
- `id` - Primary key
- `category_code` - Unique category code (e.g., ANALG, ANTIBIO)
- `name` - Category name
- `description` - Category description
- `status` - active/inactive
- `created_at` - Timestamp
- `updated_at` - Timestamp

#### pharmaceuticals
- `id` - Primary key
- `category_id` - Foreign key to pharmaceutical_categories
- `catalog_number` - Unique catalog number
- `generic_name` - Generic/scientific name (required)
- `item_description` - Product description
- `remarks` - Additional remarks/notes
- `dosage_form` - Form (Tablet, Capsule, Syrup, etc.)
- `strength` - Dosage strength (e.g., 500mg)
- `unit_of_measure` - Unit (text input: Box, Bottle, Piece, etc.)
- `reorder_level` - Minimum stock level before reorder
- `storage_conditions` - Storage requirements
- `expiry_alert_days` - Days before expiry to alert
- `status` - active/inactive/discontinued
- `created_at` - Timestamp
- `updated_at` - Timestamp

## Features Created

### 1. Models
- **PharmaceuticalCategoryModel** (`app/Models/PharmaceuticalCategoryModel.php`)
  - Manages pharmaceutical categories
  - Includes methods for active categories, category count, search, etc.

- **PharmaceuticalModel** (`app/Models/PharmaceuticalModel.php`)
  - Manages pharmaceutical products
  - Includes methods for products with category info, search, reorder alerts, etc.

### 2. Controllers
- **DakoiiPharmaceuticalCategory** (`app/Controllers/DakoiiPharmaceuticalCategory.php`)
  - Handles CRUD operations for categories
  - Methods: index, create, store, show, edit, update, delete

- **DakoiiPharmaceutical** (`app/Controllers/DakoiiPharmaceutical.php`)
  - Handles CRUD operations for pharmaceuticals
  - Methods: index, create, store, show, edit, update, delete

### 3. Views

#### Pharmaceutical Categories
- **pharmaceutical_category_index.php** - List all categories with statistics
- **pharmaceutical_category_create.php** - Create new category
- **pharmaceutical_category_edit.php** - Edit existing category
- **pharmaceutical_category_view.php** - View category details and associated products

#### Pharmaceuticals
- **pharmaceutical_index.php** - List all pharmaceuticals with statistics
- **pharmaceutical_create.php** - Create new pharmaceutical product
- **pharmaceutical_edit.php** - Edit existing pharmaceutical
- **pharmaceutical_view.php** - View pharmaceutical details

### 4. Routes
All routes are prefixed with `dakoii/` and require authentication:

#### Category Routes
- GET `dakoii/pharmaceutical-categories` - List categories
- GET `dakoii/pharmaceutical-categories/create` - Create category form
- POST `dakoii/pharmaceutical-categories/store` - Store new category
- GET `dakoii/pharmaceutical-categories/view/{id}` - View category
- GET `dakoii/pharmaceutical-categories/edit/{id}` - Edit category form
- POST `dakoii/pharmaceutical-categories/update/{id}` - Update category
- DELETE `dakoii/pharmaceutical-categories/delete/{id}` - Delete category

#### Pharmaceutical Routes
- GET `dakoii/pharmaceuticals` - List pharmaceuticals
- GET `dakoii/pharmaceuticals/create` - Create pharmaceutical form
- POST `dakoii/pharmaceuticals/store` - Store new pharmaceutical
- GET `dakoii/pharmaceuticals/view/{id}` - View pharmaceutical
- GET `dakoii/pharmaceuticals/edit/{id}` - Edit pharmaceutical form
- POST `dakoii/pharmaceuticals/update/{id}` - Update pharmaceutical
- DELETE `dakoii/pharmaceuticals/delete/{id}` - Delete pharmaceutical

## How to Access

### Via Browser (XAMPP)

1. Ensure XAMPP is running (Apache and MySQL)
2. Login to Dakoii Portal: `http://localhost/pharmist/dakoii`
3. Use your Dakoii admin credentials
4. After login, you'll see new menu items in the sidebar:
   - **Pharmaceutical Categories**
   - **Pharmaceuticals**

## Usage Guide

### Managing Pharmaceutical Categories

1. **Create a Category**
   - Click "Pharmaceutical Categories" in the sidebar
   - Click "Create Category" button
   - Fill in:
     - Category Code (e.g., ANALG) - will be auto-uppercased
     - Category Name (e.g., Analgesics)
     - Description (optional)
     - Status (Active/Inactive)
   - Click "Create Category"

2. **View Categories**
   - Lists all categories with product count
   - Shows active/inactive status
   - Displays creation and update timestamps

3. **Edit/Delete Categories**
   - Click edit icon to modify category
   - Click delete icon to remove (only if no products are associated)

### Managing Pharmaceuticals

1. **Create a Pharmaceutical Product**
   - Click "Pharmaceuticals" in the sidebar
   - Click "Create Pharmaceutical" button
   - Fill in the form sections:
     
     **Basic Information:**
     - Category (select from dropdown)
     - Product Code (e.g., PARA500) - will be auto-uppercased
     - Product Name (e.g., Paracetamol)
     - Generic Name (e.g., Acetaminophen)
     - Description
     
     **Product Details:**
     - Manufacturer
     - Dosage Form (Tablet, Capsule, Syrup, etc.)
     - Strength (e.g., 500mg)
     - Unit of Measure (Box, Bottle, Piece, etc.)
     - Unit Price
     
     **Inventory & Storage:**
     - Reorder Level (minimum stock before alert)
     - Expiry Alert Days (default: 30 days)
     - Storage Conditions
     - Status (Active/Inactive/Discontinued)
   
   - Click "Create Pharmaceutical"

2. **View Pharmaceuticals**
   - Lists all products with key information
   - Shows statistics: Total Products, Active, Discontinued
   - Filter and search using DataTables
   - View detailed information for each product

3. **Edit/Delete Pharmaceuticals**
   - Click edit icon to modify product
   - Click delete icon to remove product
   - All changes are logged with timestamps

## Features & Functionality

### Data Validation
- Required fields are validated
- Unique constraints on codes (category_code, product_code)
- Email format validation
- Numeric validations for prices and quantities
- Length constraints on text fields

### AJAX Form Submissions
- All forms use AJAX for smooth user experience
- Real-time validation error display
- Success/error notifications using SweetAlert2
- Automatic CSRF token refresh

### DataTables Integration
- Sortable columns
- Search functionality
- Pagination
- Responsive design
- Custom filtering options

### Security
- CSRF protection on all forms
- Session-based authentication
- Input sanitization
- SQL injection prevention via CodeIgniter 4 Query Builder

### User Experience
- Modern, clean Bootstrap 5 interface
- Responsive design (mobile-friendly)
- Icon-based navigation
- Color-coded status badges
- Confirmation dialogs for delete actions
- Auto-uppercase for codes
- Tooltips and help text

## File Structure

```
pharmist/
├── database_setup_pharmaceuticals.sql
├── app/
│   ├── Controllers/
│   │   ├── DakoiiPharmaceuticalCategory.php
│   │   └── DakoiiPharmaceutical.php
│   ├── Models/
│   │   ├── PharmaceuticalCategoryModel.php
│   │   └── PharmaceuticalModel.php
│   ├── Views/
│   │   └── dakoii/
│   │       ├── pharmaceutical_category/
│   │       │   ├── pharmaceutical_category_index.php
│   │       │   ├── pharmaceutical_category_create.php
│   │       │   ├── pharmaceutical_category_edit.php
│   │       │   └── pharmaceutical_category_view.php
│   │       └── pharmaceutical/
│   │           ├── pharmaceutical_index.php
│   │           ├── pharmaceutical_create.php
│   │           ├── pharmaceutical_edit.php
│   │           └── pharmaceutical_view.php
│   └── Config/
│       └── Routes.php (updated)
└── PHARMACEUTICALS_SETUP.md (this file)
```

## Testing Checklist

### Pharmaceutical Categories
- [ ] Create a new category
- [ ] View category list
- [ ] View single category details
- [ ] Edit a category
- [ ] Try to delete a category with products (should fail)
- [ ] Delete a category without products
- [ ] Test validation (empty fields, duplicate codes)
- [ ] Test search functionality
- [ ] Test status filtering

### Pharmaceuticals
- [ ] Create a new pharmaceutical
- [ ] View pharmaceutical list
- [ ] View single pharmaceutical details
- [ ] Edit a pharmaceutical
- [ ] Delete a pharmaceutical
- [ ] Test validation (empty fields, duplicate codes)
- [ ] Test all dropdown selections
- [ ] Test price input (decimal values)
- [ ] Test numeric fields (reorder level, expiry days)
- [ ] Test search functionality
- [ ] Test status filtering (active, inactive, discontinued)

## Troubleshooting

### Issue: Tables not created
**Solution:** Check if the SQL script executed successfully in phpMyAdmin. Look for any error messages.

### Issue: Routes not working (404 errors)
**Solution:** Clear CodeIgniter cache by deleting files in `writable/cache/`

### Issue: CSRF token errors
**Solution:** The forms include automatic CSRF token refresh. Ensure JavaScript is enabled.

### Issue: Sidebar menu items not showing
**Solution:** Clear browser cache and ensure you're logged in as Dakoii admin.

### Issue: Database connection errors
**Solution:** Verify database settings in `app/Config/Database.php`

## Future Enhancements

Potential features to add:
- Inventory stock tracking
- Batch number tracking
- Expiry date management
- Supplier management
- Purchase order integration
- Barcode/QR code generation
- Import/Export functionality (CSV, Excel)
- Advanced reporting and analytics
- Audit trail logging
- Multi-language support

## Support

For issues or questions:
1. Check this documentation
2. Review CodeIgniter 4 documentation
3. Check the error logs in `writable/logs/`
4. Contact the development team

## Version History

- **v1.0** (2025-11-18) - Initial release
  - Pharmaceutical categories CRUD
  - Pharmaceuticals CRUD
  - Basic inventory fields
  - Integration with Dakoii Portal

---

**Note:** This feature follows CodeIgniter 4 best practices and the project's existing coding standards.

