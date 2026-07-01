# 💊 PharmaPOS - Medical Store POS & Pharmacy Management System

<p align="center">
  <img src="https://img.shields.io/badge/PHP-Core-blue?style=for-the-badge&logo=php" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-Database-orange?style=for-the-badge&logo=mysql" alt="MySQL">
  <img src="https://img.shields.io/badge/Bootstrap-5-purple?style=for-the-badge&logo=bootstrap" alt="Bootstrap">
  <img src="https://img.shields.io/badge/jQuery-AJAX-blue?style=for-the-badge&logo=jquery" alt="jQuery">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</p>

<p align="center">
  A professional, enterprise-grade Medical Store POS & Pharmacy Management System built specifically for pharmacies in Pakistan. Supports batch-wise pricing, multi-unit selling (Box/Strip/Tablet), FEFO inventory, double-entry accounting, and complete pharmacy operations.
</p>

---

## 🎯 Key Features

### 🏪 POS / Point of Sale
- Full-screen POS interface optimized for speed
- Product grid with real-time stock, prices & quick add to cart
- Search by medicine name, barcode, generic name, or SKU
- Sell in any unit: **Box, Strip, or Tablet** with auto price calculation
- Batch-wise pricing (each batch has its own selling price)
- FEFO (First Expiry First Out) batch selection
- Multiple payment methods: Cash, Card, Credit, Split
- Hold & Recall sales
- Customer selection with credit limit enforcement
- Thermal receipt printing (80mm/58mm)
- Keyboard shortcuts for fast billing

### 💊 Batch-Wise Inventory & Pricing
- Each batch maintains its OWN purchase price and selling prices
- Same medicine can have different prices in different batches
- Automatic unit conversion (1 Box = X Strips = Y Tablets)
- Real-time stock tracking in all units
- FEFO auto-selection during sales
- Mixed batch handling when quantity spans multiple batches
- Batch-wise profit calculation using actual cost price

### 📦 Inventory Management
- Real-time stock dashboard (per medicine, branch, warehouse)
- Stock adjustments (increase/decrease with reasons)
- Inter-branch stock transfers
- Low stock alerts & near-expiry notifications
- Expired medicine auto-blocking
- Stock valuation & movement history
- Physical stock count support

### 🛒 Purchase Management
- Purchase invoice creation with batch details
- Auto-create batches with individual prices on receiving
- Auto-update inventory on purchase
- Supplier payment tracking & ledger
- Purchase returns

### 👥 Customer Management
- Customer profiles with credit limits
- Customer ledger & balance tracking
- Payment recording with accounting integration
- Loyalty points system
- Purchase history & refill reminders

### 🏢 Supplier Management
- Supplier CRUD with credit terms
- Supplier ledger (accounts payable)
- Payment tracking & history
- Outstanding balance reports

### 🔄 Sales Returns
- Return against invoice (full/partial)
- Auto inventory restoration
- Auto accounting reversal entries
- Customer balance adjustment

### 📊 Reports & Analytics
- **6 KPI Cards**: Sales, Profit, Expenses, Purchases, Returns, Net Income
- **6 Interactive Charts**: Sales Trend, Payment Methods, Category Revenue, Monthly Sales, Expense Breakdown, Top Medicines
- Daily/Weekly/Monthly/Yearly sales reports
- Medicine-wise & batch-wise profit analysis
- Cashier performance tracking
- Top customers report
- Low stock & near-expiry reports
- Export to Excel (CSV) and PDF/Print

### 💰 Accounting (Double-Entry)
- Predefined Chart of Accounts for pharmacy
- Auto journal entries on sales, purchases, payments, returns, expenses
- COGS calculated using actual batch cost price
- Trial Balance, Profit & Loss, Balance Sheet
- Accounts Receivable & Payable tracking

### 🔐 Security & Access Control
- Role-based access (Admin, Pharmacist, Cashier, Store Manager, Accountant, Inventory Manager)
- Fine-grained permissions per module
- CSRF protection on all forms
- SQL injection prevention (PDO prepared statements)
- XSS prevention (output escaping)
- Session timeout & account lockout
- Complete audit trail

