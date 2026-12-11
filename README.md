# BIT-Y3-G2-224010346-gym_system

##  Project Overview
A fully functional, dynamic **Online Gym Trainer Booking System** built using pure, vanilla web technologies. This system streamlines gym operations by allowing members to book personal trainers online, trainers to manage their sessions, and administrators to oversee the entire platform.

This project was developed as the Continuous Project for the Web Programming course (Day 1 - Day 10). It strictly follows the **Multi-tier (MVC) Architecture** and uses no external frameworks or libraries.

---

##  Technology Stack
*   **Frontend:** HTML5, CSS3,JavaScript (DOM manipulation, Fetch API/AJAX).
*   **Backend:**PHP (Object-Oriented, MVC Structure, Sessions).
*   **Database:** MySQL (3NF Schema, PK/FK constraints, PDO with Prepared Statements).
*   **No Frameworks **

---

## 🚀 Setup & Installation Guide

### 1. Database Setup & Credentials
1. Start **Apache** and **MySQL** in your local server control panel (XAMPP/WAMP).
2. Open `http://localhost/phpmyadmin`.
3. Click the **Import** tab and import the `schema.sql` file (creates the database and 5 tables).
4. Click the **Import** tab again and import the `seeds.sql` file (populates initial test data and default users).
5. **Database Credentials:** The database name is `gym_booking`. Open `config/database.php` and ensure your credentials match your local setup:
   ```php
   $host = 'localhost';
   $dbname = 'gym_booking';
   $username = 'root';
   $password = ''; // Update if you have a MySQL password
## 📁 Project Structure

```text
gym_system/
│
├── index.php                  # Front Controller / Router
├── schema.sql                 # Database schema
├── seeds.sql                  # Database test data
├── README.md                  # Project documentation
│
├── config/
│   └── database.php           # PDO Database connection (Singleton pattern)
│
├── public/                    # Presentation assets
│   ├── style.css              # Global stylesheet (Mobile Responsive)
│   ├── script.js              # JS logic (AJAX & Price Calculator)
│   └── uploads/               # Uploaded images for trainers and services
│
└── src/
    ├── Models/                # Data Tier (Database interactions)
    │   ├── User.php
    │   ├── Trainer.php
    │   ├── Service.php
    │   └── Booking.php
    │
    ├── Controllers/           # Logic Tier (Business logic & routing)
    │   ├── AuthController.php
    │   ├── HomeController.php
    │   ├── MemberController.php
    │   ├── TrainerController.php
    │   └── AdminController.php
    │
    └── Views/                 # Presentation Tier (HTML)
        ├── layout.php         # Master template (Header/Footer)
        ├── home.php
        ├── login.php
        ├── register.php
        ├── member_dashboard.php
        ├── trainer_dashboard.php
        ├── services.php
        ├── trainers.php
        └── admin/             # Admin specific views
            ├── admin_dashboard.php
            ├── admin_bookings.php
            ├── admin_trainers.php
            └── admin_services.php   
