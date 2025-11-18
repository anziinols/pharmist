# Pharmist Setup Instructions

**Developed by:** Dakoii Systems
**Website:** www.dakoiims.com
**Email:** info@dakoiims.com

---

## Completed Setup Steps ✓

1. **URL Configuration**
   - ✓ Copied index.php from public folder to root
   - ✓ Updated paths in index.php
   - ✓ Created .htaccess for clean URLs (removed index.php from URLs)
   - ✓ Updated base URL to `http://localhost/pharmist/`
   - ✓ Set indexPage to empty string

2. **Database Configuration**
   - ✓ Database: `pharmist_db`
   - ✓ Username: `root`
   - ✓ Password: `` (empty)
   - ✓ Host: `localhost`

3. **Landing Page**
   - ✓ Removed default CodeIgniter welcome page
   - ✓ Created professional landing page
   - ✓ Created public template with Bootstrap 5

4. **Directory Structure**
   - ✓ Created `public/uploads/assets/images/` directory
   - ✓ Created `app/Views/templates/` directory

## Remaining Steps

### 1. Create Database

Before using the application, create the database in MySQL:

```sql
CREATE DATABASE pharmist_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
```

Or use phpMyAdmin at `http://localhost/phpmyadmin/`

### 2. Upload Logo and Favicon

**IMPORTANT:** Logo and favicon files should be located at:

- **Logo:** `public/assets/images/pharmist_logo.png`
- **Favicon:** `public/assets/images/pharmist_icon.ico`

The template is currently configured to use these files. Once you upload them, the color scheme can be adjusted based on your actual logo colors.

### 3. Update Color Scheme

After uploading your logo, update the CSS variables in `app/Views/templates/public_template.php` (around line 37):

```css
:root {
    --pharma-primary: #2c5f8d;     /* Update with your primary color */
    --pharma-secondary: #4a90c2;   /* Update with your secondary color */
    --pharma-accent: #6bbf59;      /* Update with your accent color */
    --pharma-light: #e8f4f8;       /* Update with your light background */
}
```

### 4. Access the Application

Once the database is created and logos are uploaded:

1. Start XAMPP Apache and MySQL
2. Navigate to: `http://localhost/pharmist/`
3. You should see the landing page

### 5. Alternative Access URLs

- With clean URLs: `http://localhost/pharmist/`
- Direct access: `http://localhost/pharmist/index.php`

## Tech Stack Included

The template includes all requested libraries via CDN:

- ✓ **Bootstrap 5** - Frontend framework
- ✓ **Bootstrap Icons** - Icon library
- ✓ **DataTables.js** - Table management with Bootstrap 5 theme
- ✓ **Select2.js** - Searchable dropdowns with Bootstrap 5 theme
- ✓ **SweetAlert2** - Beautiful alerts and confirmations
- ✓ **jQuery** - Required for DataTables and Select2
- ✓ **Spinner overlay** - Loading indicator

## Helper Functions Available

The template includes these JavaScript helper functions:

```javascript
// Spinner
showSpinner()
hideSpinner()

// SweetAlert helpers
showSuccess(message, title)
showError(message, title)
showWarning(message, title)
showInfo(message, title)
confirmAction(message, callback, title)
```

## File Structure

```
pharmist/
├── index.php                          # Front controller (moved from public/)
├── .htaccess                          # URL rewriting rules
├── app/
│   ├── Config/
│   │   ├── App.php                    # Updated base URL
│   │   └── Database.php               # Updated DB config
│   ├── Controllers/
│   │   └── Home.php                   # Updated to use landing page
│   └── Views/
│       ├── landing.php                # New landing page
│       └── templates/
│           └── public_template.php    # Main public template
├── public/
│   └── uploads/
│       └── assets/
│           └── images/                # Upload your logo/favicon here
└── writable/                          # Cache, logs, sessions
```

## Next Development Steps

1. Create login/authentication system
2. Create admin dashboard
3. Develop pharmacy management modules
4. Implement inventory management
5. Add prescription management
6. Build patient records system
7. Create reports and analytics

## Notes

- The application is configured for development environment
- For production, update the `.env` file with appropriate settings
- Ensure proper file permissions on `writable/` directory
- Consider enabling CSRF protection in production
