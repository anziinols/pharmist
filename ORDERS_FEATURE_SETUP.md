# Orders Management Feature - Setup Complete

## Overview

The Orders Management feature has been successfully implemented for the agency portal! Pharmacists and administrators can now create, manage, and track pharmaceutical orders through the system.

**Developed by:** Dakoii Systems  
**Website:** www.dakoiims.com  
**Email:** info@dakoiims.com

---

## What Was Created

### 1. **Database Tables**

#### Orders Table (`orders`)
- Stores order header information
- Links to agency, facility, and user who created the order
- Tracks supplier information
- Manages order dates (order date, expected delivery, actual delivery)
- Stores order status (draft, pending, confirmed, received, cancelled)
- Tracks total amount

#### Order Items Table (`order_items`)
- Stores individual line items for each order
- Product information (name, code, description)
- Quantity and unit information
- Pricing (unit price and total price)
- Batch number and expiry date tracking
- Item-specific notes

### 2. **Models**

#### OrderModel (`app/Models/OrderModel.php`)
- Manages orders with full CRUD operations
- Provides methods to:
  - Get orders with related data (agency, facility, user)
  - Filter orders by facility, status
  - Generate unique order numbers
  - Calculate order statistics
  - Search orders

#### OrderItemModel (`app/Models/OrderItemModel.php`)
- Manages order line items
- Provides methods to:
  - Get items by order
  - Calculate order totals
  - Update item totals
  - Delete items by order

### 3. **Controller** (`app/Controllers/AgencyOrder.php`)
- Complete RESTful CRUD operations
- Authentication and authorization checks
- Transaction-based order creation/updates
- Role-based access control (admin and pharmacist only)
- Status-based edit/delete restrictions

### 4. **Views**

#### Order Index (`app/Views/agency/order/order_index.php`)
- Statistics dashboard (total orders, pending, received, total amount)
- DataTables-powered order listing
- Status badges with color coding
- Search and filter capabilities
- Role-based action buttons

#### Order Create (`app/Views/agency/order/order_create.php`)
- Dynamic order form with multiple sections
- Auto-generated order numbers
- Supplier information capture
- Dynamic line items (add/remove)
- Real-time total calculation
- Form validation with AJAX submission

#### Order Edit (`app/Views/agency/order/order_edit.php`)
- Pre-filled form with existing data
- Edit existing line items
- Add/remove items dynamically
- Status updates
- Transaction-based updates

#### Order View (`app/Views/agency/order/order_view.php`)
- Comprehensive order details display
- Supplier and facility information
- Complete line items table
- Order timeline (dates)
- Status indicators
- Action buttons based on status

### 5. **Routes** (`app/Config/Routes.php`)
Added RESTful routes for orders:
- `GET agency/orders` - List all orders
- `GET agency/orders/create` - Show create form
- `POST agency/orders/store` - Store new order
- `GET agency/orders/view/:id` - View order details
- `GET agency/orders/edit/:id` - Show edit form
- `POST agency/orders/update/:id` - Update order
- `DELETE agency/orders/delete/:id` - Delete order

### 6. **Navigation**
- Updated agency template sidebar
- Orders menu item activated for admin and pharmacist users
- Active menu highlighting

---

## Features Implemented

### ✓ Order Management
- **Create Orders**: Multi-step form with order details, supplier info, and line items
- **View Orders**: Comprehensive order listing with statistics
- **Edit Orders**: Update draft and pending orders
- **Delete Orders**: Delete draft orders only
- **Order Details**: Complete order information display

### ✓ Order Items
- **Dynamic Line Items**: Add/remove items as needed
- **Product Information**: Name, code, description
- **Quantity Management**: Quantity, unit, pricing
- **Batch Tracking**: Batch numbers and expiry dates
- **Item Notes**: Item-specific notes

