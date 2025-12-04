# MarketDeck OS - Quick Setup Guide

## 🚀 Install & Setup (Updated)

### 1. Database Setup ✓
Sudah dijelaskan di README utama - gunakan `db_marketdeck.sql`

### 2. Folder Structure ✓
Pastikan folder exist:
```
assets/
├── css/          ← Assets CSS files
├── js/           ← Assets JS files
└── img/
    ├── avatars/  ← User avatar images
    └── shops/    ← Shop icon images

layout/
├── header.php    ← Reusable header component
└── footer.php    ← Reusable footer component
```

### 3. Assets Included in Update
**CSS Files**:
- `assets/css/style.css` - General styling (buttons, forms, cards, utilities)
- `assets/css/dashboard.css` - Dashboard & user pages styling

**JS Files**:
- `assets/js/main.js` - Utility functions & helpers

**Layout Files**:
- `layout/header.php` - HTML head & body opening tag
- `layout/footer.php` - Script closing tags & body closing tag

### 4. New Proxy System ✓
**File**: `proxy.php` (untuk handle X-Frame-Options error dari marketplace)

**Cara kerja**:
- Marketplace seperti Shopee, Tokopedia blocking iframe dengan `X-Frame-Options: DENY`
- Proxy.php memfetch marketplace dari backend
- Return content tanpa restriction header
- User bisa lihat marketplace dalam iframe window

**Usage di JavaScript**:
```javascript
// Instead of: src="${url}"
// Use: src="proxy.php?url=" + encodeURIComponent(url)
```

### 5. File Updates Summary

| File | Changes | Status |
|------|---------|--------|
| `layout/header.php` | Created - Reusable header | ✓ NEW |
| `layout/footer.php` | Created - Reusable footer | ✓ NEW |
| `assets/css/style.css` | Created - Main stylesheet | ✓ NEW |
| `assets/css/dashboard.css` | Created - Dashboard styles | ✓ NEW |
| `assets/js/main.js` | Created - JS utilities | ✓ NEW |
| `proxy.php` | Created - Iframe proxy | ✓ NEW |
| `desktop.php` | Updated - Use proxy + error handling | ✓ MODIFIED |
| `my_shops.php` | Updated - Use layout + new design | ✓ MODIFIED |
| `profile.php` | Updated - Use layout + statistics | ✓ MODIFIED |
| `get_shop_data.php` | Updated - JSON format fix | ✓ MODIFIED |
| `UPDATES.md` | Created - Detailed changelog | ✓ NEW |

---

## 🎯 Testing the Updates

### Test 1: Layout System
1. Login to account
2. Go to `profile.php`
3. Check: Header, Footer, CSS loaded correctly
4. Check: Responsive design di mobile

### Test 2: Marketplace Iframe (Proxy)
1. Go to Desktop
2. Click "Shopee" atau marketplace lain
3. Window should open dengan marketplace di dalam iframe
4. If success: ✓ Proxy working
5. If error: Show "Open in New Tab" button (fallback)

### Test 3: My Shops Page
1. Click "⚡ Start" → "🏪 My Shops"
2. Check: Layout bagus
3. Test: Edit shop (modal muncul, fetch data)
4. Test: Delete shop (confirm dialog)
5. Test: Upload icon (validation check)

### Test 4: Profile Page
1. Click "⚡ Start" → "👤 Profile Settings"
2. Check: Avatar, stats, account info ditampilkan
3. Test: Update avatar (validation)
4. Test: Change password
5. Check: All alerts/success message muncul

### Test 5: Form Validation
1. Try upload image > 2MB
2. Should show error: "File size exceeds 2MB"
3. Try upload non-image file
4. Should show error: "Only JPG, PNG, GIF..."

---

## 🔧 Configuration Tips

### Change Color Scheme
Edit `assets/css/style.css` atau `assets/css/dashboard.css`:
```css
:root {
    --primary-cyan: #00ffff;    /* Warna utama */
    --primary-blue: #0099ff;    /* Warna sekunder */
    --dark-bg: #0a0e27;         /* Background gelap */
    --card-bg: #1a1a2e;         /* Card background */
}
```

### Add Custom Stylesheet to Page
```php
<?php
$page_title = 'My Page';
$custom_css = 'assets/css/custom.css';  // Custom CSS
?>
<?php include 'layout/header.php'; ?>
```

### Add Custom JavaScript to Page
```php
<?php
$page_title = 'My Page';
$custom_js = 'assets/js/custom.js';  // Custom JS
?>
<?php include 'layout/footer.php'; ?>
```

---

## 📱 Responsive Breakpoints

```css
/* Desktop (Default) */
/* Grid 3-4 columns */

/* Tablet (768px) */
@media (max-width: 768px) {
    /* Grid 2 columns */
}

/* Mobile (576px) */
@media (max-width: 576px) {
    /* Grid 1 column */
}
```

---

## 🔒 Security Notes

### Image Upload Validation
- Max size: 2MB
- Allowed types: JPG, PNG, GIF, WebP
- Validation di client & server side

### Proxy Whitelist
```php
// proxy.php - Domains yang diizinkan:
$whitelist = [
    'shopee.co.id',
    'tokopedia.com',
    'lazada.co.id',
    'bukalapak.com',
    'blibli.com'
];
```

### CORS & Iframe
- Proxy menggunakan sandbox attributes untuk security
- Allow: scripts, forms, popups, top-navigation
- Block: dangerous operations

---

## 🐛 Troubleshooting

### CSS Tidak Muncul
- Check: File exists di `assets/css/`
- Check: Path di header.php correct
- Check: Browser cache (clear)

### JavaScript Error di Console
- Check: File `assets/js/main.js` exist
- Check: No syntax error di main.js
- Check: Function dipanggil dari HTML

### Marketplace Tidak Muncul di Iframe
- Expected: Error message "⚠️ Unable to Load"
- Reason: Marketplace block iframe (security)
- Solution: Click "🔗 Open in New Tab" button
- This is normal behavior for some marketplace

### Form Upload Error
- Check: `assets/img/shops/` folder exist
- Check: Folder permission 777 (Linux/Mac)
- Check: File size < 2MB
- Check: Image format correct (JPG/PNG/GIF/WebP)

---

## 📞 Need Help?

1. Check `UPDATES.md` untuk detailed changelog
2. Check browser console (F12) untuk error messages
3. Check PHP error log di server
4. Check database connection di `config/database.php`

---

**Version**: 2.0 Updated  
**Last Update**: December 4, 2025

