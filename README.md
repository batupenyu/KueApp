# 🎂 CakeERP - Sistem ERP untuk Usaha Kue

Sistem manajemen lengkap untuk usaha kue, kafe, dan bakery dengan fitur:

## ✨ Fitur Utama

### 1. Dashboard
- Ringkasan REAL-TIME: Total produk, pelanggan, stok rendah, penjualan hari ini
- Peringatan stok rendah
- 5 pesanan terbaru

### 2. Manajemen Produk
- Katalog produk kue (tart, basah, kering, cupcake, ultah)
- Kategori produk
- Harga jual & biaya produksi
- Status aktif/nonaktif

### 3. Manajemen Bahan Baku (Inventory)
- Stok bahan (tepung, gula, telur, butter, dll)
- Unit pengukuran (kg, gram, liter, pcs, box)
- Kontrol stok minimal dengan alert
- Harga per unit supplier

### 4. Bill of Materials (BOM / Resep)
- Resep produk: Kombinasi bahan & kuantitas
- Otomatis hitung kebutuhan produksi
- Validasi stok sebelum produksi

### 5. Purchase Orders (PO)
- Buat PO ke supplier
- Tracking status (pending → ordered → received)
- Goods Receipt & otomatis update stok
- Riwayat pembelian

### 6. Penjualan (Sales Orders)
- Input pesanan pelanggan
- Validasi ketersediaan stok
- Otomatis kurangi stok saat finalized
- Generate faktur otomatis

### 7. Invoicing & Payments
- Faktur otomatis dari sales order
- Multiple payment methods (cash, transfer, card)
- Tracking sisi pembayaran (unpaid/partial/paid)
- Riwayat pembayaran

### 8. Produksi
- Catat batch produksi
- Otomatis deduct stok bahan baku
- Track expiry date (jika ada)
- Production cost calculation

### 9. Laporan
- **Penjualan Harian/Bulanan** - Revenue, quantity, items
- **Keuangan** - Revenue, COGS, Profit margin, top products
- **Inventory** - Stok semua bahan, low stock alerts
- **Produksi** - Volume produksi per produk

### 10. Pengguna & Hak Akses
- Multi-user dengan 3 role:
  - **Admin**: Full access + user management
  - **Manager**: Partial + reports
  - **Staff**: Transaction only
- Session management
- Audit log semua aktivitas

## 🚀 Quick Start

### 1. Prerequisites
- PHP 8.0 atau lebih tinggi
- MySQL 8.0+
- Web server (Apache/Nginx)

### 2. Installation

```bash
# 1. Clone/download project
cd kue-app/

# 2. Import database
mysql -u root -p < database/schema.sql

# 3. Konfigurasi database
Edit: config/database.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cake_erp');
define('DB_USER', 'root');
define('DB_PASS', '');

# 4. Set BASE_URL
Edit: index.php
define('BASE_URL', 'http://localhost/');

# 5. Set permissions
chmod -R 755 uploads/
```

### 3. Jalankan Aplikasi

```bash
php -S localhost:8000
```

Buka browser: http://localhost:8000

### 4. Login Default
```
Username: admin
Password: admin123
```

## 📁 Struktur Project

```
kue-app/
├── app/
│   ├── Model.php              # Base model for DB operations
│   ├── Models.php             # All entity models
│   ├── Controller.php         # Base controller
│   └── controllers/           # Route controllers
│       ├── Auth.php           # Login/logout
│       ├── Dashboard.php      # Home dashboard
│       ├── Product.php        # CRUD produk
│       ├── Ingredient.php     # CRUD bahan + stock adjustment
│       ├── Customer.php       # CRUD pelanggan
│       ├── Supplier.php       # CRUD supplier
│       ├── Purchase.php       # Purchase Orders & receiving
│       ├── Sale.php           # Sales Orders & production
│       ├── Invoice.php        # Invoicing & payments
│       ├── Production.php     # Production recording
│       ├── Report.php         # Laporan
│       ├── Category.php       # Kategori
│       └── User.php           # User management
├── config/
│   ├── database.php           # DB config
│   └── routes.php             # URL routing
├── views/
│   ├── layout.php             # Master layout (Bootstrap)
│   ├── auth/
│   │   ├── login.php
│   │   └── profile.php
│   ├── dashboard/
│   │   └── index.php
│   ├── products/
│   │   ├── index.php
│   │   └── form.php
│   ├── ingredients/
│   │   ├── index.php
│   │   ├── form.php
│   │   └── adjustment.php
│   ├── customers/
│   │   ├── index.php
│   │   └── form.php
│   ├── suppliers/
│   │   ├── index.php
│   │   └── form.php
│   ├── categories/
│   │   ├── index.php
│   │   └── form.php
│   ├── purchases/
│   │   ├── index.php
│   │   ├── form.php
│   │   ├── view.php
│   │   └── receive.php
│   ├── sales/
│   │   ├── index.php
│   │   ├── form.php
│   │   └── view.php
│   ├── invoices/
│   │   ├── index.php
│   │   ├── view.php
│   │   └── pay.php
│   ├── productions/
│   │   ├── index.php
│   │   └── form.php
│   ├── reports/
│   │   ├── sales.php
│   │   ├── inventory.php
│   │   ├── financial.php
│   │   └── production.php
│   └── users/
│       ├── index.php
│       └── form.php
├── database/
│   └── schema.sql             # Full DB schema with sample data
├── index.php                  # Entry point & router
├── .kilo/
│   └── kilo.json              # Kilo configuration (optional)
└── README.md                  # This file

```

## 🚀 Deploy ke InfinityFree

