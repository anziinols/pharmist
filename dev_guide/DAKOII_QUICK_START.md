# Dakoii Portal - Quick Start Guide

## 🚀 Quick Setup (3 Steps)

### 1️⃣ Run Migration
```bash
php spark migrate
```

### 2️⃣ Seed Default Admin User
```bash
php spark db:seed DakoiiUserSeeder
```

### 3️⃣ Access & Login
- **URL:** `http://localhost/pharmist/dakoii`
- **Username:** `dakoii_admin` (or `admin@dakoiims.com`)
- **Password:** `Admin@123`

---

## 📁 Files Created

### Controllers
- `app/Controllers/Dakoii.php` - Main controller with login/logout/dashboard methods

### Views
- `app/Views/dakoii/dakoii_login.php` - Login page with modern design
- `app/Views/dakoii/dakoii_dashboard.php` - Dashboard with sidebar & stats

### Database
- `app/Database/Seeds/DakoiiUserSeeder.php` - Creates default admin user

### Configuration
- `app/Config/Routes.php` - Added Dakoii routes group

---

## 🔐 Default Credentials

| Field | Value |
|-------|-------|
| Username | `dakoii_admin` |
| Email | `admin@dakoiims.com` |
| Password | `Admin@123` |

**⚠️ Important:** Change password after first login!

---

## 🧪 Test Checklist

- [ ] Navigate to `/dakoii`
- [ ] Login with default credentials
- [ ] Verify dashboard loads
- [ ] Check user dropdown menu
- [ ] Test logout functionality
- [ ] Try accessing `/dakoii/dashboard` without login (should redirect)
- [ ] Try wrong password (should show error)

---

## 🎨 Features Included

✅ Secure authentication system  
✅ Session management  
✅ Password hashing  
✅ CSRF protection  
✅ Modern, responsive UI  
✅ Dashboard with statistics cards  
✅ User profile menu  
✅ Error handling & validation  
✅ Auto-dismissing alerts  
✅ Password visibility toggle  

---

## 📞 Need Help?

See full documentation: `dev_guide/DAKOII_PORTAL_SETUP.md`

