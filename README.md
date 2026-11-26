# TRAVEL 69 – Complete Bus Ticket Reservation System

![TRAVEL 69 Brand](assets/images/logo.png)

> **University Computer Science & Engineering (CSE) Project**  
> Developed with **Core PHP**, **MySQL (PDO)**, **Vanilla JavaScript**, and **Pure CSS** (No frameworks).  
> Fully compatible with **Visual Studio Code**, **XAMPP**, **Apache**, and **phpMyAdmin**.

---

## 🚌 About TRAVEL 69

**TRAVEL 69** is an independent Bangladeshi bus transportation company committed to providing punctual, safe, and luxurious passenger coach services across Bangladesh. 

This repository contains a full-stack, dynamic, and database-driven web application featuring:
- Official TRAVEL 69 brand identity (Navy `#001135`, Cyan `#00C6FE`, White `#FFFFFF`).
- Replaceable hero banner photograph (`assets/images/hero-banner.jpg`).
- Dynamic intercity route search across major Bangladeshi highways.
- Real-time graphical bus cabin seat selection interface.
- Transaction-safe booking system with unique PNR generation (`T69-XXXXXX`).
- Printable official E-Ticket with counter check-in details.
- Self-service booking cancellation with automatic seat release.
- Dedicated Administrative Dashboard with full CRUD controls for buses, routes, trips, bookings, users, and system settings.

---

## 🛠️ Technology Stack

| Component | Technology Used |
|---|---|
| **Frontend UI** | HTML5, Pure Vanilla CSS3 (Custom design system) |
| **Interactivity** | Pure Vanilla JavaScript (No jQuery or external libraries) |
| **Backend** | Core PHP (v8.0+ recommended, tested on PHP 8.2) |
| **Database** | MySQL / MariaDB (via PHP Data Objects - PDO) |
| **Development** | Visual Studio Code, XAMPP (Apache + MySQL), phpMyAdmin |

*Strictly avoids Laravel, Bootstrap, Tailwind, React, Vue, Node.js, npm, or Composer.*

---

## 📁 Project Folder Structure

```
TRAVEL-69/
│
├── index.php                 # Homepage (Hero, Search Form, Routes, Fleet, Destinations)
├── search.php                # Bus Search Results & Live Client Filtering
├── bus-details.php           # Vehicle Specifications, Features, Boarding Points
├── seat-selection.php        # Interactive Graphical Bus Seat Map
├── checkout.php              # Passenger Information & Database Transaction Booking
├── booking-success.php       # Booking Confirmation Screen with PNR
├── my-bookings.php           # Passenger Bookings History & PNR Lookup
├── ticket.php                # Printable Official E-Ticket (@media print)
├── cancel-booking.php        # Ticket Cancellation & Seat Release Handler
├── login.php                 # User & Admin Authentication
├── register.php              # New Passenger Account Registration
├── logout.php                # Safe Session Termination
├── about.php                 # Brand History, Vision & All Highway Routes
├── contact.php               # Headquarters, Station Counters & Contact Form
│
├── admin/                    # Dedicated Administrator Dashboard
│   ├── index.php             # Admin Redirect Handler
│   ├── dashboard.php         # Metric Stats Cards & Recent Reservations
│   ├── buses.php             # Bus Fleet CRUD (Add, Edit, Delete, View)
│   ├── routes.php            # Highway Routes CRUD (Add, Edit, Delete, View)
│   ├── trips.php             # Trip Schedules & Fare Management CRUD
│   ├── bookings.php          # Manage Customer Bookings, Filter & Search PNR
│   ├── users.php             # Registered User Accounts & Role Management
│   ├── settings.php          # Helpline, Email, & Cancellation Cutoff Settings
│   ├── header.php            # Admin Sidebar & Topbar Template
│   └── footer.php            # Admin Footer
│
├── includes/                 # Modular Reusable PHP Backend Code
│   ├── db.php                # PDO MySQL Database Connection
│   ├── functions.php         # Formatting, Escaping, PNR Generation, CSRF
│   ├── auth.php              # Session Auth, Role Verification & Guard Checks
│   ├── header.php            # Reusable Public Header
│   ├── navbar.php            # Navigation Bar with Cyan Active Indicators
│   └── footer.php            # Reusable Public Footer
│
├── assets/
│   ├── css/
│   │   ├── style.css         # Brand Variables, Layout, Typography, Navbar, Footer
│   │   ├── seat.css          # Bus Cabin Layout, Driver Wheel, Available/Booked Seats
│   │   ├── admin.css         # Admin Sidebar, Stat Cards, Data Tables
│   │   └── responsive.css    # Breakpoints for Mobile, Tablet & Print Styles
│   │
│   ├── js/
│   │   ├── main.js           # Mobile Navigation, Swap Cities, Date Limits
│   │   ├── search.js         # Real-time Filter by Category, Time & Fare Sorting
│   │   └── seat.js           # Graphical Seat Selection, Fare Calculation & Limits
│   │
│   └── images/
│       ├── logo.png          # Exact Uploaded Official TRAVEL 69 Logo
│       ├── logo-badge.png    # Official Badge Version
│       ├── hero-banner.jpg   # Replaceable Highway Bus Banner
│       ├── buses/            # Bus Class Photographs (Premium AC, Business, Sleeper)
│       └── destinations/     # Bangladesh Destination Photographs
│
├── database/
│   └── travel69.sql          # Full Database Schema & Realistic Sample Data
│
└── README.md                 # Complete Project Documentation & Setup Guide
```

