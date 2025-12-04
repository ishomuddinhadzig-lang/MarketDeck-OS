# 🚀 MarketDeck OS v2.1+ - Complete Solution

**Status:** ✅ **PRODUCTION READY** | **Date:** 2025-12-04 | **Version:** v2.1+

> **⚡ Quick Start:** See [QUICK_ACTION_CARD.txt](QUICK_ACTION_CARD.txt) for 10-minute setup

## 📋 What's New in v2.1+

### ✅ All 3 Issues FIXED

| Issue | Status | Solution |
|-------|--------|----------|
| **Binary Content Display** | ✅ FIXED | Popup window approach (no iframe) |
| **Color Consistency** | ✅ FIXED | Unified dark theme throughout |
| **Email Authentication** | ✅ FIXED | Email-based login (professional) |

### 🔄 Implementation Approach Changed

**Before (v2.0):** Iframe + proxy.php + URL rewriting
- ❌ Blocked by X-Frame-Options header
- ❌ Binary text displayed
- ❌ Navigation failed

**After (v2.1+):** Popup window + direct navigation
- ✅ Works for all marketplaces
- ✅ Full functionality
- ✅ Professional experience

---

## 🚀 Project Overview

**MarketDeck OS** adalah website marketplace aggregator dengan tampilan desktop OS yang gelap dan antimainstream. User dapat membuka multiple marketplace dalam bentuk popup windows, membandingkan harga dengan mudah, dan menambahkan toko custom mereka sendiri.

---

## ✨ Fitur Utama

### Fitur Wajib (12 Fitur)
1. ✅ **HTML & PHP Native** - Struktur clean tanpa framework
2. ✅ **CSS Custom** - Dark theme cyberpunk style
3. ✅ **Bootstrap Framework** - Grid system & components
4. ✅ **Database Relasi** - 3 tabel dengan foreign keys
5. ✅ **View Database** - Tampilan data shops & users
6. ✅ **Insert Database** - Tambah shop & register user
7. ✅ **Update Database** - Edit shop & approval system
8. ✅ **Delete Database** - Hapus shop & reject approval
9. ✅ **Hosting Ready** - Siap di-deploy ke hosting
10. ✅ **Upload Foto** - Avatar user & icon shop (validasi 2MB)
11. ✅ **Session Login** - Multi-role (admin & user)
12. ✅ **Session Logout** - Destroy session dengan aman

### Fitur Tambahan (5+ Fitur Extra)
13. ✅ **Draggable Windows** - Iframe shop bisa di-drag & minimize
14. ✅ **Shop Approval System** - Admin approve/reject toko user
15. ✅ **Real-time Clock Widget** - Jam digital di taskbar
16. ✅ **Analytics Dashboard** - Highcharts untuk shop clicks
17. ✅ **Password Hashing** - Security dengan bcrypt
18. ✅ **Live Search Filter** - Filter shop tanpa reload
19. ✅ **Profile Management** - Update avatar & change password
20. ✅ **Multi-Window System** - Buka banyak toko sekaligus

---

## 🛠️ Tech Stack

- **Backend**: PHP Native 7.4+
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Framework CSS**: Bootstrap 5.3
- **Charts**: Highcharts
- **Server**: Apache (XAMPP/Laragon)

---

## 📁 Struktur Folder

```
marketdeck/
├── admin/
│   ├── dashboard.php          # Admin dashboard dengan analytics
│   ├── process_approval.php   # Approve/reject shops
│   ├── view_all_shops.php     # Management semua shops
│   └── view_users.php         # View semua users
├── assets/
│   └── img/
│       ├── avatars/           # Folder upload avatar users
│       └── shops/             # Folder upload icon shops
├── config/
│   └── database.php           # Koneksi database & helper functions
├── desktop.php                # Main user interface (Desktop OS)
├── index.php                  # Login & Register page
├── logout.php                 # Logout handler
├── my_shops.php               # User's personal shops
├── profile.php                # User profile settings
├── process_login.php          # Login handler
├── process_register.php       # Register handler
├── process_add_shop.php       # Add new shop handler
├── process_edit_shop.php      # Edit shop handler
├── process_delete_shop.php    # Delete shop handler
├── process_update_avatar.php  # Update avatar handler
├── process_change_password.php # Change password handler
├── get_shop_data.php          # AJAX get shop data
├── track_click.php            # Analytics tracking
└── README.md                  # Documentation
```

