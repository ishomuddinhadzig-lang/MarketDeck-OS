# 🛠️ MarketDeck OS - Troubleshooting & FAQ

## 🔴 Common Issues & Solutions

### Issue 1: CSS Not Loading
**Error**: Page looks plain white/gray, no cyan colors
**Cause**: CSS file path incorrect or not found

**Solution**:
```php
// Check header.php has correct path:
<link href="assets/css/style.css" rel="stylesheet">

// Make sure file exists at:
c:\xampp\htdocs\marketdeck\assets\css\style.css

// Clear browser cache:
Ctrl+Shift+Delete (Chrome) or Ctrl+F5 (FF)
```

---

### Issue 2: JavaScript Errors in Console
**Error**: "showToast is not defined" or similar
**Cause**: main.js not loaded or syntax error

**Solution**:
```php
// Check footer.php loads JS:
<script src="assets/js/main.js"></script>

// Check console (F12) for syntax errors
// If error, check main.js line by line

// Test in browser console:
showToast('test', 'info'); // Should work
```

---

### Issue 3: Marketplace Not Loading in Iframe
**Error**: Window opens but iframe shows nothing/error
**Cause**: X-Frame-Options blocking or proxy issue

**Solution**:

a) **Check proxy.php exists**:
```bash
# File should be at:
c:\xampp\htdocs\marketdeck\proxy.php
```

b) **Check proxy.php has correct headers**:
```php
// Should remove X-Frame-Options:
header_remove('X-Frame-Options');
header('X-Frame-Options: ALLOWALL');
```

c) **Marketplace completely blocks all iframes**:
- This is expected behavior (security)
- User should click "🔗 Open in New Tab"
- This is normal - not an error

d) **Test proxy directly**:
```
http://localhost/marketdeck/proxy.php?url=https://www.google.com
```
- Should show Google homepage in browser
- If not, proxy.php has error

---

### Issue 4: Image Upload Fails
**Error**: "Failed to upload" or file not saved
**Cause**: Permission or path issue

**Solution**:

a) **Check folder permissions**:
```bash
# Folder should have 777 permission:
assets/img/avatars/  - 777
assets/img/shops/    - 777

# Windows: Right-click → Properties → Security → Edit → Full Control
# Linux/Mac: chmod 777 assets/img/avatars/
```

b) **Check PHP upload limit**:
```bash
# php.ini should have:
upload_max_filesize = 2M
post_max_size = 2M

# If changed, restart Apache
```

c) **Check file validation**:
```javascript
// File must be:
// - Max 2MB
// - Format: JPG, PNG, GIF, WebP
// - Not corrupted

// Test with small image file first
```

d) **Check process_update_avatar.php exists**:
- Should be in root marketdeck folder
- Should handle upload & move to assets/img/avatars/

---

### Issue 5: Database Connection Failed
**Error**: "Connection failed" or database error
**Cause**: Wrong credentials or MySQL not running

**Solution**:

a) **Check MySQL running**:
```bash
# Windows: Start XAMPP Control Panel, click "Start" for MySQL

# Linux: sudo service mysql start

# Mac: Check XAMPP or Laragon start button
```

b) **Check credentials in config/database.php**:
```php
define('DB_HOST', 'localhost');    // Should be localhost
define('DB_USER', 'root');         // Change if different
define('DB_PASS', '');             // Password (usually empty on localhost)
define('DB_NAME', 'db_marketdeck'); // Database name
```

c) **Verify database exists**:
```bash
# Open phpMyAdmin: http://localhost/phpmyadmin

# Check:
# - Database "db_marketdeck" exists
# - Tables: users, shops, activity_logs exist
```

d) **Test connection**:
```php
// Create test.php in marketdeck root:
<?php
require_once 'config/database.php';
if ($conn) {
    echo "✓ Database connected!";
} else {
    echo "✗ Connection failed: " . mysqli_connect_error();
}
?>

// Open: http://localhost/marketdeck/test.php
```

---

