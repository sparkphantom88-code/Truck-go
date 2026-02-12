# Registration Network Error - Troubleshooting Guide

## Quick Fix Steps:

### Step 1: Verify XAMPP is Running
1. Open XAMPP Control Panel
2. Check that **Apache** is running (green status)
3. Check that **MySQL** is running (green status)
4. If not running, click **Start** for both services

### Step 2: Test Database Connection
1. Go to: http://localhost/phpmyadmin
2. You should see the phpMyAdmin interface
3. Left sidebar: Look for **truckgo** database
4. If you DON'T see it:
   - Click "New" to create a new database
   - Name: `truckgo` (lowercase)
   - Click Create
   - Then click on truckgo database
   - Go to SQL tab
   - Paste contents of `database.sql`
   - Click Execute

### Step 3: Clear Browser Cache
1. Press **F12** to open Developer Tools
2. Press **Ctrl+Shift+Delete** to clear cache
3. Or go to: Settings → Privacy → Clear browsing data
4. Reload the page

### Step 4: Check API Path
1. Open **F12** (Developer Tools)
2. Go to **Console** tab
3. Paste this and press Enter:
```javascript
console.log('API Base:', apiBase);
```
4. You should see: `API Base: /TruckGo/api`
5. If you see something different, that's the problem!

### Step 5: Test the Registration API Directly
1. Go to: http://localhost/TruckGo/test-api.php
2. Click "Test Registration API" button
3. Check the response
4. If it shows an error, note it and proceed to Step 6

### Step 6: Check Console for Errors
1. Open **F12** (Developer Tools)
2. Go to **Console** tab
3. Try to register again
4. Look for red error messages
5. Common errors:
   - `Network error` → API not responding
   - `Failed to fetch` → Server connection issue
   - `CORS error` → Server headers issue

### Step 7: Check Network Tab
1. Open **F12** (Developer Tools)
2. Go to **Network** tab
3. Try to register again
4. Look for the `/api/register.php` request
5. Click on it and check:
   - **Status**: Should be 200 (green)
   - **Response**: Should show JSON with success/error
   - If **Status**: 404 → File not found
   - If **Status**: 500 → Server error

---

## Common Issues & Solutions:

### ❌ Network Error / Failed to Fetch
**Cause**: Server not responding

**Solutions**:
- [ ] Verify Apache is running (XAMPP Control Panel)
- [ ] Verify MySQL is running
- [ ] Check URL is correct: http://localhost/TruckGo/
- [ ] Try: Ctrl+Shift+R (hard refresh)
- [ ] Try: Different browser (Chrome, Firefox, Safari)

### ❌ API Returns 404 Not Found
**Cause**: API file not in correct location

**Solutions**:
- [ ] Verify files are in: `C:\xampp\htdocs\TruckGo\`
- [ ] Verify `api` folder exists
- [ ] Verify `api/register.php` exists
- [ ] Check file permissions (should be readable)

### ❌ API Returns 500 Internal Server Error
**Cause**: Database connection or PHP error

**Solutions**:
- [ ] Verify database `truckgo` exists
- [ ] Verify tables are created (run database.sql)
- [ ] Check config.php database credentials
- [ ] Check XAMPP MySQL is running

### ❌ "Username already exists" 
**Cause**: User already registered with that username

**Solutions**:
- [ ] Use a different username
- [ ] Delete the user in phpMyAdmin if needed

### ❌ CORS Error in Console
**Cause**: Browser blocking cross-origin requests

**Solutions**:
- [ ] Try a different browser
- [ ] Disable browser extensions
- [ ] Make sure server is on localhost (not different port)

---

## Detailed API Test:

If test-api.php shows connection problems:

1. Check database exists:
```sql
SHOW DATABASES;
```

2. Check tables exist:
```sql
USE truckgo;
SHOW TABLES;
```

3. Check users table structure:
```sql
DESCRIBE users;
```

Expected columns: `id`, `username`, `password`, `email`, `role`, `created_at`, `updated_at`, `status`

---

## Manual Test via Command Line:

If browser testing fails, test via PowerShell:

```powershell
# Test if TruckGo is accessible
Invoke-WebRequest http://localhost/TruckGo/index.php

# Test if API endpoint exists
Invoke-WebRequest http://localhost/TruckGo/api/register.php

# Test registration with curl (if installed)
curl -X POST http://localhost/TruckGo/api/register.php `
  -H "Content-Type: application/json" `
  -d '{"username":"test","password":"test1234","role":"client"}'
```

---

## Full Debug Checklist:

- [ ] XAMPP Apache running
- [ ] XAMPP MySQL running  
- [ ] Database `truckgo` exists
- [ ] Tables created from database.sql
- [ ] Files in `C:\xampp\htdocs\TruckGo\`
- [ ] `config.php` exists
- [ ] `api/register.php` exists
- [ ] `app.js` exists
- [ ] Browser cache cleared
- [ ] Hard refresh (Ctrl+Shift+R) done
- [ ] Console shows correct apiBase path
- [ ] Network tab shows 200 response
- [ ] Different username used (not "testuser")

---

## Get More Info:

**To help debug this faster:**
1. Go to http://localhost/TruckGo/test-api.php
2. Note the status of each check (✅ or ❌)
3. Tell me which ones are failing

**Or enable error logging:**
1. Edit `config.php`
2. Add after line 20:
```php
error_reporting(E_ALL);
ini_set('display_errors', '1');
```
3. Then try to register and check browser console for PHP errors

---

**Last Updated**: January 24, 2026
