# 🎂 CakeERP - Quick Setup Guide

## ⚡ Super Quick Start (5 minutes)

### Step 1: Database
```bash
# Login ke MySQL
mysql -u root -p

# Buat database
CREATE DATABASE cake_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Import schema
mysql -u root -p cake_erp < database/schema.sql
```

### Step 2: Configure
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'cake_erp');
define('DB_USER', 'root');
define('DB_PASS', 'password_anda');
```

### Step 3: Start Server
```bash
# PHP built-in server (port 8000)
php -S localhost:8000

# Atau pake XAMPP (htdocs folder)
# place all files ke: C:\xampp\htdocs\kue-erp\
```

### Step 4: Login
Open browser: http://localhost:8000
```
Username: admin
Password: admin123
```

## 📦 What's Inside?

### Database Tables (15 tables)
- `users` - Staff management
- `customers` - Customer data
- `categories` - Product categories
- `products` - Cake catalog
- `suppliers` - Supplier info
- `ingredients` - Raw materials inventory
- `bom` - Bill of Materials (recipes)
- `purchase_orders` - PO to suppliers
- `po_items` - PO details
- `stock_in` - Goods receipt
- `stock_out` - Production consumption
- `sales_orders` - Customer orders
- `so_items` - Order items
- `invoices` - Customer invoices
- `payments` - Payment records
- `productions` - Production batches
- `audit_logs` - Activity tracking

### Controllers (13 controllers)
- Auth (login/logout/profile)
- Dashboard
- Product/Category/Ingredient
- Customer/Supplier
- Purchase (PO & receiving)
- Sale (Sales Orders & completion)
- Invoice (View & payments)
- Production
- Report (Sales, Inventory, Financial, Production)
- User (Admin only)

### Views (30+ views)
- Bootstrap 5 responsive UI
- Bootstrap Icons
- Clean admin panel
- Mobile-friendly

## 🔄 Sample Workflows

### Workflow 1: Buy Ingredients
1. Login → Purchases → Buat PO
2. Pilih supplier, tambah bahan, save
3. Supplier kirim barang
4. Klik "Terima" → Input qty received
5. Stok otomatis bertambah

### Workflow 2: Create Cake & Sell
1. Settings → Bahan → Tambah nama bahan
2. Produk → Tambah produk kue
3. (Optional) Set BOM di database langsung (via SQL)
4. Produksi → Buat produksi
5. Validasi stok → Save → Stok berkurang
6. Penjualan → Buat SO → Pilih produk
7. Complete → Stok final deduction + Invoice created
8. Payments → Input pembayaran

### Workflow 3: View Reports
1. Reports → Laporan Penjualan (pilih tanggal)
2. Reports → Laporan Keuangan (pilih bulan)
3. Reports → Laporan Stok (low stock alerts)

## 🔐 Roles

### Admin
- Everything including user management
- Full CRUD all modules
- View audit logs

### Manager
- Everything except user management
- Approvals & reports

### Staff
- Create sales orders
- View products/customers
- Create production
- No reports or settings

## 🛠️ Customization

### Add New Product Category
1. Navigate to Categories
2. Click "Tambah Kategori"
3. Fill name & description

### Change Min Stock Alert
Edit ingredient → Set `min_stock` value. System auto-highlights when stock ≤ min.

### Add BOM (Recipe)
*(BOM management UI can be added later)*
Currently BOM is entered via database:
```sql
INSERT INTO bom (product_id, ingredient_id, quantity, waste_percent)
VALUES (1, 5, 0.5, 5); -- 0.5kg tepung untuk produk #1
```

## 📊 Sample Data

Database sudah include:
- 5 kategori produk
- 1 admin user
- Stok kosong untuk bahan

Untuk mengetes, buat dulu:
1. 3-5 supplier
2. 10+ ingredients
3. Atur BOM per produk
4. Buat PO, receive → stok naik
5. Buat produksi → stok berkurang
6. Buat penjualan

## 🐛 Troubleshooting

### Error: "Connection failed"
Check `config/database.php` credentials.

### Error 404
- Ensure Apache rewrite module ON OR use PHP built-in server
- Update `BASE_URL` in `index.php`

### Stok tidak sesuai
Check `stock_in` & `stock_out` tables. Audit log for details.

### Cannot delete record
Check for foreign key constraints (e.g., produk sudah dibeli/dijual).

## 🔄 Backup & Restore

### Backup
```bash
mysqldump -u root -p cake_erp > backup_$(date +%Y%m%d).sql
```

### Restore
```bash
mysql -u root -p cake_erp < backup_20260430.sql
```

## 📞 Support

Issues? Check:
1. Database connectivity
2. PHP version ≥ 8.0
3. File permissions on `uploads/`
4. `.htaccess` for Apache

---

**Happy baking & selling! 🎂**
