# Inventory Management System — Software Engineering Course Prototype

**Student:** Omar Maher Atta Al-Hatto — 120231616  
**Course:** CSCI 2313 — Software Engineering, December 2026  
**Instructor:** Dr. Abdelkareem Alashqar

A framework-free PHP / MySQL academic demonstration for basic inventory management.

## Implemented use cases

- **UC-01 Manage Products:** create, list and edit products; unique codes, non-negative prices, minimum stock and optional suppliers. Initial quantity is zero; quantities cannot be edited directly.
- **UC-02 Manage Suppliers:** create, list and edit suppliers with optional phone and email.
- **UC-03 Record Stock Movement:** IN and OUT movements; positive integer amounts, product lookup, row locks, MySQL transactions, rollback on insufficient stock or errors.
- **UC-04 View Inventory:** stock counts, low stock, out of stock and product overview.

## Run on XAMPP (Windows)

1. Unzip into `C:\xampp\htdocs\omar_inventory_project`. Be sure `index.php` is immediately inside that folder (not nested inside another `omar_inventory_project` folder).
2. Start **Apache** and **MySQL** in XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin/`, click **Server** or the top-level **Import** tab, and import `database/schema.sql`. This SQL file **creates the `inventory_management` database and its three tables**; don't import it while another unrelated database is selected.
4. By default `config.php` assumes MySQL at `127.0.0.1:3306`, username `root`, and empty password (common local XAMPP settings only). Configure environment variables `INV_DB_HOST`, `INV_DB_PORT`, `INV_DB_NAME`, `INV_DB_USER`, `INV_DB_PASS` when needed. Do not publish live credentials.
5. Open `http://localhost/omar_inventory_project/index.php`.
6. **Demo:** Add Supplier → Add Product (quantity 0) → Stock Movements (IN, 12) → Stock Movements (OUT, 3) → Dashboard (quantity 9). Try OUT 999: the system should reject it with an insufficient-stock error.
7. Open phpMyAdmin database `inventory_management`, view tables `suppliers`, `products`, `stock_movements` to verify persistence.

## Automated validation tests

From `C:\xampp\htdocs\omar_inventory_project` run:

```powershell
C:\xampp\php\php.exe tests\validation_test.php
```

Ten **validation-only** unit checks; they do **not** test database writes or concurrency. Run integration and acceptance tests locally and record their actual results before reporting PASS.

## Code and design mapping

- `index.php`: InventoryDashboardPage; `products.php`: ProductsPage; `suppliers.php`: SuppliersPage; `movements.php`: StockMovementPage.
- `src/Controllers/`: ProductController, SupplierController, StockController, InventoryController.
- `src/Validators/`: ProductValidator, SupplierValidator, StockValidator.
- `src/Repositories/`: ProductRepository, SupplierRepository, StockRepository, InventoryRepository.
- `src/Database.php`: PDO connection.
- `database/schema.sql`: Product, Supplier, StockMovement entities represented by SQL tables, not declared PHP classes.
- `bootstrap.php`: form CSRF token, safe HTML escaping, sessions, header/footer helpers, dependency helpers.

## Security and limitations

**Educational prototype. No user accounts, authentication or role-based access.** Restrict use to a controlled local machine. Use fictional/synthetic supplier and product data only. No payment, purchase order, barcode, warehouse or external integrations. CSRF tokens, server-side validation and PDO prepared statements are included, but they do not make this suitable for production. Price fields are reference prices; no currency conversion or accounting is supported. Do not claim load tests or acceptance tests were performed unless you actually run them.