### ✓ Order Status Workflow
- **Draft**: Initial creation, fully editable, can be deleted
- **Pending**: Submitted orders, can be edited
- **Confirmed**: Confirmed by supplier, view-only
- **Received**: Order delivered, view-only
- **Cancelled**: Cancelled orders, view-only

### ✓ Supplier Management
- Supplier name, contact person
- Email and phone tracking
- Supplier history across orders

### ✓ Financial Tracking
- Unit price and quantity
- Automatic total calculation per item
- Order-level total amount
- Total amount statistics

### ✓ Security & Access Control
- Role-based access (admin and pharmacist only)
- Agency-level data isolation
- User attribution (tracks who created each order)
- Status-based edit/delete restrictions
- CSRF protection on all forms

### ✓ User Experience
- Modern, responsive design
- Real-time calculations
- Dynamic form elements
- SweetAlert2 confirmations
- DataTables for sorting/searching
- Status color coding
- Form validation with error messages

---

## Database Schema

### Orders Table Structure
```sql
CREATE TABLE orders (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE,
    agency_id INT(11) UNSIGNED,
    facility_id INT(11) UNSIGNED,
    user_id INT(11) UNSIGNED,
    supplier_name VARCHAR(255),
    supplier_contact VARCHAR(100),
    supplier_email VARCHAR(255),
    supplier_phone VARCHAR(20),
    order_date DATE,
    expected_delivery_date DATE,
    actual_delivery_date DATE,
    total_amount DECIMAL(15,2),
    notes TEXT,
    status ENUM('draft','pending','confirmed','received','cancelled'),
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (agency_id) REFERENCES agency(id) ON DELETE CASCADE,
    FOREIGN KEY (facility_id) REFERENCES facility(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### Order Items Table Structure
```sql
CREATE TABLE order_items (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT(11) UNSIGNED,
    product_name VARCHAR(255),
    product_code VARCHAR(100),
    description TEXT,
    quantity INT(11) UNSIGNED,
    unit VARCHAR(50),
    unit_price DECIMAL(15,2),
    total_price DECIMAL(15,2),
    batch_number VARCHAR(100),
    expiry_date DATE,
    notes TEXT,
    created_at DATETIME,
    updated_at DATETIME,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);
```

---

## Order Number Format

Orders are automatically assigned unique order numbers in the format:
```
ORD-YYYYMM-####
```

Example: `ORD-202511-0001`

- **ORD**: Prefix
- **YYYYMM**: Year and month
- **####**: Sequential number (resets each month)

---

## Permission Matrix

| User Type | View Orders | Create Orders | Edit Orders | Delete Orders |
|-----------|-------------|---------------|-------------|---------------|
| Admin | ✓ | ✓ | ✓ (draft/pending) | ✓ (draft only) |
| Pharmacist | ✓ | ✓ | ✓ (draft/pending) | ✓ (draft only) |
| Doctor | ✗ | ✗ | ✗ | ✗ |
| Management | ✗ | ✗ | ✗ | ✗ |
| Staff | ✗ | ✗ | ✗ | ✗ |

---

## Testing the Feature

### Access the Orders Page

1. Login to the agency portal as an **admin** or **pharmacist**:
   - Email: `admin@agency.com` or `pharmacist@agency.com`
   - Password: `password123`

2. Navigate to **Orders** from the sidebar menu

3. You should see the Orders Management page with statistics cards

### Create a New Order

1. Click **"Create New Order"** button

2. Fill in the order information:
   - Order number is auto-generated
   - Select a facility
   - Enter supplier information
   - Set order date and expected delivery date

3. Add order items:
   - Click **"Add Item"** to add line items
   - Fill in product details (name, code, quantity, price)
   - Optionally add batch number and expiry date
   - Click the X button to remove unwanted items

4. The total amount is calculated automatically

5. Choose a status (Draft, Pending, or Confirmed)

6. Click **"Create Order"**

### View Order Details

1. From the orders list, click the **eye icon** to view details

2. You'll see complete order information including:
   - Order and supplier details
   - All line items with pricing
   - Order dates and status
   - Created by information

### Edit an Order

1. From the orders list, click the **pencil icon** (only for draft/pending orders)

2. Modify any field as needed

3. Add or remove line items

4. Update status if needed

5. Click **"Update Order"**

### Delete an Order

1. From the orders list, click the **trash icon** (only for draft orders)

2. Confirm the deletion in the popup

3. The order will be permanently deleted

---

## Order Status Workflow

```
Draft → Pending → Confirmed → Received
  ↓
