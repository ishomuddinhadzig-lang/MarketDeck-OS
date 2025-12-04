# 🧪 MarketDeck OS - Testing Checklist

## Pre-Testing Setup ✓
- [ ] Database imported dari `db_marketdeck.sql`
- [ ] All asset files created:
  - [ ] `assets/css/style.css`
  - [ ] `assets/css/dashboard.css`
  - [ ] `assets/js/main.js`
- [ ] Layout files created:
  - [ ] `layout/header.php`
  - [ ] `layout/footer.php`
- [ ] `proxy.php` created
- [ ] Database connection working (`config/database.php`)
- [ ] Folders exist with permission:
  - [ ] `assets/img/avatars/` (777)
  - [ ] `assets/img/shops/` (777)

---

## 1. Authentication Tests

### Login System
- [ ] Can login with admin/password
- [ ] Can register new user account
- [ ] Session maintained after login
- [ ] Logout works and destroys session
- [ ] Redirects to login if not authenticated

### User Roles
- [ ] Admin redirects to `/admin/dashboard.php`
- [ ] Regular user goes to `/desktop.php`
- [ ] Cannot access admin page as regular user

---

## 2. Layout & Styling Tests

### Header (layout/header.php)
- [ ] Muncul di semua halaman
- [ ] Bootstrap CSS loaded
- [ ] Font Awesome icons loaded
- [ ] Custom CSS linked
- [ ] No console errors
- [ ] Meta tags correct

### Footer (layout/footer.php)
- [ ] Scripts loaded properly
- [ ] No JavaScript errors
- [ ] Page responsive