### Issue 6: Login Fails
**Error**: "Invalid credentials" even with correct password
**Cause**: Hashing issue or wrong admin password

**Solution**:

a) **Check admin account exists**:
```sql
-- In phpMyAdmin SQL tab:
SELECT * FROM users WHERE username='admin';

-- Should show admin user with hashed password
```

b) **Reset admin password**:
```php
<?php
require_once 'config/database.php';

// Generate new password hash:
$hashed = password_hash('password', PASSWORD_BCRYPT);

// Update database:
$sql = "UPDATE users SET password='$hashed' WHERE username='admin'";
mysqli_query($conn, $sql);

echo "Password reset to: password";
?>

// Run this file, then login with password: password
```

c) **Check password_hash() function**:
- Requires PHP 5.5+
- Check: `php -v` in terminal
- Should show PHP 7.4+ or higher

---

### Issue 7: Modal Form Not Opening
**Error**: Click "✏️ Edit" button but modal doesn't show
**Cause**: JavaScript error or Bootstrap not loaded

**Solution**:

a) **Check Bootstrap JS loaded**:
```html
<!-- footer.php should have: -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

b) **Check modal HTML exists**:
```html
<!-- Should be in page: -->
<div class="modal fade" id="editShopModal">
    <!-- Modal content -->
</div>
```

c) **Check JavaScript function**:
```javascript
// Should exist in main.js or page script:
function editShop(shopId) {
    // Show modal code
}
```

d) **Test in console**:
```javascript
// In browser console (F12):
new bootstrap.Modal(document.getElementById('editShopModal')).show();
// Should show modal
```

---

### Issue 8: Search Not Filtering
**Error**: Search box doesn't filter shops
**Cause**: JavaScript function not working

**Solution**:

a) **Check search function exists**:
```javascript
// Should be in desktop.php script:
function searchShops() {
    const query = document.getElementById('search-input').value;
    // Filter logic
}
```

b) **Check input onkeyup event**:
```html
<input id="search-input" onkeyup="searchShops()">
```

c) **Test in console**:
```javascript
// Type in search and check:
document.getElementById('search-input').value // Should show typed text
searchShops(); // Should filter shops
```

---

### Issue 9: Window Drag Not Working
**Error**: Can't drag marketplace windows
**Cause**: JavaScript drag function error

**Solution**:

a) **Check drag functions exist**:
```javascript
// Should be in desktop.php:
function dragStart(e, winId) { ... }
function dragMove(e) { ... }
function dragEnd() { ... }
```

b) **Check title bar has onmousedown**:
```html
<div class="title-bar" onmousedown="dragStart(event, 'winId')">
```

c) **Test drag functionality**:
- Open window
- Click on title bar (blue area)
- Should be able to drag window around

---

### Issue 10: Timestamp Showing Wrong Time
**Error**: Clock shows wrong time
**Cause**: Server timezone setting

**Solution**:

a) **Check PHP timezone**:
```php
// In config/database.php add:
date_default_timezone_set('Asia/Jakarta');
```

b) **Or in php.ini**:
```
date.timezone = Asia/Jakarta
```

c) **Restart Apache**:
```bash
# Windows XAMPP: Stop then Start Apache
```

---

## ⚡ Quick Fixes

### Fix 1: Clear Cache
```bash
# Browser cache:
Ctrl+Shift+Delete (open Clear browsing data)
# Select: Cached images & files
# Click: Clear data

# Then reload: Ctrl+R or F5
```

### Fix 2: Restart Services
```bash
# Windows XAMPP:
1. Click "Stop" for Apache & MySQL
2. Wait 3 seconds
3. Click "Start" for MySQL
4. Wait 3 seconds
5. Click "Start" for Apache
6. Reload browser
```

### Fix 3: Check Error Logs
```bash
# Apache error log:
C:\xampp\apache\logs\error.log

# PHP error log (if enabled):
C:\xampp\php\logs\php_error.log

