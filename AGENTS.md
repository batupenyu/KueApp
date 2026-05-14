# Kilo Agents for ERP

## Quick Commands

### Start Development Server
```bash
php -S localhost:8000
```

### Database Operations
```bash
# Import schema
mysql -u root -p < database/schema.sql

# Dump database
mysqldump -u root -p cake_erp > backup.sql

# Fix permissions
chmod 755 uploads/
mkdir -p uploads/products
```

## File Structure Overview

```
/app/              - Controllers & Models
/config/           - Configuration files
/views/            - PHP view templates
/database/         - SQL schemas
/uploads/          - File storage (create manually)
```

## Default Credentials
- Username: `admin`
- Password: `admin123`
- Role: `admin`

## Common Tasks

### Reset Admin Password
```sql
UPDATE users SET password = '$2y$10$5V4PsIBzHixT0t73RH.Y8uQYKlnUGC38Y2A6EZw2o61T8FJIKtGu.' WHERE username = 'admin';
```

### View Audit Logs
```sql
SELECT * FROM audit_logs ORDER BY created_at DESC LIMIT 50;
```

### Check Low Stock
```sql
SELECT * FROM ingredients WHERE current_stock <= min_stock AND min_stock > 0;
```

### Add Sample Data
```sql
-- Add a product
INSERT INTO products (product_code, name, price) VALUES ('PRD999', 'Kue Ultah Coklat', 250000);

-- Add BOM for that product (resep)
INSERT INTO bom (product_id, ingredient_id, quantity) VALUES (LAST_INSERT_ID(), 1, 1);
```

## Architecture Notes

- **Entry Point**: `index.php` (front controller pattern)
- **Routing**: Config-based regex matching
- **Models**: Extend `Model` base class (PDO)
- **Controllers**: Extend `Controller` base class (session, auth, logging)
- **Views**: Plain PHP with Bootstrap layout
- **No Template Engine**: Raw PHP for simplicity
- **No ORM**: Direct PDO for performance

## Security Features

- Password hashing with `password_hash()`
- Prepared statements everywhere
- Input sanitization
- Session-based auth
- Role-based access control

## To Extend

1. Add model in `/app/Models.php`
2. Add controller in `/app/controllers/`
3. Add views in `/views/`
4. Add route in `/config/routes.php`
