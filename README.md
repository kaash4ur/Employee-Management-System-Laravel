# EMS Pro - Employee Management System

> A modern Employee Management System built with Laravel 13, PHP, MySQL, Bootstrap 5, and AdminLTE.

---

## 📖 Project Overview

EMS Pro is a web-based Employee Management System (EMS) developed as an MCA academic project.

The system helps organizations manage:

- Employees
- Departments
- Attendance
- User Accounts

The project follows the MVC (Model-View-Controller) architecture and provides authentication, CRUD operations, search, pagination, validation, and a responsive dashboard.

---

## ✨ Features

- Secure Login Authentication
- Dashboard with Live Statistics
- Department Management
- Employee Management
- Attendance Management
- Search Functionality
- Pagination
- SweetAlert Notifications
- Responsive AdminLTE Dashboard

---

## 🛠 Technology Stack

### Frontend
- HTML5
- CSS3
- Bootstrap 5
- JavaScript
- Blade Templates
- AdminLTE

### Backend
- Laravel 13
- PHP 8

### Database
- MySQL

### Development Tools
- Visual Studio Code
- Composer
- Git
- GitHub
- XAMPP

---

# 📂 Project Modules

## 🔐 Authentication
- Secure Login
- Logout
- Remember Me
- Password Reset

## 📊 Dashboard
- Welcome Panel
- Live Clock
- Employee Statistics
- Department Statistics
- Attendance Summary

## 🏢 Department Management
- Add Department
- Edit Department
- Delete Department
- Search Department
- Pagination

## 👨‍💼 Employee Management
- Add Employee
- Edit Employee
- Delete Employee
- Employee Profile
- Employee Photo Upload
- Search Employee
- Pagination

## 📅 Attendance Management
- Mark Attendance
- View Attendance Records
- Search Attendance
- Present/Absent Statistics

## 👤 User Profile
- View Profile
- Update Profile
- Change Password

---

# 📁 Project Structure

```
employee-management-system/
│
├── app/
│   ├── Http/
│   ├── Models/
│   ├── Providers/
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── seeders/
│
├── public/
│   ├── images/
│   └── css/
│
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
│
├── routes/
├── storage/
├── tests/
├── vendor/
│
├── .env
├── artisan
├── composer.json
├── package.json
└── README.md
```

---

# 💻 System Requirements

| Software | Version |
|----------|----------|
| PHP | 8.2 or Higher |
| Laravel | 13 |
| MySQL | 8.x |
| Composer | Latest |
| Node.js | Latest |
| npm | Latest |
| XAMPP | Latest |
| Visual Studio Code | Latest |

---

# ⚙️ Installation Guide

## 1. Clone the Repository

```bash
git clone https://github.com/yourusername/employee-management-system.git
```

## 2. Open Project

```bash
cd employee-management-system
```

## 3. Install PHP Dependencies

```bash
composer install
```

## 4. Install Node Packages

```bash
npm install
```

## 5. Create Environment File

```bash
copy .env.example .env
```

## 6. Generate Application Key

```bash
php artisan key:generate
```

## 7. Configure Database

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=employee_management_system
DB_USERNAME=root
DB_PASSWORD=
```

## 8. Run Database Migration

```bash
php artisan migrate
```

## 9. Run Frontend Assets

```bash
npm run dev
```

## 10. Start Laravel Server

```bash
php artisan serve
```

Open your browser and visit:

```
http://127.0.0.1:8000
```

---

# 🗄️ Database

**Database Name**

```text
employee_management_system
```

## Main Tables

| Table Name | Description |
|------------|-------------|
| users | Stores login information |
| departments | Stores department details |
| employees | Stores employee information |
| attendances | Stores employee attendance records |
| password_reset_tokens | Password reset requests |
| personal_access_tokens | API authentication tokens |


---

# 🔑 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@example.com | Your Admin Password |

> **Note:** Replace these credentials with your actual admin account before publishing the project.

---

# 📸 Application Screenshots

The following screenshots demonstrate the major modules of the system.

- Login Page
- Dashboard
- Department Management
- Employee Management
- Attendance Management
- User Profile

> Add screenshots here after uploading them to the repository.

---

# 🚀 Future Enhancements

The following features can be added in future versions:

- Leave Management System
- Payroll Management
- Email Notifications
- PDF Report Generation
- Excel Export
- Employee Performance Tracking
- Multi-Branch Support
- Role-Based Permissions
- Mobile Responsive Improvements

---

# 👨‍💻 Author

**Kashif Akhter**

**Course:** Master of Computer Applications (MCA)

**College:** RVS College of Engineering & Technology

**Project:** EMS Pro – Employee Management System

### Connect with Me

- GitHub: https://github.com/kaash4ur/Employee-Management-System-Laravel
- LinkedIn: www.linkedin.com/in/kashif-akhter-b75257299

---

# 📄 License

This project is developed for educational and learning purposes as part of an MCA academic project.

You are free to use, modify, and learn from this project for non-commercial educational purposes.

© 2026 Kashif Akhter. All Rights Reserved.



