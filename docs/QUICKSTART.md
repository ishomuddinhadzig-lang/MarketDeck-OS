# 🚀 QUICK START - MarketDeck OS v2.0

## ⚡ 5-Minute Setup

### Step 1: Database (1 min)
```bash
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Click "Import" tab
3. Select: db_marketdeck.sql
4. Click "Import"
✓ Done! Database ready
```

### Step 2: Permissions (1 min)
```bash
# Windows Explorer:
1. Right-click: assets/img/avatars → Properties
2. Security → Edit → Users → Full Control → Apply
3. Repeat for: assets/img/shops

# Linux/Mac terminal:
chmod 777 assets/img/avatars
chmod 777 assets/img/shops
✓ Done! Folders writable
```

### Step 3: Start Services (1 min)
```bash
# XAMPP Control Panel:
1. Click "Start" for MySQL
2. Wait 5 seconds
3. Click "Start" for Apache
✓ Done! Services running
```

### Step 4: Open Application (1 min)
```
Browser: http://localhost/marketdeck/
Login: admin / password
✓ Done! Application loaded
```

### Step 5: Test Features (1 min)
```
1. Click ⚡ Start button (taskbar)
2. Click on "Shopee" shop icon
3. Window opens with marketplace
✓ Done! All working
```

---

## 📋 What's New in v2.0

| Feature | Before | After |
|---------|--------|-------|
| **Layout** | Inline HTML | Reusable components ✨ |
| **Styling** | Basic CSS | Full design system |
| **JavaScript** | Minimal | 20+ utility functions |
| **Marketplace** | Blocked by iframe | Works via proxy! |
| **Forms** | Basic validation | Advanced validation |
| **Errors** | Confusing messages | Clear feedback |
| **Documentation** | Basic README | 5 comprehensive guides |

---

## 🎯 Main Features Working

✅ **Authentication**
- Login with admin/password
- Register new accounts
- Logout & session management

✅ **Desktop System**
- Click shops to open windows
- Drag windows around
- Minimize windows to taskbar
- Real-time clock
- Live search filter

✅ **Marketplace Integration**
- Shopee, Tokopedia, Lazada in windows
- Open in new tab option
- Sandbox security
- Error handling

✅ **My Shops**
- Add new shops
- Edit existing shops
- Delete shops
- View status (pending/approved/rejected)
- Upload shop icons

✅ **Profile**
- View account info
- Update avatar
- Change password
- See statistics

✅ **Admin Features** (if logged as admin)
- View pending shops
- Approve/reject shops
- Dashboard analytics
- User management

---

## 🎨 Color Scheme

```
Primary Cyan:   #00ffff  (highlights, text)
Primary Blue:   #0099ff  (gradients)
Dark BG:        #0a0e27  (background)
Card BG:        #1a1a2e  (cards)
Success:        #00ff00  (approved)
Warning:        #ffaa00  (pending)
Danger:         #ff4444  (error/delete)
```

---

## 📁 File Structure

```
marketdeck/
├── index.php                    ← Login page
├── desktop.php                  ← Main interface
├── profile.php                  ← Profile settings
├── my_shops.php                 ← User shops management
├── logout.php                   ← Logout handler
│
├── process_*.php                ← Form handlers
├── get_shop_data.php           ← AJAX endpoints
├── track_click.php             ← Analytics tracking
├── proxy.php                   ← Marketplace proxy ⭐ NEW
│
├── config/
│   └── database.php            ← DB connection
│
├── layout/                     ← Reusable components ⭐ NEW
│   ├── header.php
│   └── footer.php
│
├── assets/                     ← CSS & JS ⭐ NEW
│   ├── css/
│   │   ├── style.css           ← General styling
│   │   └── dashboard.css       ← Dashboard styling
│   ├── js/
│   │   └── main.js             ← JavaScript utilities
│   └── img/
│       ├── avatars/            ← User avatars
│       └── shops/              ← Shop icons
│
├── admin/                      ← Admin pages
│   ├── dashboard.php
│   ├── view_all_shops.php
│   └── view_users.php
│
└── docs/                       ← Documentation ⭐ NEW
    ├── README.md               ← Main documentation
    ├── SETUP_GUIDE.md          ← Quick setup
    ├── UPDATES.md              ← Changelog
    ├── TESTING_CHECKLIST.md    ← Testing guide
    ├── TROUBLESHOOTING.md      ← Common issues
    └── IMPLEMENTATION_COMPLETE.md
```

