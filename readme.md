# 🚀 Employee Task Manager System (ETMS)

A secure, role-based web application for managing employees, assigning tasks, tracking progress, and generating analytical reports.

Built using PHP, MySQL, and Bootstrap.

---

## 📌 Overview

Employee Task Manager System (ETMS) is designed to streamline task delegation and employee performance monitoring within an organization.

The system supports:

- Role-based authentication
- Task assignment and tracking
- Performance analytics
- CSV export functionality
- Secure session handling

---

## 🎯 Objectives

- Manage employee and user records efficiently
- Assign tasks and track progress
- Implement secure authentication and authorization
- Generate employee-wise and department-wise reports
- Provide date-range filtering for analytics
- Enable exporting reports to CSV format

---

## 🛠 Technologies Used

| Technology | Purpose |
|------------|----------|
| PHP | Backend logic |
| MySQL | Database management |
| HTML5 | Structure |
| CSS3 | Styling |
| Bootstrap | Responsive UI |
| XAMPP | Local development |
| PHP Sessions | Authentication |
| password_hash() | Password security |
| fputcsv() | CSV export |

---

## 📂 Project Structure


employee_task_manager/
│
├── index.html
├── login.php
├── signup.php
├── logout.php
├── admin.php
├── manager.php
├── employee.php
├── reports.php
├── config.php
├── functions.php
├── database.sql
│
├── assets/
│ └── style.css
│
├── includes/
│ └── footer.php
│
└── exports/


---

## 👥 System Modules

### 🔹 Admin
- Manage users
- Assign departments
- Activate / Deactivate accounts
- View performance reports
- Export reports to CSV

### 🔹 Manager
- Assign tasks
- View assigned tasks
- Track employee progress
- Monitor team performance

### 🔹 Employee
- View assigned tasks
- Update task status
- Update hours spent
- Track completion date

---

## 🗄 Database Design

### Users Table
- id
- name
- email
- password (hashed)
- role
- status

### Employees Table
- id
- user_id
- department
- manager_id
- status

### Tasks Table
- id
- employee_id
- title
- description
- status
- hours_spent
- created_at
- assigned_date
- completed_date

---

## 🔐 Security Features

- Password hashing using `password_hash()`
- Password verification using `password_verify()`
- Prepared statements (SQL Injection prevention)
- Role-based access control
- Session regeneration after login
- Secure logout session destruction
- Input sanitization
- Account activation control

---

## 📊 Reports & Export

- Employee-wise reports
- Department-wise reports
- Date-range filtering
- CSV export using `fputcsv()`

Generated CSV files are stored in the `/exports` directory.

---

## ⚙ Installation Guide

### Step 1: Clone or Download Project
Place folder inside:


C:\xampp\htdocs\


### Step 2: Start XAMPP
Start:
- Apache
- MySQL

### Step 3: Create Database
1. Open phpMyAdmin
2. Create database:

employee_task_manager

3. Import:

database.sql


### Step 4: Configure Database
Open `config.php` and ensure:


$conn = new mysqli("localhost", "root", "", "employee_task_manager");


### Step 5: Run Project
Open browser:


http://localhost/employee_task_manager/


---

## 🧪 Default Admin Setup

If creating admin manually:

1. Generate hashed password:

<?php echo password_hash("admin123", PASSWORD_DEFAULT); ?>

2. Insert into database:


INSERT INTO users (name,email,password,role,status)
VALUES ('Admin','admin@example.com
','HASH_HERE','admin','active');


---

## 🚀 Future Enhancements

- Email notifications
- Dashboard charts (Chart.js)
- JWT authentication
- REST API integration
- Mobile app version
- AI-based analytics
- Cloud deployment (AWS / Azure)
- Two-factor authentication

---

## 📌 Limitations

- No real-time notifications
- Basic UI without advanced visualization
- No mobile application
- No multi-language support

---

## 📜 License

This project is developed for educational and academic purposes.

---

## 👨‍💻 Author

Developed as part of a structured web development project using PHP and MySQL