---

## 🗄️ Database Architecture & Design

The application uses a MySQL database named **`travel69`** consisting of 7 core relational tables (and 1 configuration settings table):

```
+--------------------+       +-------------------+
|     operators      |       |      routes       |
+--------------------+       +-------------------+
| * operator_id (PK) |       | * route_id (PK)   |
|   operator_name    |       |   from_city       |
|   contact_number   |       |   to_city         |
|   email, address   |       |   distance, time  |
+---------+----------+       +---------+---------+
          |                            |
          | 1:N                        |
          v                            |
+--------------------+                 |
|       buses        |                 |
+--------------------+                 |
| * bus_id (PK)      |                 |
|   operator_id (FK) |                 |
|   bus_name, type   |                 |
|   total_seats      |                 |
|   registration_no  |                 |
+---------+----------+                 |
          |                            |
          | 1:N                        | 1:N
          +------------+  +------------+
                       |  |
                       v  v
              +--------------------+
              |       trips        |
              +--------------------+
              | * trip_id (PK)     |
              |   bus_id (FK)      |
              |   route_id (FK)    |
              |   journey_date     |
              |   departure_time   |
              |   arrival_time     |
              |   fare             |
              |   status           |
              +---------+----------+
                        |
                        | 1:N
                        v
+------------------+  +--------------------+
|      users       |  |      bookings      |
+------------------+  +--------------------+
| * user_id (PK)   |  | * booking_id (PK)  |
|   name, email    |<-|   user_id (FK)     |
|   phone, password|  |   trip_id (FK)     |
|   role           |  |   pnr (UNIQUE)     |
+------------------+  |   passenger_name   |
                      |   seats_booked     |
                      |   total_amount     |
                      |   booking_status   |
                      +---------+----------+
                                |
                                | 1:N
                                v
                      +--------------------+
                      |   booking_seats    |
                      +--------------------+
                      | * id (PK)          |
                      |   booking_id (FK)  |
                      |   trip_id (FK)     |
                      |   seat_number      |
                      |   price            |
                      | UNIQUE(trip, seat) | <-- Concurrency prevention!
                      +--------------------+
```

### Key Concurrency Feature:
Table `booking_seats` contains a composite **`UNIQUE KEY (trip_id, seat_number)`**. When multiple users attempt to book simultaneously, the database strictly prevents two active bookings for the same seat on the same trip. When a booking is cancelled, seats are safely released within a database transaction.

---

## 🚀 Setup & Installation (VS Code + XAMPP)

Follow these easy steps to run the project on your computer:

### Step 1: Copy Project Folder to XAMPP
Copy the entire **`Travel 69`** folder into the XAMPP `htdocs` directory:
```
C:\xampp\htdocs\TRAVEL-69
```

### Step 2: Start Apache and MySQL
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.

### Step 3: Import Database
1. Open your browser and go to:
   ```
   http://localhost/phpmyadmin/
   ```
2. Click on the **Import** tab at the top.
3. Choose the file:
   ```
   C:\xampp\htdocs\TRAVEL-69\database\travel69.sql
   ```
4. Click **Go** (or **Import**) at the bottom. The database `travel69` and all sample data will be created automatically.

### Step 4: Verify Database Connection
Open `includes/db.php` in **VS Code**. Default XAMPP settings are pre-configured:
```php
$db_host = 'localhost';
$db_name = 'travel69';
$db_user = 'root';
$db_pass = ''; // Default XAMPP password is empty
```

### Step 5: Launch Website
Open your web browser and visit:
```
http://localhost/TRAVEL-69/
```
*(Or if running built-in PHP server via VS Code Terminal: `php -S localhost:8000` -> open `http://localhost:8000/`)*

---

## 🔑 Demonstration Credentials

For testing and university grading:

| Role | Email | Password | Access Level |
|---|---|---|---|
| **System Administrator** | `admin@travel69.com` | `admin123` | Full Dashboard & CRUD Access |
| **Demo Passenger** | `user@travel69.com` | `user123` | Ticket Booking, History & Cancellation |
| **Guest Traveler** | *(Any name/phone)* | *(None)* | Instant booking with PNR lookup |

---

## 🔒 Security Best Practices Implemented

1. **PDO Prepared Statements**: 100% of SQL queries use bound parameters, completely preventing SQL Injection.
2. **Password Hashing**: Passwords stored using `password_hash()` with modern `BCRYPT`.
3. **Cross-Site Scripting (XSS) Prevention**: All rendered variables are sanitized with `htmlspecialchars($var, ENT_QUOTES, 'UTF-8')`.
4. **CSRF Tokens**: Form submissions generate and verify cryptographic session tokens.
5. **Database Transactions**: Booking and cancellation operations execute inside `beginTransaction()` / `commit()` blocks.
6. **Role-Based Access Control**: Pages inside `admin/` verify `is_admin()` and reject unauthorized visits.

---

## 🎓 University CSE Project Highlights

- **Code Readability**: All PHP, HTML, CSS, and JavaScript files are clean, beginner-friendly, and well-commented.
- **Bangladeshi Context**: Realistic intercity highway routes (Dhaka to Chattogram, Cox's Bazar, Sylhet, Khulna, Rajshahi, etc.), fares in BDT (`৳`), and local terminal counters.
- **Printable E-Ticket**: Browser print styling (`@media print`) formats the ticket cleanly without headers or navigation.

---

*TRAVEL 69 Paribahan Ltd. – Built for University CSE Project Demonstration.*