---

## 💡 Tips & Tricks

### Keyboard Shortcuts
- `Ctrl+K` - Focus search box
- `Esc` - Close modal or menu
- `Tab` - Navigate form fields
- `Enter` - Submit form

### Browser Console
- `F12` to open Developer Tools
- Check "Console" tab for errors
- Check "Network" tab for API calls
- Check "Elements" to inspect HTML

### Debug Features
```javascript
// In browser console:
showToast('Test message', 'info')    // Show notification
validateImageFile(file)               // Validate file
confirmAction('Delete?', () => {})   // Confirm dialog
```

### Quick Fixes
```bash
# Clear browser cache:
Ctrl+Shift+Delete

# Reload hard (skip cache):
Ctrl+Shift+R

# Restart services:
XAMPP → Stop Apache → Wait 2s → Start Apache
```

---

## 🔍 First Test Checklist

- [ ] Can login with admin/password
- [ ] Desktop page loads
- [ ] Taskbar visible at bottom
- [ ] ⚡ Start button works
- [ ] Search box filters shops
- [ ] Can click shop icon to open window
- [ ] Window has title bar (draggable)
- [ ] Can minimize window (_)
- [ ] Can close window (×)
- [ ] Window appears in taskbar
- [ ] Can restore window from taskbar
- [ ] Multiple windows can be open
- [ ] Profile button shows stats
- [ ] Avatar upload works
- [ ] Logout works

**If all checked**: ✅ **System working perfectly!**

---

## 🆘 Quick Troubleshooting

### "CSS looks wrong / no colors"
```
→ Clear cache: Ctrl+Shift+Delete
→ Reload: Ctrl+R
→ Check file exists: assets/css/style.css
```

### "JavaScript error in console"
```
→ Check: assets/js/main.js exists
→ Reload page
→ Check for syntax errors in console
```

### "Can't login"
```
→ Check: MySQL running (XAMPP)
→ Check: Database exists (phpMyAdmin)
→ Try: admin / password
```

### "Marketplace window blank"
```
→ This is normal for some marketplaces
→ Click: "🔗 Open in New Tab" button
→ Alternative: visit marketplace directly
```

### "Image upload fails"
```
→ File size: must be < 2MB
→ Format: must be JPG/PNG/GIF/WebP
→ Folder: assets/img/avatars/ must exist
→ Permission: folder should be 777
```

---

## 📊 Test Admin Account

| Property | Value |
|----------|-------|
| Username | admin |
| Password | password |
| Role | admin |
| Avatar | default.png |

⚠️ **Change this password before production!**

---

## 📞 Support Documents

| Need Help With | Read This |
|---|---|
| Installation | SETUP_GUIDE.md |
| What changed | UPDATES.md |
| Testing | TESTING_CHECKLIST.md |
| Errors/bugs | TROUBLESHOOTING.md |
| Overview | README.md |

---

## ✅ Deployment Ready?

Before deploying to hosting:

- [ ] Database imported
- [ ] Config updated with real DB credentials
- [ ] Upload folders have write permissions
- [ ] Admin password changed
- [ ] All features tested locally
- [ ] No sensitive data in code
- [ ] SSL certificate ready (recommended)

---

## 🎉 You're Ready!

Everything is set up and ready to use. 

**Happy marketplace aggregating! 🚀**

---

**Version**: 2.0  
**Last Update**: December 4, 2025  
**Status**: Production Ready ✓

