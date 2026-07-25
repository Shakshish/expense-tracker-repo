# 🌸 SmartExpense — Smart Financial Management System

> **A BCA Internship Project**  
> **Designed & Developed by:** Shakshi  
> **Live Demo:** [smartexpense.online](https://smartexpense.online)

---

## 📖 Project Overview

**SmartExpense** is a responsive, web-based expense tracking application built using PHP, MySQL, CSS3 Glassmorphism, and Vanilla JavaScript. It helps users log their daily income and expenses, monitor real-time balance calculations, filter financial history, and export data as CSV reports. 

The application includes a comprehensive **Admin Panel** to manage users, monitor system-wide transaction metrics, and dynamically update dynamic footer links.

---

## ✨ Key Features

### 👤 User Module
- **PHP Session Authentication:** Secure User Registration & Password Hashing using `BCrypt`.
- **Real-Time Financial Metrics:** Automatic tracking of Total Income, Total Expenses, and Current Cash Reserve.
- **Dynamic Transaction Modal:** Reusable popup form to quickly add income or expense entries.
- **Filters & Search:** Search transaction logs by Date Range, Type (Income/Expense), or Category.
- **CSV Data Export:** One-click download of all user transaction logs for record keeping.
- **Dark & Light Mode:** Toggleable theme stored via browser LocalStorage.

### 👑 Admin Module
- **Admin Dashboard:** Platform-wide analytics including Total Registered Users, Total System Transactions, Income, and Expenses.
- **User Management:** View registered users and delete inactive or non-compliant accounts.
- **Transactions Audit:** Monitor and delete system-wide financial entries.
- **Footer CMS:** Add or delete dynamic footer navigation links without touching code.
- **Security Control:** Change admin credentials securely.

---

## 🛠️ Tech Stack & Tools

- **Frontend:** HTML5, CSS3 (Custom Glassmorphic Palette & Flexbox Grid), Vanilla JavaScript (ES6)
- **Backend:** PHP 8.x (Procedural/Modular + PDO Architecture)
- **Database:** MySQL (Prepared Statements for SQL Injection Protection)
- **Deployment:** Windows 11, VS Code, Hostinger Hosting (cPanel/MySQL), Git/GitHub

---

## 🗄️ Database Schema Summary

The project utilizes three primary tables in MySQL (`smartexpense_db`):
1. **`users`**: Manages credentials, roles (`user`/`admin`), and creation timestamps.
2. **`transactions`**: Stores entry type, category, amount, description, date, and mapped `user_id`.
3. **`footer_links`**: Stores dynamic custom navigation items managed by Admin.

---

## 🔐 Security Highlights

- **SQL Injection Prevention:** Implemented PDO Prepared Statements across all SELECT, INSERT, and DELETE operations.
- **Password Security:** Hashes plain-text passwords using `password_hash()` and validates via `password_verify()`.
- **Session Protection:** Route guards verify active `$_SESSION` parameters before loading restricted pages (`dashboard.php` / `admin/`).

---

## 📜 License & Acknowledgments

Developed by **Shakshi** as part of the BCA Internship Project submission (2026).  
*© 2026 SmartExpense. All Rights Reserved.*