---

## 🚀 Cara Install

### 1. Setup Database

**a) Buat Database**
```sql
CREATE DATABASE db_marketdeck;
```

**b) Import SQL Schema**
- Buka **phpMyAdmin**
- Pilih database `db_marketdeck`
- Import file SQL yang sudah dibuat (lihat artifact `Database Schema`)
- Atau jalankan query SQL secara manual

**c) Konfigurasi Database**
- Edit file `config/database.php`
- Sesuaikan kredensial database:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');         // Sesuaikan username
define('DB_PASS', '');             // Sesuaikan password
define('DB_NAME', 'db_marketdeck');
```

### 2. Setup Folder Uploads

**Buat folder untuk upload file:**

```bash
mkdir -p assets/img/avatars
mkdir -p assets/img/shops
```

**Set permission (Linux/Mac):**

```bash
chmod 777 assets/img/avatars
chmod 777 assets/img/shops
```

**Tambahkan file default:**
- `assets/img/avatars/default.png` - Default avatar
- `assets/img/shops/default-shop.png` - Default shop icon
- Icon marketplace: `shopee.png`, `tokopedia.png`, `lazada.png`, dll

### 3. Jalankan Aplikasi

**Via XAMPP:**
1. Copy folder `marketdeck` ke `C:\xampp\htdocs\`
2. Start Apache & MySQL di XAMPP Control Panel
3. Buka browser: `http://localhost/marketdeck/`

**Via Laragon:**
1. Copy folder ke `C:\laragon\www\`
2. Buka browser: `http://marketdeck.test/`

---

## 🔐 Default Login

### Admin Account
- **Username**: `admin`
- **Password**: `password`

### Create User Account
- Register via halaman login
- Upload avatar (optional)
- Login sebagai user biasa

---

## 📊 Fitur Admin

Admin memiliki akses ke:

1. **Dashboard Analytics**
   - Total users, shops, clicks
   - Highcharts shop statistics
   - Pending approval list

2. **Shop Approval**
   - Approve toko yang di-submit user
   - Reject & delete toko spam

3. **Shop Management**
   - View semua shops
   - Delete shop yang tidak sesuai

4. **User Management**
   - View semua registered users
   - Statistik per user (total shops & clicks)

---

## 👤 Fitur User

User biasa dapat:

1. **Desktop Interface**
   - Buka multiple shops dalam windows
   - Drag & drop windows
   - Minimize ke taskbar

2. **Shop Management**
   - Add custom shop (butuh approval)
   - Edit shop yang sudah ada
   - Delete shop sendiri

3. **Profile Settings**
   - Update avatar
   - Change password
   - View account info

4. **Search & Filter**
   - Live search shops
   - Real-time filtering

---

## 🎨 Customization

### Ganti Warna Tema

Edit di file `desktop.php` atau `index.php`:

```css
/* Primary color (cyan) */
color: #00ffff;
background: linear-gradient(135deg, #00ffff 0%, #0099ff 100%);

/* Background */
background: linear-gradient(135deg, #0a0e27 0%, #1a1a2e 100%);
```

### Tambah Marketplace Default

Edit di SQL insert:

```sql
INSERT INTO shops (user_id, name, url_link, icon_image, status) VALUES
(NULL, 'TikTok Shop', 'https://shop.tiktok.com', 'tiktok.png', 'approved');
```

---

## 🐛 Troubleshooting

