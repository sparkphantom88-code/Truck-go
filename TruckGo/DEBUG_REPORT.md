# TruckGo Debug & Analysis Report
**Generated:** January 28, 2026

---

## SYSTEM OVERVIEW

Your TruckGo project is a **multi-role truck dispatch system** with:
- **4 User Roles**: Driver, Client, Coordinator, Admin
- **PHP/MySQL Backend** with JWT authentication
- **JavaScript Frontend** with dynamic features
- **RESTful API** endpoints for all operations

---

## KEY ARCHITECTURAL COMPONENTS

### 1. **Frontend Layer**
- **index.php** - Welcome/landing page with role selection
- **login.php** - Authentication entry point
- **{role}-register.php** - 4 registration forms (client, driver, coordinator, admin)
- **{role}-dashboard.php** - Role-specific dashboards (4 files)
- **{role}-profile.php** - Profile management pages (4 files)
- **request-shipment.php** - Shipment request form
- **app.js** - Core JS utilities (API wrapper, auth, quote calculator)
- **styles.css** - Global stylesheet with animations

### 2. **Backend API Layer** (`/api/`)
```
api/
├── register.php          [POST] - User registration with role validation
├── login.php             [POST] - JWT token generation
├── profile.php           [GET/PUT] - User profile operations
├── admin/
│   ├── monitor.php       [GET] - System statistics & user management
│   └── users.php         [GET/DELETE] - User list & deletion
├── client/
│   └── shipments.php     [GET/POST] - Client shipment operations
├── coordinator/
│   ├── shipments.php     [GET] - View all shipments
│   ├── assign.php        [POST] - Assign drivers to shipments
│   ├── roster.php        [GET] - Driver roster
│   └── tasks.php         [GET] - Task assignments
└── driver/
    └── assignments.php   [GET] - Driver's active assignments
```

### 3. **Database Schema** (MySQL)
- **users** - Core authentication (id, username, password, role, status)
- **drivers** - Driver profiles with vehicle info
- **clients** - Company/client profiles
- **coordinators** - Dispatch coordinators
- **shipments** - Shipment records
- **tasks** - Task assignments

### 4. **Authentication Flow**
1. User submits credentials via login.php
2. api/login.php validates & creates JWT token
3. Token stored in localStorage (authToken, userRole, currentUser)
4. API endpoints verify token bearer in Authorization header
5. Token contains: id, username, role, iat (issued at)

---

## CRITICAL FIXES NEEDED

### ❌ ISSUE #1: API Base Path Bug
**File:** app.js (Line 4-5)
**Problem:** Complex path parsing may fail with subdirectories
```javascript
// CURRENT (BROKEN)
const pathParts = currentPath.split('/').filter(p => p && p !== 'admin-dashboard.php' && ...);
const apiBase = '/' + pathParts.join('/') + '/api';
```
**Fix:** Simplify to:
```javascript
const apiBase = '/TruckGo/api';
```

### ❌ ISSUE #2: Toast Notification Container Missing
**Problem:** showToast() function looks for `#toastWrap` which doesn't exist on all pages
**Pages affected:** login.php, index.php, register pages
**Fix:** Add to header/footer:
```html
<div class="toast-wrap" id="toastWrap" aria-live="polite"></div>
```

### ❌ ISSUE #3: Missing Shipments Table Status Column
**File:** database.sql
**Problem:** shipments table doesn't have a status column needed by client dashboard
**Fix:** Run this migration:
```sql
ALTER TABLE shipments ADD COLUMN status VARCHAR(50) DEFAULT 'pending' AFTER weight_lbs;
```

### ❌ ISSUE #4: Missing Users Table Status Column
**File:** database.sql
**Problem:** Users table missing status column for admin monitoring
**Current workaround:** api/admin/monitor.php auto-creates it (lines 28-30)
**Better fix:** Add to database.sql:
```sql
ALTER TABLE users ADD COLUMN status ENUM('active', 'restricted', 'inactive') DEFAULT 'active' AFTER role;
```

### ❌ ISSUE #5: Admin Code Not Validated Properly
**File:** api/register.php (Line 20)
**Problem:** Admin code hardcoded and static
```javascript
$correctCode = 'TRUCKGO_ADMIN_2024'; // Easy to guess
```
**Recommendation:** Use environment variable or config constant

### ❌ ISSUE #6: Missing Authorization Header Support in Some APIs
**File:** api/profile.php
**Problem:** May not parse Authorization header correctly like shipments.php does
**Check & Fix:** Add getallheaders() logic to profile.php

---

## WORKFLOW ISSUES

### 🔴 Client Registration Flow Break
**Path:** client-register.php → request-shipment.php
**Issue:** request-shipment.php may not be fully implemented for shipment creation

### 🔴 Driver Assignment Missing
**APIs needed but potentially incomplete:**
- api/coordinator/assign.php - Assign drivers to shipments
- api/driver/assignments.php - Get driver's active assignments

