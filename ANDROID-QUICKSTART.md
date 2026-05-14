# 🚀 QUICK START: Access CakeERP on Android

## ⚡ Fastest Method (30 seconds)

### 1. **Start the Server**
Double-click: `start-server.bat`
(Or run: `php -S localhost:8000`)

### 2. **Get Your IP Address**
Open Command Prompt, type:
```cmd
ipconfig
```
Copy the **IPv4 Address** (looks like: `192.168.1.xxx`)

### 3. **Open on Android**
1. Connect phone to same WiFi
2. Open Chrome
3. Type: `http://YOUR-IP:8000`
   Example: `http://192.168.1.50:8000`

### 4. **Install as App (Optional)**
- Tap menu (⋮)
- **"Add to Home screen"**
- Open from home screen anytime!

---

## 📱 Mobile URL Helper

Your local IP appears at:
```
http://localhost:8000/mobile-setup.php
```
This page shows your IP automatically.

---

## 🔐 Login
```
Username: admin
Password: admin123
```

---

## 🎯 What Works on Mobile

| Feature | Status |
|---------|--------|
| View Dashboard | ✅ Full |
| Manage Products | ✅ Full |
| Manage Ingredients | ✅ Full |
| Create Sales Orders | ✅ Full |
| View Invoices | ✅ Full |
| Record Payments | ✅ Full |
| Production Logging | ✅ Full |
| Reports | ✅ Full |
| Offline Mode | ✅ Cached |
| PWA Install | ✅ Home screen |

---

## 🆘 Quick Fixes

**"Site can't be reached"**
→ Check WiFi same network + Windows Firewall allows port 8000

**"Page blank"**
→ Make sure `php -S` is running (see console window)

**"Styles not loading"**
→ First load needs internet (Bootstrap CDN). After that caches offline.

---

## 📋 Checklist Before Using

- [ ] PHP server running (`start-server.bat`)
- [ ] Database installed (already done)
- [ ] Phone on same WiFi
- [ ] Windows Firewall allows port 8000
- [ ] Chrome browser on phone
- [ ] IP address correct

---

## 🎮 Test It Now!

1. Start server → `start-server.bat`
2. Open PC browser → `http://localhost:8000` → Login works?
3. Open phone Chrome → `http://192.168.1.xxx:8000` → See login page?
4. Login with admin/admin123
5. Tap menu → Add to Home screen
6. Open from home screen icon

---

**That's it! You're ready to manage your cake business from your phone! 🎂📱**