# MySQL error log:
C:\xampp\mysql\data\mysql_error.log
```

### Fix 4: Enable Debug Mode
```php
// In config/database.php add:
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Now all errors will show on screen
```

### Fix 5: Test AJAX
```javascript
// In browser console:
fetch('/marketdeck/get_shop_data.php?id=1')
    .then(r => r.json())
    .then(d => console.log(d));

// Should log response
```

---

## 📊 Performance Tips

### Speed Up Page Load
1. **Compress images**:
   - Use TinyPNG or similar
   - Max 50KB per image ideal

2. **Minify CSS/JS**:
   - Remove comments & spaces
   - Use online minifier

3. **Enable browser caching**:
   ```php
   // Add to .htaccess:
   <FilesMatch "\\.(jpg|jpeg|png|gif|ico|css|js)$">
       Header set Cache-Control "max-age=2592000, public"
   </FilesMatch>
   ```

4. **Lazy load images**:
   ```html
   <img loading="lazy" src="...">
   ```

5. **CDN for Bootstrap/jQuery**:
   - Already using CDN (good!)
   - Check if ISP allows (usually yes)

---

## 🔒 Security Hardening

### Before Production

1. **Change default passwords**:
   - Admin default is "password"
   - Change to strong password ASAP

2. **Update database credentials**:
   - Use strong password instead of blank
   - ```php
     define('DB_PASS', 'StrongPassword123!');
     ```

3. **Set file permissions**:
   ```bash
   # config folder (restrict access):
   chmod 700 config/
   
   # upload folders:
   chmod 755 assets/img/
   ```

4. **Add .htaccess protection**:
   ```apache
   # Prevent direct access to config:
   <FilesMatch "\.php$">
       Deny from all
   </FilesMatch>
   
   <Files "config/database.php">
       Deny from all
   </Files>
   ```

5. **Add CSRF token** (recommended):
   - Implement session tokens on forms
   - Validate on post requests

6. **Rate limit login attempts**:
   - Prevent brute force
   - Lock after 5 failed attempts

---

## 📱 Mobile Optimization

### Already Optimized
- ✓ Responsive grid system
- ✓ Touch-friendly buttons
- ✓ Mobile viewport meta tag
- ✓ Proper font sizes

### Additional Tips
1. **Test on real device**:
   - Use Chrome DevTools mobile emulation
   - Test on actual phone if possible

2. **Touch-friendly form inputs**:
   - Min 44px height
   - Min 44px spacing between

3. **Mobile navigation**:
   - Avoid hover-only interfaces
   - Use tap events

---

## 🤔 FAQ

**Q: Can I add more marketplaces?**
A: Yes! Add URL to shops table and add domain to proxy.php whitelist.

**Q: How do I backup database?**
A: phpMyAdmin → db_marketdeck → Export → Download SQL file.

**Q: Can I change colors?**
A: Yes! Edit `:root` variables in `assets/css/style.css`.

**Q: How do I deploy to production?**
A: Upload all files to hosting, import database, update database credentials.

**Q: Is it mobile responsive?**
A: Yes! Tested responsive down to 375px width.

**Q: Can I add user roles?**
A: Yes! Database has "role" field. Extend in PHP with role checks.

**Q: How do I track analytics?**
A: activity_logs table records clicks. Build dashboard to query this.

**Q: Can I customize the marketplace iframe?**
A: Limited by X-Frame-Options. Best option: direct link in new tab.

---

## 📞 Getting Help

1. **Check logs first**:
   - Browser console (F12)
   - Server error logs
   - PHP error logs

2. **Google the error message**:
   - Usually StackOverflow has answer
   - PHP/MySQL docs are great

3. **Check documentation**:
   - README.md - Overview
   - SETUP_GUIDE.md - Installation
   - UPDATES.md - What changed
   - TESTING_CHECKLIST.md - How to test

4. **Isolate the problem**:
   - Is it front-end or back-end?
   - Is it JavaScript or PHP?
   - Is it database issue?

---

**Last Updated**: December 4, 2025  
**Version**: 2.0

