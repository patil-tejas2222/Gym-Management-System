# 🏋️ Gym Management System

A web-based Gym Management System built with PHP and MySQL. This system provides separate panels for Admins, Members, and Users to manage gym operations efficiently.

## 📌 Features

### Admin Panel
- Manage members and registrations
- View attendance records
- Manage gym schedules and holidays
- Google Maps integration
- Calendar view

### Members Panel
- View personal attendance
- Manage profile

### User Panel
- User registration and login
- View gym information

## 🛠️ Tech Stack

- **Frontend:** HTML, CSS, Bootstrap
- **Backend:** PHP
- **Database:** MySQL
- **Server:** Apache (WAMP/XAMPP)

## ⚙️ Installation & Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/your-username/gym-management-system.git
   ```

2. **Move to server directory**
   - Copy the project folder to `C:\wamp64\www\` (WAMP) or `htdocs\` (XAMPP)

3. **Import the Database**
   - Open **phpMyAdmin** → `http://localhost/phpmyadmin`
   - Create a new database (e.g., `gym_db`)
   - Import the `mem_db.sql` file

4. **Configure Database Connection**
   - Open the database config file in each panel and update:
     ```php
     $host = "localhost";
     $user = "root";
     $password = "";
     $database = "gym_db";
     ```

5. **Run the project**
   - Open browser and go to `http://localhost/Gym Management System/`

## 📁 Project Structure

```
Gym Management System/
├── adminpanel1/       # Admin panel (PHP)
├── memberspanel1/     # Members panel (PHP)
├── userpanel1/        # User panel (PHP)
└── mem_db.sql         # Database file
```

## 👨‍💻 Developer

- **College Project** — Gym Management System

## 📄 License

This project is for educational purposes.