Cancelled (from any status)
```

### Status Descriptions

- **Draft**: Initial creation, fully editable, can be deleted
- **Pending**: Submitted for processing, can still be edited
- **Confirmed**: Confirmed by supplier, locked for editing
- **Received**: Order has been delivered and received
- **Cancelled**: Order cancelled, no further action

---

## API Endpoints

| Method | Endpoint | Description | Access |
|--------|----------|-------------|--------|
| GET | `/agency/orders` | List all orders | Admin, Pharmacist |
| GET | `/agency/orders/create` | Show create form | Admin, Pharmacist |
| POST | `/agency/orders/store` | Store new order | Admin, Pharmacist |
| GET | `/agency/orders/view/:id` | View order details | Admin, Pharmacist |
| GET | `/agency/orders/edit/:id` | Show edit form | Admin, Pharmacist |
| POST | `/agency/orders/update/:id` | Update order | Admin, Pharmacist |
| DELETE | `/agency/orders/delete/:id` | Delete order | Admin, Pharmacist |

---

## File Structure

```
pharmist/
├── app/
│   ├── Config/
│   │   └── Routes.php                         # Updated with order routes
│   ├── Controllers/
│   │   └── AgencyOrder.php                    # NEW: Order controller
│   ├── Models/
│   │   ├── OrderModel.php                     # NEW: Order model
│   │   └── OrderItemModel.php                 # NEW: Order item model
│   ├── Views/
│   │   └── agency/
│   │       ├── agency_template.php            # Updated sidebar menu
│   │       └── order/                         # NEW: Order views
│   │           ├── order_index.php
│   │           ├── order_create.php
│   │           ├── order_edit.php
│   │           └── order_view.php
│   └── Database/
│       └── Migrations/
│           ├── 2024-11-18-000007_CreateOrdersTable.php        # NEW
│           └── 2024-11-18-000008_CreateOrderItemsTable.php    # NEW
└── ORDERS_FEATURE_SETUP.md                    # This file
```

---

## Statistics Dashboard

The orders index page displays real-time statistics:

- **Total Orders**: Count of all orders
- **Pending Orders**: Orders awaiting processing
- **Received Orders**: Successfully received orders
- **Total Amount**: Sum of all non-cancelled orders

---

## Future Enhancements (Not in Current Scope)

- Integration with inventory (auto-update stock on receive)
- PDF generation for order printouts
- Email notifications to suppliers
- Purchase order approval workflow
- Recurring orders
- Supplier catalog integration
- Barcode scanning for receiving
- Order history analytics
- Supplier performance metrics

---

## Troubleshooting

### Issue: Can't see Orders menu
**Solution:** Ensure you're logged in as an admin or pharmacist user type.

### Issue: Can't edit an order
**Solution:** Only draft and pending orders can be edited. Confirmed and received orders are locked.

### Issue: Can't delete an order
**Solution:** Only draft orders can be deleted. Submit or cancel other orders instead.

### Issue: Total not calculating
**Solution:** Ensure both quantity and unit price are filled in for each item. The calculation happens on change events.

### Issue: Order number already exists
**Solution:** The order number is auto-generated and should be unique. If this happens, refresh the create page to get a new number.

---

## Support

For any issues or questions, please contact:
- **Email:** info@dakoiims.com
- **Website:** www.dakoiims.com

---

**Setup Complete!** The Orders Management feature is now ready to use.

**Last Updated:** November 18, 2025

