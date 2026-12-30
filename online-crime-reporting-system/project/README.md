# Online Crime Reporting System

A PHP & MySQL web application for filing, tracking, and managing crime complaints.

## Folder Structure

```text
project/
├── admin/
│   ├── complaint_details.php
│   ├── dashboard.php
│   ├── manage_complaints.php
│   ├── manage_users.php
│   └── reports.php
├── assets/
│   ├── css/style.css
│   └── js/main.js
├── config/
│   └── config.php
├── database/
│   └── crime_reporting_system.sql
├── includes/
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── user/
│   ├── complaint_details.php
│   ├── dashboard.php
│   ├── file_complaint.php
│   ├── my_complaints.php
│   └── profile.php
├── index.php
├── login.php
├── logout.php
├── register.php
└── README.md
```

## Setup Instructions (XAMPP)

1. Extract the `project/` folder into your XAMPP `htdocs` directory (e.g., `C:\xampp\htdocs\project\`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) and import `database/crime_reporting_system.sql` (or run its SQL in the SQL tab).
4. Open `http://localhost/project/` in your browser.
5. **Demo Admin Login**:
   - **Email:** `admin@crime.com`
   - **Password:** `admin123`
