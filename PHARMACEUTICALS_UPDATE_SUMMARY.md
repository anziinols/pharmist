# Pharmaceuticals Database Update Summary

## Date: November 18, 2024

## Overview
This document summarizes the database schema and application changes made to the pharmaceuticals management system.

## Database Changes

### Fields Renamed
1. **`product_code`** → **`catalog_number`**
   - Unique catalog number to identify pharmaceutical products

### Fields Removed
1. **`name`** (Product Name) - Removed
2. **`manufacturer`** - Removed
3. **`unit_price`** - Removed

### Fields Modified
1. **`generic_name`**
   - Changed from optional to **REQUIRED**
   - Now the primary name field for pharmaceutical products

2. **`description`** → **`item_description`**
   - Renamed to better reflect its purpose

3. **`unit_of_measure`**
   - Changed from dropdown select to **text input field**
   - Users can now enter any unit value (e.g., Box, Bottle, Piece, Pack, Vial, Tube, etc.)

### Fields Added
1. **`remarks`** (TEXT)
   - New field for additional notes and remarks about pharmaceutical items

## Current Database Schema

### pharmaceuticals Table Structure

| Field Name | Type | Constraints | Description |
|------------|------|-------------|-------------|
| `id` | INT(11) UNSIGNED | PRIMARY KEY, AUTO_INCREMENT | Unique identifier |
| `category_id` | INT(11) UNSIGNED | NOT NULL, FOREIGN KEY | Reference to pharmaceutical_categories table |
| `catalog_number` | VARCHAR(100) | NOT NULL, UNIQUE | Unique catalog number (formerly product_code) |
| `generic_name` | VARCHAR(255) | NOT NULL | Generic/scientific name (now required) |
| `item_description` | TEXT | NULL | Product description (formerly description) |
| `remarks` | TEXT | NULL | Additional remarks/notes |
| `dosage_form` | VARCHAR(100) | NULL | e.g., Tablet, Capsule, Syrup, Injection |
| `strength` | VARCHAR(100) | NULL | e.g., 500mg, 10ml |
| `unit_of_measure` | VARCHAR(50) | NULL | Text input for unit (e.g., Box, Bottle, Piece) |
| `reorder_level` | INT(11) | NULL, DEFAULT 0 | Minimum stock level before reorder |
| `storage_conditions` | TEXT | NULL | Storage requirements |
| `expiry_alert_days` | INT(11) | NULL, DEFAULT 30 | Days before expiry to alert |
| `status` | ENUM | NOT NULL, DEFAULT 'active' | active/inactive/discontinued |
| `created_at` | DATETIME | NULL | Record creation timestamp |
| `updated_at` | DATETIME | NULL | Record update timestamp |

## Files Modified

### 1. Database Migration
- **File**: `app/Database/Migrations/2024-11-18-120000_UpdatePharmaceuticalsTable.php`
- **Action**: Created new migration to update table structure
- **Changes**:
  - Renamed `product_code` to `catalog_number`
  - Renamed `description` to `item_description`
  - Dropped `name`, `manufacturer`, `unit_price` columns
  - Added `remarks` column

### 2. Model Updates
- **File**: `app/Models/PharmaceuticalModel.php`
- **Changes**:
  - Updated `$allowedFields` array with new field names
  - Updated validation rules to reflect new structure
  - Updated validation messages
  - Updated `searchPharmaceuticals()` method to search new fields

### 3. Controller Updates
- **File**: `app/Controllers/DakoiiPharmaceutical.php`
- **Changes**:
  - Updated `store()` method validation rules and data array
  - Updated `update()` method validation rules and data array
  - Removed references to old fields

### 4. View Files Updated

#### Create View
- **File**: `app/Views/dakoii/pharmaceutical/pharmaceutical_create.php`
- **Changes**:
  - Changed "Product Code" input to "Catalog Number"
  - Removed "Product Name" field
  - Made "Generic Name" required
  - Renamed "Description" to "Item Description"
  - Added "Remarks" field
  - Removed "Manufacturer" field
  - Removed "Unit Price" field
  - Changed "Unit of Measure" from dropdown to text input
  - Updated JavaScript to handle catalog_number field

