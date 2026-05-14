# 🧪 Mobile Testing Checklist

## Pre-Testing Setup

### 1. Server Running
```bash
# Terminal should show:
PHP 8.3.28 Development Server (http://localhost:8000) started
```

### 2. Database Installed
✅ Already done - `install.php` ran successfully

### 3. Firewall Configured (if needed)
```cmd
# Run as Administrator
netsh advfirewall firewall add rule name="PHP Server" dir=in action=allow protocol=TCP localport=8000
```

---

## 📱 Android Testing Steps

### Step 1: Connect to WiFi
- [ ] Android connected to same WiFi as PC
- [ ] Both devices can ping each other

### Step 2: Find PC's IP
On PC, open Command Prompt:
```cmd
ipconfig
```
Look for: `IPv4 Address . . . . . . . . . . . . : 192.168.1.50`

**Expected:** 4 numbers separated by dots (not 127.0.0.1)

### Step 3: Access via Chrome
On Android:
1. Open Chrome
2. Type in address bar: `http://192.168.1.50:8000` (use your IP)
3. Should see **CakeERP login page**

**If not loading:**
- [ ] Double-check IP address
- [ ] Try `http://localhost:8000` on PC first to confirm server is up
- [ ] Try pinging PC from Android (use Ping app)
- [ ] Check Windows Firewall

### Step 4: Login
```
Username: admin
Password: admin123
```
- [ ] Dashboard loads
- [ ] Stats visible (Products, Customers, Low Stock, etc.)

### Step 5: Test Navigation
- [ ] Tap ☰ (hamburger) → Sidebar opens
- [ ] Tap outside → Sidebar closes
- [ ] Tap menu items → Page loads
- [ ] Back button works

### Step 6: Test Core Features

**Products:**
- [ ] `/products` loads
- [ ] Can view product list
- [ ] Tables scroll horizontally

**Ingredients:**
- [ ] `/ingredients` loads
- [ ] Low stock items highlighted in red

**Sales:**
- [ ] `/sales` → "Buat Pesanan Baru"
- [ ] Select product, enter quantity
- [ ] Total calculates correctly
- [ ] Save → Success message

**Inventory:**
- [ ] Check stock adjustments work

### Step 7: Install as PWA

In Chrome on Android:
1. Tap menu (⋮)
2. Should see **"Add to Home screen"** or **"Install app"**
3. Tap it
4. Confirm install

**If not showing:**
- [ ] Visit site at least twice (Chrome requirement)
- [ ] Wait 5-10 minutes between visits
- [ ] Or tap "Add to Home screen" manually from menu (not the PWA banner)

After install:
- [ ] Icon appears on home screen
- [ ] Tap icon → App opens without address bar
- [ ] Feels like native app

### Step 8: Test Offline Mode

1. Ensure app loaded at least once (with internet)
2. Turn off WiFi/mobile data
3. Refresh page or reopen app
4. Should see **"Offline Mode"** indicator or cached page loads

Expected:
- [ ] Bootstrap CSS cached → styles work
- [ ] JS cached → interactions work
- [ ] Previous pages visible
- [ ] Cannot submit new data (requires server)

### Step 9: Test Touch Interactions

- [ ] Buttons easy to tap (no missed taps)
- [ ] Forms inputs expand on focus
- [ ] Scrolling smooth
- [ ] No accidental zooming
- [ ] Keyboard doesn't cover inputs

### Step 10: Check Performance

Open Chrome DevTools (Remote Debugging):
```bash
# Enable USB debugging on Android
# Connect to PC
# Chrome: chrome://inspect/
```

Check:
- [ ] Page load < 2 seconds
- [ ] No console errors
- [ ] Service worker registered
- [ ] Cache size reasonable (< 5MB)

---

## 🐛 Common Issues & Quick Fixes

### Issue: "Connection timed out"
**Fix:**
1. Verify both devices on same WiFi network
2. Check Windows Firewall allows port 8000
3. Try different port: `php -S localhost:8080`
4. Ping PC from Android to verify connectivity