### Color & Design
- [ ] Dark background gradient visible
- [ ] Cyan accent colors (#00ffff)
- [ ] Hover effects working
- [ ] Animations smooth (0.3s transitions)
- [ ] Scrollbars custom styled (cyan)

### Responsive Design
- [ ] Desktop (1920px): All components visible
- [ ] Tablet (768px): Grid 2 columns
- [ ] Mobile (375px): Grid 1 column, touch-friendly

---

## 3. Desktop Page Tests

### Window System
- [ ] Can click shop icon to open window
- [ ] Window title shows shop name
- [ ] Window can be dragged (title bar)
- [ ] Minimize button works (_)
- [ ] Close button works (×)
- [ ] Multiple windows can be open
- [ ] Windows stack correctly (z-index)

### Taskbar
- [ ] Show ⚡ Start button
- [ ] Show clock with real-time update (HH:MM:SS)
- [ ] Show search box for filtering
- [ ] Show taskbar items for open windows
- [ ] Taskbar windows clickable for restore

### Start Menu
- [ ] Click "⚡ Start" opens menu
- [ ] Menu shows user avatar
- [ ] Menu shows username
- [ ] Menu items: Add Shop, My Shops, Profile, Logout
- [ ] Click outside closes menu
- [ ] Menu items functional

### Shop Grid
- [ ] All approved shops displayed
- [ ] Shop icons visible with fallback
- [ ] Shop names displayed below icons
- [ ] Pending shops show "⏳ Pending" badge
- [ ] Search box filters shops by name (case-insensitive)
- [ ] Shop grid responsive

---

## 4. Marketplace Iframe Tests

### Proxy System (proxy.php)
- [ ] Click Shopee opens window with iframe
- [ ] URL encoded correctly: `proxy.php?url=...`
- [ ] Marketplace content loads (or shows error fallback)
- [ ] Can interact with marketplace (scroll, click)
- [ ] "X-Frame-Options" blocking handled

### Error Handling
- [ ] If marketplace doesn't load: show error message
- [ ] Error message shows: "⚠️ Unable to Load"
- [ ] Show "🔗 Open in New Tab" button
- [ ] Button opens marketplace in new tab

### Sandbox Security
- [ ] Scripts allowed (can load JS)
- [ ] Forms allowed (can submit)
- [ ] Popups allowed (can open new windows)
- [ ] But limited to prevent malicious access

---

## 5. My Shops Page Tests

### Layout
- [ ] Page uses layout/header.php & footer.php
- [ ] Breadcrumb or back button visible
- [ ] Responsive grid layout

### Display Shops
- [ ] User's shops listed in grid
- [ ] Shop icons displayed (100x100px)
- [ ] Shop name, URL, status shown
- [ ] Status badges: "Pending", "Approved", "Rejected"
- [ ] Empty state if no shops

### Shop Actions
- [ ] ✏️ Edit button opens modal
- [ ] Modal prefilled with shop data
- [ ] Can update shop name & URL
- [ ] Can upload new icon
- [ ] 🗑️ Delete button shows confirm dialog
- [ ] Confirm dialog prevents accidental delete
- [ ] 🔗 Visit opens shop URL in new tab

### Modal Form
- [ ] Form has: Name, URL, Icon upload
- [ ] Form validation: URL format check
- [ ] File validation: image, max 2MB
- [ ] Submit button shows loading state
- [ ] Success/error message appears

---

## 6. Profile Page Tests

### Profile Header
- [ ] Avatar image displayed (150x150px)
- [ ] Username shown
- [ ] Member since date shown
- [ ] Back to Desktop button visible

### Statistics
- [ ] Total Shops count displayed
- [ ] Total Clicks count displayed
- [ ] Stats cards styled properly

### Update Avatar
- [ ] File input accepts images
- [ ] File validation: max 2MB, format check
- [ ] Toast notification on validation error
- [ ] Submit uploads avatar
- [ ] Success message appears
- [ ] Page refreshes with new avatar

### Change Password
- [ ] Form has: Current, New, Confirm password
- [ ] Password field masked (type="password")
- [ ] Min length validation (6 chars)
- [ ] Confirm password must match
- [ ] Submit changes password
- [ ] Success message on change

### Account Info
- [ ] Username displayed
- [ ] Role badge displayed
- [ ] Registration date shown
- [ ] Account status "Active" shown

---

## 7. Form Validation Tests

### Image Upload
- [ ] Reject file > 2MB
  - Error: "File size exceeds 2MB limit"
- [ ] Reject non-image file
  - Error: "Only JPG, PNG, GIF, WebP..."
- [ ] Accept JPG, PNG, GIF, WebP
  - Success: Show file info or proceed
- [ ] Validation happens on client (toast) and server

### URL Validation
- [ ] Must be valid URL format (http/https)
- [ ] Empty URL rejected
- [ ] Spaces/invalid chars rejected

### Text Input
- [ ] Required fields cannot be empty
- [ ] XSS attempt sanitized (htmlspecialchars)
- [ ] Max length enforced if set

---

## 8. Notifications & User Feedback

### Toast Messages
- [ ] Success toast: Green background
  - Example: After update avatar
- [ ] Error toast: Red background
  - Example: File upload failed
- [ ] Info toast: Cyan background
  - Example: File validation passed
- [ ] Auto-dismiss after 5 seconds
- [ ] Manual close button works

### Alerts
- [ ] Success alert at top of page
- [ ] Error alert at top of page
- [ ] Alert dismissible with X button
- [ ] Alert content readable
- [ ] Alert color matches type

### Loading States
- [ ] Submit button shows spinner
- [ ] Submit button disabled while processing
- [ ] Spinner only shows on submit
- [ ] Button text change to "Loading..."

---

## 9. AJAX & API Tests

### Get Shop Data (get_shop_data.php)
- [ ] Return JSON: `{ success: true, data: {...} }`
- [ ] Fetch succeeds with 200 status
- [ ] Proper error response on fail
- [ ] Only return user's own shops

### Track Click (track_click.php)
- [ ] POST request on window open
- [ ] Record shop_id & user_id
- [ ] Database insert successful

### Dynamic Filtering
- [ ] Search shops by name in real-time
- [ ] No page refresh needed
- [ ] Case-insensitive search
- [ ] Instant filter (debounced)

---

## 10. Database Tests

### Users Table
- [ ] Login credentials stored hashed
- [ ] Avatar path stored correctly
- [ ] Role assigned (admin/user)
- [ ] Created_at timestamp

### Shops Table
- [ ] Shop name stored
- [ ] URL link stored
- [ ] Icon image path stored
- [ ] Status: pending/approved/rejected
- [ ] user_id foreign key correct
- [ ] created_at timestamp

### Activity Logs Table
- [ ] Click logged on window open
- [ ] user_id & shop_id recorded
- [ ] clicked_at timestamp correct
- [ ] Used for statistics

### Data Integrity
- [ ] Approve/reject shop updates status
- [ ] Delete shop cascades (removes logs)
- [ ] Cannot view other user's shops

---

## 11. Browser Compatibility Tests

### Desktop Browsers
- [ ] Chrome 90+ ✓
- [ ] Firefox 88+ ✓
- [ ] Safari 14+ ✓
- [ ] Edge 90+ ✓

### Mobile Browsers
- [ ] iOS Safari ✓
- [ ] Chrome Mobile ✓
- [ ] Firefox Mobile ✓

### Issues to Check
- [ ] No console errors
- [ ] No CSS layout break
- [ ] Touch events work
- [ ] Form inputs accessible

---

## 12. Security Tests

### XSS Prevention
- [ ] User input escaped with htmlspecialchars()
- [ ] No unescaped output to HTML
- [ ] Shop names/URLs safe from injection

### CSRF Prevention
- [ ] POST requests validated
- [ ] Session check on all pages
- [ ] Redirect if not authenticated

### File Upload Security
- [ ] File type validation (whitelist images)
- [ ] File size limit (2MB max)
- [ ] Filename sanitized
- [ ] Upload folder not executable

### Iframe Sandbox
- [ ] Marketplace iframe sandboxed
- [ ] Limited permissions set
- [ ] No access to page content
- [ ] Safe from malicious marketplace content

### SQL Injection
- [ ] mysqli_real_escape_string() used
- [ ] Prepared statements recommended
- [ ] User input sanitized
- [ ] No raw SQL injection risk

---

## 13. Performance Tests

### Load Time
- [ ] Homepage loads < 3 seconds
- [ ] Desktop page < 2 seconds
- [ ] No major lag/hang

### CSS Performance
- [ ] CSS files minified (optional)
- [ ] No unused CSS
- [ ] Smooth animations
- [ ] Scrolling smooth (60 FPS)

### JavaScript Performance
- [ ] No memory leaks
- [ ] Event listeners cleaned up
- [ ] No infinite loops
- [ ] Debounce on search (no lag)

---

## 14. Accessibility Tests

### Keyboard Navigation
- [ ] Tab through all elements
- [ ] Enter activates buttons
- [ ] Esc closes modals
- [ ] Shift+Tab reverse navigation

### Screen Reader
- [ ] Alt text on images
- [ ] Labels on form fields
- [ ] Semantic HTML used
- [ ] ARIA attributes where needed

### Color Contrast
- [ ] Text readable on dark background
- [ ] Cyan (#00ffff) sufficient contrast
- [ ] Error colors visible for colorblind

---

## 15. Integration Tests

### Full User Flow
- [ ] Register new account
- [ ] Login with new account
- [ ] Go to desktop
- [ ] Add new shop (with icon upload)
- [ ] Admin approves shop
- [ ] User sees approved shop on desktop
- [ ] Click shop opens window with marketplace
- [ ] Window drag & minimize works
- [ ] View shop stats on profile
- [ ] Update avatar
- [ ] Change password
- [ ] Logout

### Admin Flow (if applicable)
- [ ] Login as admin
- [ ] View pending shops
- [ ] Approve/reject shop
- [ ] View dashboard analytics
- [ ] See user statistics

---

## 🎯 Final Checklist

### All Tests Passed
- [ ] No JavaScript errors in console
- [ ] No PHP errors in server log
- [ ] All features working as expected
- [ ] Responsive on all screen sizes
- [ ] Performance acceptable
- [ ] Security measures in place
- [ ] Database integrity maintained
- [ ] User experience smooth

### Ready for Production
- [ ] All update documentation reviewed
- [ ] SETUP_GUIDE.md followed
- [ ] Default images in place
- [ ] Database backed up
- [ ] Deployment tested locally
- [ ] Error messages user-friendly
- [ ] No debug code left
- [ ] Ready to deploy

---

**Test Date**: _______________  
**Tested By**: _______________  
**Result**: PASS / FAIL / PARTIAL  

**Notes**:
```
_________________________________________
_________________________________________
_________________________________________
```

