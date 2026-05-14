# 📱 Android Mobile Access Guide

## Quick Start (3 Steps)

### Step 1: Start the Server
Double-click `start-server.bat` or run:
```bash
php -S localhost:8000
```

### Step 2: Find Your Computer's IP
Open Command Prompt and type:
```cmd
ipconfig
```
Look for **IPv4 Address** (usually `192.168.1.xxx` or `10.0.0.xxx`)

### Step 3: Access from Android Phone

1. Connect your Android to the **same WiFi network** as your computer
2. Open **Chrome** browser on your Android
3. Type in address bar: `http://YOUR-IP:8000`
   Example: `http://192.168.1.50:8000`

4. For best experience, **Add to Home Screen**:
   - Tap menu (⋮) → **"Add to Home screen"**
   - The app will appear on your home screen like a native app!

## 🎯 Visual Setup

### Desktop View
```
┌─────────────────────────────────────┐
│  🎂 CakeERP                         │
│  ┌─────────────────────────────────┐ │
│  │  Login Page                     │ │
│  │  Username: admin                │ │
│  │  Password: admin123             │ │
│  └─────────────────────────────────┘ │
└─────────────────────────────────────┘
   Access at: http://localhost:8000
```

### Mobile View (after adding to home screen)
```
┌───────────────┐
│  🎂 CakeERP   │ ← Status bar
├───────────────┤
│ ☰ Dashboard   │
│   Produk      │ ← Navigation
│   Bahan       │   drawer
│   Penjualan   │
│               │
│   ...          │
└───────────────┘
   Content area
```

## 🔧 Troubleshooting

### "Site can't be reached"
**Cause**: Phone not on same network or firewall blocking

**Fix**:
1. Check both devices on same WiFi
2. Allow port 8000 through Windows Firewall:
   ```cmd
   netsh advfirewall firewall add rule name="PHP Server" dir=in action=allow protocol=TCP localport=8000
   ```
3. Verify IP address is correct

### "Connection timed out"
**Cause**: Router isolation or different network

**Fix**:
- Ensure both devices on same subnet (192.168.1.x)
- Disable "AP Isolation" on router if enabled
- Try ping from phone: `ping YOUR-IP`

### "Page loads but no styles"
**Cause**: No internet connection (Bootstrap CDN needs internet first time)

**Fix**:
- First load requires internet
- After first load, service worker caches everything
- Or download Bootstrap locally (see production deployment)

### "Cannot install PWA"
**Cause**: Chrome requires HTTPS for install prompt (except localhost)

**Fix**:
- Use `localhost` on PC works fine
- For mobile local network, install banner may not show automatically
- **Workaround**: Open Chrome menu → **"Add to Home screen"** manually

## 🎨 Mobile UI Features

### 1. Collapsible Sidebar
- Tap ☰ (hamburger) to open menu
- Tap outside or back button to close
- Swipe left/right (future)

### 2. Touch-Friendly Elements
- Buttons: Minimum 44px × 44px
- Form inputs: Large tap areas
- Table rows: Easy to tap

### 3. Responsive Tables
- Horizontal scroll on small screens
- Swipe left/right to see all columns
- Sticky header when scrolling

### 4. Offline Mode
- App caches all files automatically
- Works without internet after first load
- Shows "Offline Mode" indicator when disconnected

### 5. Quick Actions
- Add to home screen → Launch like native app
- Full screen mode (hides browser UI)
- Fast loading from cache

## 📊 What You Can Do on Mobile

✅ **View Dashboard** - Stats, alerts, recent sales
✅ **Manage Products** - Add/edit/view products
✅ **Manage Ingredients** - Stock tracking
✅ **Create Sales Orders** - Input customer orders
✅ **View Invoices** - Check payment status
✅ **Process Payments** - Record customer payments
✅ **Create Production** - Log baking batches
✅ **View Reports** - Sales, inventory, financial
✅ **User Management** - Admin features

⚠️ **Limitations on Mobile**:
- File uploads (camera upload future)
- Complex data entry (best on tablet)
- Printing (use desktop)
- Bulk operations

## 🔄 Syncing Across Devices

The app uses a **central database**, so:
- All changes sync immediately
- Multiple devices can access simultaneously
- Real-time updates across all connected users

Example:
```
PC (Admin) creates product → Android (Staff) sees it instantly
```

## 🌐 Network Diagram

```
┌─────────────┐      WiFi Router      ┌──────────────┐
│    PC       │───────────────────────│   Android    │
│  (Server)   │  192.168.1.50:8000    │   (Client)   │
│             │◄──────────────────────►│              │
│  - PHP      │   HTTP Requests       │  - Chrome    │
│  - MySQL    │   JSON/HTML           │  - PWA       │
│  - Apache   │                       │              │
└─────────────┘                       └──────────────┘

All devices → Same database → Real-time sync
```

## 📈 Performance Tips

### For Better Mobile Experience:

1. **Use Chrome browser** (best PWA support)
2. **Add to home screen** (faster, no address bar)
3. **Enable WiFi** (faster loading)
4. **Clear cache** if issues: Chrome → Settings → Privacy → Clear browsing data

### For Server Performance:

1. **Use local network** (not internet) for speed
2. **Close other apps** on PC to free resources
3. **Adjust PHP memory** if needed in `php.ini`:
   ```
   memory_limit = 256M
   ```

## 🚀 Production Deployment (Optional)

For actual business use, deploy to real hosting:

### Option A: Shared Hosting (cPanel)
1. Upload files via FTP to `public_html/`
2. Create MySQL database in cPanel
3. Visit `https://yourdomain.com/install.php`
4. Done!

### Option B: VPS (Ubuntu + Nginx)
```bash
# Install stack
sudo apt update
sudo apt install nginx php8.1-fpm php8.1-mysql mysql-server

# Configure Nginx
# Point root to /var/www/cakeerp
# Enable HTTPS with Let's Encrypt
```

### Option C: Docker (Easiest)
```dockerfile
# Dockerfile
FROM php:8.1-apache
RUN docker-php-ext-install pdo pdo_mysql
COPY . /var/www/html/
EXPOSE 80
```
```bash
docker build -t cakeerp .
docker run -p 8000:80 cakeerp
```

## 🆘 Common Issues & Solutions

| Issue | Cause | Solution |
|-------|-------|----------|
| White screen | PHP error | Check `error_log`, enable display_errors |
| Can't connect | Wrong IP | Verify `ipconfig` output |
| Slow loading | Weak WiFi | Move closer to router |
| Images not show | No uploads folder | Create `uploads/` with write permissions |
| Login fails | Wrong password | Reset via MySQL: `UPDATE users SET password = '$2y$10$5V4...' WHERE username='admin';` |

## 🎥 Video Tutorial (Conceptual)

1. **Start server** → Double-click `start-server.bat`
2. **Find IP** → `ipconfig` → copy IPv4
3. **Open phone** → Chrome → type URL
4. **Add to home** → Menu → Add to Home screen
5. **Login** → admin / admin123
6. **Start using** → All features available!

## 📞 Support

- **Check logs**: View `php -S` output for errors
- **Validate DB**: Run `install.php` to verify database
- **Reset password**: Use SQL in README
- **Report bugs**: Check `audit_logs` table

---

**You're ready to manage your cake business from anywhere! 🎂📱**