### Upload File Error
**Problem**: "Failed to upload"
**Solution**: 
- Pastikan folder `assets/img/` memiliki permission 777
- Cek `php.ini`: `upload_max_filesize = 2M`

### Iframe Tidak Muncul
**Problem**: Marketplace tidak load di iframe
**Solution**: 
- Beberapa website (Shopee, Tokopedia) memblock iframe
- Gunakan browser extension: "Ignore X-Frame-Options Header"
- Atau gunakan website lain untuk demo

### Database Connection Error
**Problem**: "Connection failed"
**Solution**:
- Cek MySQL service sudah running
- Pastikan kredensial di `config/database.php` benar
- Cek nama database sudah dibuat

### Session Error
**Problem**: "Session not working"
**Solution**:
- Pastikan `session_start()` ada di setiap file
- Cek permission folder session di server

---

## 🌐 Deploy ke Hosting

### Via 000webhost / InfinityFree

1. **Upload Files**
   - Zip seluruh folder `marketdeck`
   - Upload via File Manager atau FTP

2. **Import Database**
   - Export database dari phpMyAdmin lokal
   - Import ke phpMyAdmin hosting

3. **Update Config**
   ```php
   define('DB_HOST', 'sql123.000webhost.com'); // Dari hosting
   define('DB_USER', 'id12345_marketdeck');    // Dari hosting
   define('DB_PASS', 'your_password');         // Dari hosting
   define('DB_NAME', 'id12345_marketdeck');    // Dari hosting
   ```

4. **Set Permissions**
   - Folder `assets/img/avatars` → 755
   - Folder `assets/img/shops` → 755

---

## 📝 Checklist Demo Dosen

Sebelum demo, pastikan:

- ✅ Login & Register berfungsi
- ✅ Upload foto tervalidasi (max 2MB, format JPG/PNG)
- ✅ Window bisa di-drag & minimize
- ✅ Analytics chart muncul di admin dashboard
- ✅ Approval system berfungsi (pending → approved)
- ✅ CRUD complete (Create, Read, Update, Delete)
- ✅ Session login & logout works
- ✅ Responsive di berbagai ukuran layar
- ✅ Tidak ada error di console browser

---

## 🎓 Notes untuk Tugas Kuliah

**Poin Penting:**

1. **Validasi Input**
   - Semua form memiliki validasi client-side & server-side
   - Upload file divalidasi tipe & ukuran

2. **Security**
   - Password di-hash dengan `password_hash()`
   - SQL injection prevention dengan `mysqli_real_escape_string()`
   - Session management yang proper

3. **Database Design**
   - Relasi foreign key yang benar
   - Cascade delete untuk data integrity
   - Index pada kolom yang sering di-query

4. **User Experience**
   - Loading states
   - Error messages yang informatif
   - Success feedback yang jelas

---

## 📞 Support

Jika ada pertanyaan atau bug:
1. Cek error log di browser console (F12)
2. Cek error log PHP di `error_log` server
3. Review dokumentasi di README ini

---

## 📖 Documentation Guide

### 🔴 **START HERE** (Choose your path)

**Fast Track (10 minutes):**
- [QUICK_ACTION_CARD.txt](QUICK_ACTION_CARD.txt) - 3-step setup & test

**Quick Understanding (15 minutes):**
- [QUICK_REFERENCE.txt](QUICK_REFERENCE.txt) - Problem & solution overview
- [SOLUTION_SUMMARY.txt](SOLUTION_SUMMARY.txt) - Detailed explanation

**Technical Deep Dive (45 minutes):**
- [TECHNICAL_ANALYSIS.md](TECHNICAL_ANALYSIS.md) - Why iframe doesn't work
- [POPUP_SOLUTION.md](POPUP_SOLUTION.md) - How solution works
- [PENJELASAN_MASALAH_INDONESIA.txt](PENJELASAN_MASALAH_INDONESIA.txt) - Indonesian explanation

