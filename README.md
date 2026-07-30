# Inventory Management System

A PHP-based web application for managing product inventory with role-based access, activity logging, and expiry/batch tracking. Built with Tailwind CSS for a responsive interface.

## Features

### Standard Features

- **Product/Item Management (CRUD)** - Add, edit, delete, and view items with fields: name, SKU, category, price, quantity, and low stock threshold.
- **Search & Filter** - Find items by name, category, or SKU.
- **Dashboard & Reporting** - View total items, total inventory value, stock levels, and charts.
- **User Login** - Basic authentication to restrict access to authorized users.
- **Role-Based Access** - Two roles: Admin (full access) and Employee (limited access).

### Unique Features

- **Activity Log** - Every stock change is logged with who, what, when, and before/after quantity for full audit trail.
- **Expiry & Batch Tracking** - Tracks item batches with expiry dates. Alerts when stock is low or items are near expiry.

## Prerequisites

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
- PHP 8.2+
- MySQL 8.0+
- Modern web browser (Chrome, Firefox, Edge)

## Installation

1. Clone the repository:

   ```bash
   git clone <repository-url>
   ```

2. Move the project to the XAMPP htdocs folder:

   ```
   C:\xampp\htdocs\1st_term_proj_js
   ```

3. Start **Apache** and **MySQL** from the XAMPP Control Panel.

4. Create the database:
   - Open phpMyAdmin at [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
   - Create a new database named `inventory_system`
   - Import the file `inventory_system/inventory_system.sql`

5. Configure the database connection:
   - Edit `inventory_system/config/db.php`
   - Update the hostname, database name, username, and password if needed

6. Access the application:
   ```
   http://localhost/1st_term_proj_js/inventory_system
   ```

## Project Structure

```
1st_term_proj_js/
│   ├── index.php                  # Entry point
│   ├── inventory_system.sql       # Database schema
│   ├── classes/                   # Model classes
│   │   ├── ActivityLog.php
│   │   ├── Category.php
│   │   ├── Item.php
│   │   └── User.php
│   ├── controllers/               # Request handlers
│   │   ├── ActivityLogController.php
│   │   ├── CategoryController.php
│   │   ├── ItemController.php
│   │   └── UserController.php
│   ├── views/                     # PHP view templates
│   │   ├── layout.php
│   │   ├── header.php
│   │   ├── footer.php
│   │   ├── dashboard.php
│   │   ├── items.php
│   │   ├── categories.php
│   │   ├── users.php
│   │   └── activity_log.php
│   ├── ajax/                      # AJAX API endpoints
│   │   ├── auth.php
│   │   ├── items.php
│   │   ├── categories.php
│   │   ├── users.php
│   │   └── activity_log.php
│   ├── config/
│   │   └── db.php                 # Database configuration
│   └── public/
│       ├── assets/                # Static assets (images, fonts)
│       ├── css/
│       │   └── style.css
│       └── js/
│           ├── app.js
│           └── main.js
├── .gitignore
├── AGENTS.md
├── ARCHITECTURE.md
├── README.md
├── SPEC.md
└── TASKS.md
```

## Tech Stack

- **Backend**: PHP 8.2
- **Database**: MySQL 8.0
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **UI Framework**: Tailwind CSS v3 (Play CDN)
- **Server**: XAMPP (Apache)

## Development

### Coding Standards

- **PHP**: PSR-12
- **JavaScript**: ES6+, camelCase naming
- **CSS**: Utility-first with Tailwind CSS, supplemented by custom CSS for layout/sidebar

### Git Workflow

1. Create a feature branch from main
2. Make changes and test locally
3. Commit with descriptive messages
4. Push and create a pull request

## License

This project is licensed under the [MIT License](LICENSE).
