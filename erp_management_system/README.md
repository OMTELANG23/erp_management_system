# ERP Management System (English)

A beginner-friendly PHP + MySQL ERP starter project for Laragon.

## Included modules
- Dashboard
- Employee Management (basic HR records)
- Customer Management
- Supplier Management
- Product and Stock Records
- Sales Orders
- Purchase Orders
- Expense Records
- Basic Reports (sales, purchases, expenses, low stock)
- Login / Logout

## Technology
- Frontend: HTML, CSS
- Backend: PHP (PDO)
- Database: MySQL
- Local server: Laragon

## Installation with Laragon
1. Extract this folder into `C:\laragon\www\erp_management`.
2. Open Laragon and click **Start All**.
3. Open phpMyAdmin or Laragon's database tool.
4. Import `database/erp_management.sql`.
5. Check `config/database.php`. The default Laragon MySQL settings are often `root` with an empty password; update if yours differ.
6. Visit `http://localhost/erp_management/login.php`.

## Demo login
- Username: `admin`
- Password: `password`

Change the demo password before using this project with real information.

## Important scope and safety notes
This is a starter ERP, not a complete enterprise accounting, payroll, tax, or manufacturing system. Sales and purchase entries are summary records; they do not yet post stock movements or accounting journal entries. Role names are stored, but detailed permission enforcement is not implemented. Add validation, CSRF protection, audit logs, backups, and security review before any real deployment. Do not expose this starter directly to the public internet.