#### Edit View
- **File**: `app/Views/dakoii/pharmaceutical/pharmaceutical_edit.php`
- **Changes**: Same as Create View (fields updated to match new structure)

#### View/Details Page
- **File**: `app/Views/dakoii/pharmaceutical/pharmaceutical_view.php`
- **Changes**:
  - Updated display fields to show new field names
  - Removed manufacturer and unit price sections
  - Added remarks display section

#### Index/List Page
- **File**: `app/Views/dakoii/pharmaceutical/pharmaceutical_index.php`
- **Changes**:
  - Updated table headers
  - Updated table data columns
  - Now displays: Catalog Number, Generic Name, Category, Dosage Form, Strength, Unit, Status

### 5. Documentation Updates
- **File**: `database_setup_pharmaceuticals.sql`
- **Changes**: Updated SQL CREATE TABLE statement with new schema

- **File**: `PHARMACEUTICALS_SETUP.md`
- **Changes**: Updated database structure documentation

## Migration Execution

The migration was successfully executed:

```
php spark migrate

CodeIgniter v4.6.3 Command Line Tool - Server Time: 2025-11-18 09:07:22 UTC+00:00

Running all new migrations...
	Running: (App) 2024-11-18-120000_App\Database\Migrations\UpdatePharmaceuticalsTable
Migrations complete.
```

## Testing Instructions

To test the updated system:

1. **Access the Pharmaceuticals Module**
   - Navigate to: `http://localhost/pharmist/public/dakoii/pharmaceuticals`
   - Login with Dakoii credentials

2. **Test Create Functionality**
   - Click "Create Pharmaceutical" button
   - Fill in the form with the new fields:
     - Select a Category (required)
     - Enter Catalog Number (required, auto-uppercase)
     - Enter Generic Name (required)
     - Enter Item Description (optional)
     - Enter Remarks (optional)
     - Select Dosage Form (optional)
     - Enter Strength (optional)
     - Enter Unit of Measure as text (optional)
     - Set Reorder Level (optional)
     - Set Expiry Alert Days (optional)
     - Enter Storage Conditions (optional)
     - Select Status (required, default: active)
   - Submit the form

3. **Test View/List Functionality**
   - Verify the list displays correctly with new column headers
   - Check that all pharmaceutical items show proper data

4. **Test View Details**
   - Click on any pharmaceutical item to view details
   - Verify all fields display correctly

5. **Test Edit Functionality**
   - Click edit on any pharmaceutical item
   - Verify form loads with existing data
   - Make changes and save
   - Verify changes are saved correctly

6. **Test Search Functionality**
   - Use the DataTable search to find items by:
     - Catalog Number
     - Generic Name
     - Item Description
     - Remarks
     - Category Name

## Important Notes

1. **Data Migration**: Any existing pharmaceutical records will have lost data in the removed fields (name, manufacturer, unit_price). This is expected as per the requirements.

2. **Catalog Number**: All existing `product_code` values have been renamed to `catalog_number` automatically by the migration.

3. **Generic Name**: The generic_name field is now required. Ensure all pharmaceutical items have a generic name populated.

4. **Unit of Measure**: This is now a free-text field instead of a dropdown, providing more flexibility.

5. **Category Requirement**: Each pharmaceutical item must be attached to a pharmaceutical category via the `category_id` foreign key.

## Rollback Information

If you need to rollback these changes:

```bash
php spark migrate:rollback
```

This will:
- Rename `catalog_number` back to `product_code`
- Rename `item_description` back to `description`
- Remove the `remarks` column
- Add back `name`, `manufacturer`, and `unit_price` columns

## Next Steps

1. Test the application thoroughly
2. Report any issues found during testing
3. If everything works correctly, the migration is complete

---

**Status**: ✅ Migration Completed Successfully
**Migration File**: `app/Database/Migrations/2024-11-18-120000_UpdatePharmaceuticalsTable.php`
**Execution Date**: November 18, 2024

