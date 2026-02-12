# TruckGo - Truck Dispatch & Tracking System

## 🚀 Setup Instructions

### 1. Database Setup
1. Go to http://localhost/phpmyadmin
2. Select **"New"** to create a new database
3. Name it **`truckgo`** (lowercase)
4. Go to **SQL tab** and run the contents of `database.sql`
5. Run this SQL to add the status column:
```sql
ALTER TABLE users ADD COLUMN IF NOT EXISTS status ENUM('active', 'restricted', 'inactive') DEFAULT 'active' AFTER role;
```

### 2. File Location
- Place all files in: `C:\xampp\htdocs\TruckGo\`
- Access at: http://localhost/TruckGo

### 3. Configuration
- Database: `config.php` - Already configured for localhost
- API Base URL: Automatically detected (no manual setup needed)

---

## 👥 User Roles & Access

### Client
- **Register:** http://localhost/TruckGo/client-register.php
- **Login:** Select "Client" role
- **Dashboard:** client-dashboard.php
- **Profile:** client-profile.php
- **Features:**
  - Request shipments
  - View shipment status
  - Edit profile (company info)
  - Track deliveries

### Driver
- **Register:** http://localhost/TruckGo/driver-register.php
- **Login:** Select "Driver" role
- **Dashboard:** driver-dashboard.php
- **Profile:** driver-profile.php
- **Features:**
  - View assigned shipments
  - Update availability
  - Accept/reject jobs
  - View route

### Coordinator
- **Register:** http://localhost/TruckGo/coordinator-register.php
- **Login:** Select "Coordinator" role
- **Dashboard:** coordinator-dashboard.php
- **Profile:** coordinator-profile.php
- **Features:**
  - Manage tasks
  - Assign drivers
  - Monitor operations
  - Edit region info

### Admin
- **Register:** http://localhost/TruckGo/admin-register.php
- **Admin Code:** `TRUCKGO_ADMIN_2024`
- **Login:** Select "Administrator" role
- **Dashboard:** admin-dashboard.php
- **Profile:** admin-profile.php
- **Features:**
  - Monitor all users (drivers, clients, coordinators)
  - Delete users
  - Restrict/unrestrict users
  - View system statistics
  - Real-time shipment tracking

---

## 🔐 Authentication Flow

1. User registers with role-specific form
2. Password is hashed with bcrypt
3. JWT token created on login
4. Token stored in browser localStorage
5. Auto-redirect to role-specific dashboard
6. Auth expires on logout or browser close

---

## 📊 API Endpoints

### Authentication
- `POST /api/login.php` - Login user
- `POST /api/register.php` - Register new user
- `GET /api/profile.php` - Get user profile
- `POST /api/profile.php` - Update profile

### Shipments
- `GET /api/client/shipments.php` - Get client shipments
- `POST /api/client/shipments.php` - Create shipment

### Admin
- `GET /api/admin/monitor.php?type=stats` - Get statistics
- `GET /api/admin/monitor.php?type=drivers` - List drivers
- `GET /api/admin/monitor.php?type=clients` - List clients
- `GET /api/admin/monitor.php?type=coordinators` - List coordinators
- `POST /api/admin/users.php` - Delete/restrict users

---

## 🗄️ Database Schema

### Users Table
- id, username, password, email, role, status, created_at, updated_at

### Drivers Table
- id, user_id, full_name, phone, license_no, vehicle_type, plate, status

### Clients Table
- id, user_id, company, contact_name, contact_phone, email

### Coordinators Table
- id, user_id, full_name, phone, region

### Shipments Table
- id, external_id, client_id, driver_id, coordinator_id, pickup, delivery, truck_type, weight_lbs, status, created_at

---

## 🐛 Known Issues & Fixes

### Fixed Issues
- ✅ Database connection errors - Fixed by correcting database name case
- ✅ API path issues - Fixed by using `__DIR__` for absolute paths
- ✅ Missing app.js - Created with all necessary functions
- ✅ Role validation - Added role verification on login
- ✅ Navigation links - Cleaned up and organized
- ✅ Toast notifications - Increased display time to 20 seconds
- ✅ Profile pages - Created separate pages for each role
- ✅ Admin monitoring - Full user management system

### Troubleshooting

**"Error loading stats" or "Unauthorized"**
- Make sure you're logged in as admin
- Check admin-dashboard.php is accessed with admin credentials
- Verify status column exists in database (run SQL migration)

**API Returns 404**
- Check file paths are correct
- Verify `config.php` is in root TruckGo folder
- Clear browser cache and try again

**Login redirect to wrong page**
- Clear localStorage: Open F12 Console → localStorage.clear()
- Log out and log back in
- Select correct role during login

**Profile not loading**
- Make sure your profile data exists in database
- Check browser console (F12) for detailed errors
- Try re-saving profile

---

## 🚀 Quick Start

```bash
# 1. Create database in phpMyAdmin
# 2. Import database.sql and run status column SQL
# 3. Start XAMPP (Apache + MySQL)
# 4. Access: http://localhost/TruckGo
# 5. Register new account and log in
```

---

## 📝 Features Checklist

- [x] User registration (Client, Driver, Coordinator, Admin)
- [x] Login with role selection
- [x] Role-specific dashboards
- [x] User profiles with edit functionality
- [x] Shipment request form
- [x] Admin monitoring dashboard
- [x] User management (delete/restrict)
- [x] JWT token authentication
- [x] Toast notifications
- [x] Real-time quote calculator
- [x] Responsive design
- [x] Error handling

---

## 👨‍💻 Support

For issues or questions, check:
1. Browser console (F12) for error messages
2. Database logs in phpMyAdmin
3. API response in Network tab (F12 → Network)
4. localStorage for token status (F12 → Application → Storage)

---

**Version:** 1.0.0  
**Last Updated:** January 24, 2026  
**Status:** Production Ready