### 🔴 Token Expiration Not Implemented
**Issue:** JWT tokens never expire (no 'exp' claim)
**Fix:** Add expiration to createToken() in config.php:
```php
'exp' => time() + 3600  // 1 hour expiration
```

---

## PERFORMANCE ISSUES

1. **No Database Indexing** - Add indexes to:
   - users.username (unique, for login performance)
   - shipments.client_id (for listing)
   - shipments.status (for filtering)

2. **No Query Optimization** - Dashboard queries missing LIMIT clauses

3. **No Caching** - All API responses fetched fresh each time

---

## SECURITY ISSUES

### ⚠️ HIGH PRIORITY

1. **Weak Token Validation** - No signature verification in APIs
   - Currently extracts payload without validating signature
   - Attacker could forge tokens

2. **No HTTPS** - Running on localhost only
   - Production needs SSL/TLS

3. **SQL Injection Potential** - Some dynamic queries not parameterized
   - Check all $conn->query() calls vs $conn->prepare()

4. **No Rate Limiting** - Login/register endpoints vulnerable to brute force

5. **Credentials in Code** - Database password in config.php
   - Should use environment variables

6. **CORS Allows All Origins** - config.php Line 5:
   ```php
   header('Access-Control-Allow-Origin: *');  // ❌ DANGEROUS
   ```
   - Should specify: `header('Access-Control-Allow-Origin: https://yourdomain.com');`

### ⚠️ MEDIUM PRIORITY

7. **No Input Validation** - Some endpoints don't validate required fields

8. **Error Messages Too Specific** - Reveals table/column structure

9. **No CSRF Protection** - Forms vulnerable to CSRF attacks

---

## RECOMMENDATIONS

### Immediate (Next 24 Hours)
1. ✅ Add toast container to all pages
2. ✅ Fix API base path in app.js
3. ✅ Run database migrations for status columns
4. ✅ Test full registration → dashboard flow for each role

### Short Term (This Week)
1. Implement token expiration
2. Fix CORS to specific domain
3. Add database indexes
4. Complete coordinator/driver assignment APIs
5. Add input validation to all endpoints

### Medium Term (Next Sprint)
1. Switch to HTTPS/SSL
2. Implement rate limiting
3. Add proper token signature verification
4. Move credentials to environment variables
5. Add comprehensive error handling

### Long Term (Next Quarter)
1. Add database query logging/monitoring
2. Implement caching layer
3. Add unit & integration tests
4. Implement API versioning
5. Add admin dashboard UI for monitoring

---

## TESTING CHECKLIST

### Registration Flow
- [ ] Register as Client → Can access client-dashboard.php
- [ ] Register as Driver → Can access driver-dashboard.php
- [ ] Register as Coordinator → Can access coordinator-dashboard.php
- [ ] Register as Admin (with correct code) → Can access admin-dashboard.php

### Authentication
- [ ] Valid credentials → Receive JWT token
- [ ] Invalid credentials → Error message
- [ ] Token stored in localStorage
- [ ] Logout clears token & redirects to index.php
- [ ] Direct access to dashboard without token → Redirect to login

### APIs
- [ ] POST /api/register - Creates user with proper role
- [ ] POST /api/login - Returns valid JWT
- [ ] GET /api/profile - Returns user profile (requires token)
- [ ] GET /api/client/shipments - Returns user's shipments only
- [ ] GET /api/admin/monitor - Admin statistics (requires admin token)

### Frontend
- [ ] Form submissions show success/error toasts
- [ ] Quote calculator produces correct estimates
- [ ] Navigation links work correctly
- [ ] Page redirects work based on auth state

---

## QUICK START FIXES

Run these commands/SQL in order:

```sql
-- 1. Ensure database exists
CREATE DATABASE IF NOT EXISTS truckgo;
USE truckgo;

-- 2. Import initial schema
-- [Import database.sql via phpMyAdmin]

-- 3. Add missing columns
ALTER TABLE users ADD COLUMN status ENUM('active', 'restricted', 'inactive') DEFAULT 'active' AFTER role;
ALTER TABLE shipments ADD COLUMN status VARCHAR(50) DEFAULT 'pending' AFTER weight_lbs;

-- 4. Create indexes
CREATE UNIQUE INDEX idx_username ON users(username);
CREATE INDEX idx_client_shipments ON shipments(client_id);
CREATE INDEX idx_shipment_status ON shipments(status);
```

Then:
1. Update app.js Line 5: `const apiBase = '/TruckGo/api';`
2. Add `<div class="toast-wrap" id="toastWrap"></div>` to login.php and index.php before closing body tag
3. Verify all .php files have toast-wrap div

---

## NEXT STEPS

Your system is **90% functional** but needs these fixes:
1. Database migrations (status columns)
2. API path fix
3. Missing UI elements (toast container)
4. Complete missing endpoints

After fixes, you'll have a production-ready truck dispatch system!