### 🔔 Notifications
- Auto-generated low stock alerts
- Near-expiry & expired medicine alerts
- Supplier/customer payment reminders
- In-app notification center with bell icon

### 💾 Backup & Recovery
- One-click database backup
- PHP-based backup (no mysqldump dependency)
- Backup history & download
- Backup reminder notifications

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | PHP 8.x (Core, Functions, Ajax, PDO) |
| Database | MySQL 8.x / MariaDB |
| Frontend | HTML5, CSS3, JavaScript (ES6) |
| CSS Framework | Bootstrap 5.3 |
| JS Libraries | jQuery 3.7, DataTables, Select2, Chart.js 4, SweetAlert2 |
| Server | Apache (XAMPP/WAMP/LAMP) |
| Architecture | MVC-like (Modules, Ajax handlers, Includes) |

---

## 📁 Project Structure

```
pms/
├── config/              # Database & app configuration
│   ├── config.php       # App settings, constants
│   ├── constants.php    # System constants
│   └── database.php     # PDO connection
├── includes/            # Shared components
│   ├── init.php         # App initialization
│   ├── functions.php    # Helper functions
│   ├── header.php       # HTML header
│   ├── sidebar.php      # Navigation sidebar
│   ├── navbar.php       # Top navbar
│   └── footer.php       # Scripts & footer
├── modules/             # Feature modules
│   ├── auth/            # Login, Logout, Users, Profile
│   ├── dashboard/       # Main dashboard
│   ├── medicines/       # Medicine CRUD
│   ├── inventory/       # Stock, Adjustments, Transfers, Batches
│   ├── pos/             # POS interface, Sales list, Receipt
│   ├── purchases/       # Purchase invoices, View
│   ├── sales_returns/   # Returns management
│   ├── customers/       # Customer CRUD, Payments
│   ├── suppliers/       # Supplier CRUD
│   ├── doctors/         # Doctor management
│   ├── accounting/      # Chart of accounts, Journal entries
│   ├── expenses/        # Expense recording
│   ├── employees/       # Employee management
│   ├── reports/         # Reports & analytics
│   ├── notifications/   # Alert generation
│   ├── settings/        # Store settings, Backup
│   └── audit/           # Audit logs viewer
├── ajax/                # AJAX handlers
│   ├── pos_search.php   # Medicine search & batch lookup
│   ├── pos_sale.php     # Sale processing
│   ├── pos_held.php     # Held sales recall
│   ├── purchase_save.php# Purchase processing
│   ├── sales_return.php # Return processing
│   ├── customer_payment.php # Payment recording
│   ├── notifications.php# Notification count/list
│   └── backup.php       # Database backup
├── assets/              # Static assets
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript (app.js, pos.js, purchase.js)
│   └── img/             # Images
├── database/            # SQL files
│   ├── schema.sql       # Complete database schema (52 tables)
│   ├── seed.sql         # Default data (roles, permissions, settings)
│   └── dummy_data.sql   # Sample data for testing
├── uploads/             # File uploads
├── backups/             # Database backups
├── .htaccess            # Security & rewrite rules
├── index.php            # Main dashboard
└── README.md            # This file
```

---

## 🚀 Installation

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 / MariaDB 10.4+
- Apache with mod_rewrite enabled
- XAMPP / WAMP / LAMP stack

### Steps

1. **Clone the repository**
```bash
git clone https://github.com/Muhammad9985/pharmacy-pos.git
cd pharmacy-pos
```

2. **Copy to web root**
```bash
# For XAMPP
cp -r . /path/to/xampp/htdocs/project/pms/
```

3. **Create Database & Import Schema**
```bash
mysql -u root -e "SOURCE database/schema.sql"
mysql -u root -e "SOURCE database/seed.sql"

# Optional: Load dummy data for testing
mysql -u root -e "SOURCE database/dummy_data.sql"
```