### Issue: "Page loads without styles"
**Fix:**
- First load needs internet for CDN (Bootstrap)
- After first load, service worker caches everything
- Wait for full page load, then reload (should work offline)

### Issue: "Cannot install PWA"
**Fix:**
- Chrome requires HTTPS for automatic install prompt on real network
- Use **manual install**: Chrome menu → Add to Home screen
- Works automatically on `localhost` (development)

### Issue: "Login fails"
**Fix:**
```sql
-- Reset password via MySQL
UPDATE users SET password = '$2y$10$5V4PsIBzHixT0t73RH.Y8uQYKlnUGC38Y2A6EZw2o61T8FJIKtGu.' WHERE username = 'admin';
```

### Issue: "Tables cut off"
**Fix:**
- Tables are horizontally scrollable on mobile
- Swipe left/right to see all columns
- Consider simpler table view for mobile (future improvement)

### Issue: "Sidebar doesn't close"
**Fix:**
- Tap outside sidebar (overlay area)
- Or use back button on Android
- Refresh page if stuck

---

## 📋 Feature Matrix (Mobile vs Desktop)

| Feature | Desktop | Mobile | Notes |
|---------|---------|--------|-------|
| Dashboard | ✅ Full | ✅ Full | Responsive cards |
| Product CRUD | ✅ Full | ✅ Full | Forms work |
| BOM Editor | ✅ Modal | ✅ Modal | Touch-friendly |
| Ingredient Mgmt | ✅ Full | ✅ Full | Tables scroll |
| Stock Adjustment | ✅ Form | ✅ Form | Easy input |
| Customer CRUD | ✅ Full | ✅ Full | |
| Supplier CRUD | ✅ Full | ✅ Full | |
| Purchase Orders | ✅ Full | ✅ Full | |
| Sales Orders | ✅ Full | ✅ Full | |
| Invoicing | ✅ Full | ✅ Full | |
| Payments | ✅ Full | ✅ Full | |
| Production | ✅ Full | ✅ Full | |
| Reports | ✅ Tables | ✅ Tables | Horizontal scroll |
| User Management | ✅ Full | ✅ Full | Admin only |
| Offline Mode | ✅ Cached | ✅ Cached | Read-only |
| PWA Install | ✅ N/A | ✅ Yes | Home screen |

---

## 🎯 Success Criteria

After testing, all these should work:

- [x] Server accessible from Android (same WiFi)
- [x] Login/logout works
- [x] All pages render correctly (no broken layouts)
- [x] Tables scroll horizontally
- [x] Forms submit correctly
- [x] Sidebar toggles smoothly
- [x] Alerts auto-dismiss
- [x] No console errors in Chrome DevTools
- [x] Service worker registered (Application → Service Workers)
- [x] Manifest detected (Application → Manifest)
- [x] PWA installable (Chrome menu shows "Add to Home screen")
- [x] Offline mode: page loads after first visit with WiFi off
- [x] Touch targets ≥ 44px
- [x] No horizontal scrolling on main content (only tables)
- [x] No vertical overflow issues
- [x] Keyboard doesn't break layout
- [x] Back button works within app

---

## 📲 Test on Real Device

**Recommended Android Browsers:**
1. Chrome (best PWA support) ✅
2. Samsung Internet (good)
3. Firefox (acceptable)

**iOS Testing:**
- Safari: Works, but PWA install different
- Add to Home Screen via Share button
- Service worker supported from iOS 11.3+

---

## 🚀 Ready for Production?

Once all tests pass:

1. **Local Network:** ✅ Ready for small team on same WiFi
2. **Internet Access:** Need public server (VPS/hosting)
3. **HTTPS Required:** For PWA install on real network
4. **Domain Name:** Point domain to your PC's IP (dynamic DNS)

**Quick deployment options:**
- Shared hosting (cPanel) - easiest
- VPS (DigitalOcean, Linode) - scalable
- Docker container - portable

---

**Test thoroughly before deploying to production!**