### 1. Daftar & Buat Hosting
- Daftar di [infinityfree.com](https://infinityfree.com)
- Buat akun hosting baru, catat **FTP host, username, password**
- Catat juga **MySQL host, database name, username, password** dari panel

### 2. Upload File via FTP
- Download [FileZilla](https://filezilla-project.org/) (gratis)
- Koneksi FTP:
  ```
  Host:     ftpupload.net (atau sesuai panel)
  Username: (dari panel InfinityFree)
  Password: (dari panel InfinityFree)
  Port:     21
  ```
- Upload semua file project ke folder `htdocs/`

### 3. Import Database
- Buka **phpMyAdmin** dari panel InfinityFree
- Buat database baru (atau gunakan yang sudah ada)
- Klik tab **Import** → pilih file `database/schema.sql` → klik **Go**

### 4. Konfigurasi Database
Edit `config/database.php` sesuai kredensial dari panel InfinityFree:
```php
define('DB_HOST', 'sqlXXX.epizy.com');   // MySQL host dari panel
define('DB_NAME', 'epiz_XXXXX_cake_erp'); // nama database
define('DB_USER', 'epiz_XXXXX');          // username MySQL
define('DB_PASS', 'your_password');
```

### 5. Set BASE_URL
Edit `index.php`:
```php
define('BASE_URL', 'http://yourdomain.epizy.com/');
```

### 6. Akses Aplikasi
Buka browser: `http://yourdomain.epizy.com`
Login dengan `admin` / `admin123`

> ⚠️ **Catatan**: InfinityFree menonaktifkan `$_SERVER['REQUEST_URI']` pada beberapa kasus. Jika muncul error routing, pastikan file `.htaccess` sudah terupload dan mod_rewrite aktif.

---

## 🔄 Workflow

### Alur Penjualan
```
1. Input Pelanggan (Customer)
   ↓
2. Buat Sales Order (SO) + Item
   ↓ [Validasi stok bahan via BOM]
   ↓
3. Completed → Stok otomatis terpotong
   ↓
4. Invoice otomatis dibuat
   ↓
5. Input Payment → Update status pembayaran
```

### Alur Purchase Order
```
1. Buat PO dari Supplier
   ↓
2. Supplier kirim barang
   ↓
3. Receive PO → Input qty diterima
   ↓
4. Stok bahan otomatis bertambah (Stock In)
```

### Alur Produksi
```
1. Buat Production Order
   ↓
2. Pilih produk & quantity
   ↓ [Validasi stok bahan via BOM]
   ↓
3. Save → Stok bahan otomatis terpotong
   ↓
4. Ready to sell!
```

## 🔐 Role-Based Access

| Role | Dashboard | Products | Ingredients | Sales | Purchases | Reports | Users |
|------|-----------|----------|-------------|-------|-----------|---------|-------|
| Staff | ✅ | ✅ | ❌ | ✅ | ❌ | ❌ | ❌ |
| Manager | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ❌ |
| Admin | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ |

## 📊 Sample Data

Database sudah include:
- 5 kategori produk default
- 1 user admin (username: admin, password: admin123)
- Kode generator otomatis:
  - PRD001, PRD002... (Produk)
  - ING001, ING002... (Bahan)
  - CUS001, CUS002... (Pelanggan)
  - SUP001, SUP002... (Supplier)
  - SO001, SO002... (Sales Order)
  - PO001, PO002... (Purchase Order)
  - INV001... (Invoice)
  - etc.

## 🛠️ Development Notes

### Security
- Password hashing dengan `password_hash()`
- SQL Injection protection via PDO prepared statements
- XSS protection via `htmlspecialchars()` & sanitize()
- CSRF protection (basic - can be enhanced)

### Database
- Normalized schema
- Foreign key constraints
- Audit logs semua transaksi
- Soft-delete consideration (implemented deletes with checks)

### Code Style
- PHP 8.x standard
- PSR-12 inspired (though simplified)
- Clear separation: Model-Controller-View
- Transaction support untuk atomic operations

## 🔧 Customization

### Ubah BASE_URL
Edit di `index.php`:
```php
define('BASE_URL', 'http://localhost/kue-app/');  // Jika dalam subfolder
```

### Upload Gambar (Future)
Folder `uploads/` sudah dibuat. Untuk upload gambai produk, tambahkan:
```php
// Di Product controller
$imageName = uploadFile($_FILES['image'], 'products');
$data['image'] = $imageName;
```

### Tambah Tax & Discount
Sudah included di SO & Invoice calculation.

### Receipt Printing
Route `invoice/print/{id}` siap implementasi dengan template PDF.

## 🐛 Troubleshooting

### Error 404
- Pastikan Apache rewrite/nginx config sudah benar
- Pastikan BASE_URL sesuai
- Cek file `.htaccess` untuk Apache (optional)

### Stok tidak sesuai
- Cek audit logs di tabel `audit_logs`
- Cek `stock_in` dan `stock_out` tables

### Jumlah tidak cocok
Database transaction sudah digunakan, jadi data konsisten.

## 📈 Next Features (Optional)

- [ ] E-commerce integration
- [ ] Mobile responsive (sudah Bootstrap, perlu testing)
- [ ] Barcode scanning
- [ ] Kitchen display system
- [ ] Delivery tracking
- [ ] API endpoints (REST)
- [ ] Multi-branch support
- [ ] Import/Export CSV
- [ ] Advanced reporting with charts
- [ ] Email notifications
- [ ] SMS integration

## 📝 License

Open source - free to use for commercial purposes.

## 🆘 Support

Untuk bug report atau enhancement:
- Buat issue di repository
- Check audit_log untuk debugging transaksi

---

**Versi**: 1.0.0 | **Build**: 2026-04-30
**Built with PHP 8.x & Bootstrap 5**