4. **Configure Database** (if needed)
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'pharmacy_ms');
define('DB_USER', 'root');
define('DB_PASS', '');
```

5. **Set Permissions**
```bash
chmod 755 uploads/ backups/
```

6. **Access the Application**
```
http://localhost/project/pms/
```

### Default Login
| Username | Password | Role |
|----------|----------|------|
| admin | admin123 | Administrator |

---

## 📸 Screenshots

### POS Interface
- Product grid with clickable item cards
- Real-time cart with batch-wise pricing
- Customer selection & multiple payment methods

### Dashboard
- KPI cards (sales, profit, expenses)
- Recent sales & top medicines
- Quick action buttons

### Reports
- Interactive charts (Chart.js)
- Sales trend, category breakdown, monthly comparison
- Export to Excel/PDF

### Inventory
- Stock levels in all units (Box/Strip/Tablet)
- Batch-wise view with pricing details
- Low stock & expiry alerts

---

## 🔑 User Roles & Permissions

| Role | Access |
|------|--------|
| Administrator | Full system access |
| Pharmacist | Medicines, Inventory, Prescriptions |
| Cashier | POS, Sales, Customer lookup |
| Store Manager | Inventory, Purchases, Suppliers |
| Accountant | Accounting, Expenses, Reports |
| Inventory Manager | Stock, Adjustments, Transfers |

---

## 💡 Batch-Wise Pricing Example

```
Panadol 500mg:
├── Batch PAN-B001 (Exp: Jan 2027)
│   ├── Purchase Price: Rs. 140/Box
│   ├── Selling Price: Rs. 175/Box | Rs. 17.50/Strip | Rs. 1.75/Tablet
│   └── Available: 800 tablets
├── Batch PAN-B002 (Exp: Jun 2027)
│   ├── Purchase Price: Rs. 150/Box
│   ├── Selling Price: Rs. 188/Box | Rs. 18.80/Strip | Rs. 1.88/Tablet
│   └── Available: 700 tablets
└── Batch PAN-B003 (Exp: Jan 2028)
    ├── Purchase Price: Rs. 155/Box
    ├── Selling Price: Rs. 194/Box | Rs. 19.40/Strip | Rs. 1.94/Tablet
    └── Available: 500 tablets

When selling: FEFO picks PAN-B001 first (earliest expiry).
Customer pays Rs. 1.75/tablet from Batch 1 pricing.
Profit calculated using actual Rs. 1.40 cost from Batch 1.
```

---

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Developer

<p align="center">
  <strong>Muhammad Rafique</strong><br>
  Full Stack Developer | Software Engineer
</p>

<p align="center">
  <a href="https://www.linkedin.com/in/muhammad-rafique-944b05159/">
    <img src="https://img.shields.io/badge/LinkedIn-Muhammad%20Rafique-blue?style=for-the-badge&logo=linkedin" alt="LinkedIn">
  </a>
  <a href="https://github.com/Muhammad9985">
    <img src="https://img.shields.io/badge/GitHub-Muhammad9985-black?style=for-the-badge&logo=github" alt="GitHub">
  </a>
  <a href="https://mr-software.online/">
    <img src="https://img.shields.io/badge/Website-MR%20Software-green?style=for-the-badge&logo=google-chrome" alt="Website">
  </a>
</p>

---

## 🏢 Company

**MR Software** - Custom Software Development

🌐 Website: [https://mr-software.online/](https://mr-software.online/)

We specialize in:
- 🏥 Pharmacy & Healthcare Management Systems
- 🛒 POS & Retail Solutions
- 📊 ERP & Business Management Software
- 🌐 Web Application Development
- 📱 Custom Software Solutions

---

## ⭐ Support

If you find this project useful, please give it a ⭐ on GitHub!

For professional support, custom development, or deployment assistance, contact us at [MR Software](https://mr-software.online/).

---

<p align="center">
  Made with ❤️ in Pakistan 🇵🇰
</p>