**Implementation & Testing (60 minutes):**
- [IMPLEMENTATION_GUIDE.md](IMPLEMENTATION_GUIDE.md) - Setup & deployment
- [VERIFICATION_CHECKLIST.txt](VERIFICATION_CHECKLIST.txt) - 50+ test cases
- [COMPLETE_SOLUTION_PACKAGE.txt](COMPLETE_SOLUTION_PACKAGE.txt) - Admin guide

**Database Setup:**
- [SIMPLE_MIGRATION.sql](SIMPLE_MIGRATION.sql) - Quick SQL migration
- [CARA_UPDATE_EMAIL_COLUMN.txt](CARA_UPDATE_EMAIL_COLUMN.txt) - Step-by-step guide

**Navigation Help:**
- [DOCUMENTATION_INDEX.txt](DOCUMENTATION_INDEX.txt) - Complete file guide

---

## ⚡ Quick 10-Minute Start

### Step 1: Database (2 min)
Open phpMyAdmin → SQL tab → Run:
```sql
USE db_marketdeck;
ALTER TABLE users ADD COLUMN email VARCHAR(100) UNIQUE NOT NULL AFTER id;
UPDATE users SET email = CONCAT('user', id, '@marketdeck.local') WHERE email IS NULL;
UPDATE users SET email = 'admin@marketdeck.com' WHERE username = 'admin';
ALTER TABLE users MODIFY email VARCHAR(100) NOT NULL UNIQUE;
SELECT id, email, username, role FROM users;
```

### Step 2: Login (3 min)
1. Clear cache: Ctrl+Shift+Delete
2. Go to: localhost/marketdeck
3. Email: `admin@marketdeck.com`
4. Password: `password`

### Step 3: Test (5 min)
1. Desktop loads → ✓
2. Click Shopee → Popup opens → ✓
3. Click Tokopedia → Popup opens → ✓
4. All working? → ✅ SUCCESS!

---

## 🔧 What Changed (v2.1+)

### desktop.php
```javascript
// OLD: Iframe with proxy (BROKEN)
const proxyUrl = 'proxy.php?url=' + url;
const iframe = document.createElement('iframe');
iframe.src = proxyUrl;

// NEW: Popup window (WORKS)
window.open(url, shopName, 'width=1200,height=700,...');
```

### process_login.php & process_register.php
- Changed from username → email authentication
- Removed avatar file upload from registration
- Email now required and unique

### Database Schema
- Added email column to users table
- Email is UNIQUE and NOT NULL

---

## ✅ Features

### Core Features (12 Wajib)
- ✅ HTML & PHP Native
- ✅ CSS Custom Dark Theme
- ✅ Bootstrap Framework
- ✅ Database with Relations
- ✅ View Database
- ✅ Insert Database
- ✅ Update Database
- ✅ Delete Database
- ✅ Hosting Ready
- ✅ Upload Foto
- ✅ Session Login
- ✅ Session Logout

### Extra Features (5+ Bonus)
- ✅ Popup Marketplace Windows
- ✅ Shop Approval System
- ✅ Real-time Clock
- ✅ Analytics Dashboard
- ✅ Password Hashing (bcrypt)
- ✅ Live Search Filter
- ✅ Profile Management
- ✅ Email-based Authentication

---

## 🔐 Security

✅ Email + password authentication
✅ BCrypt password hashing
✅ SQL injection prevention
✅ Session management
✅ File upload validation
✅ Respects website security policies

---

## 📊 Testing

**Quick Test (5 min):**
- See: QUICK_ACTION_CARD.txt

**Comprehensive Testing (30 min):**
- See: VERIFICATION_CHECKLIST.txt (50+ test cases)

---

## 📜 License

Project ini dibuat untuk keperluan tugas kuliah.
Free to use and modify.

---

**⭐ Ready to deploy! Choose your documentation path above.** 🚀