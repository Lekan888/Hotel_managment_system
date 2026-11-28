# Hotel Booking and Check-In Management System

A university database project implemented with **PHP, HTML, CSS, JavaScript and MySQL**. The PHP interface connects to the existing `hotel_booking_system` MySQL database using PDO.

## Features

- Dashboard with guest, room, booking and payment summaries
- Guest directory and guest registration
- Room directory
- Booking creation and booking records
- Payment recording and payment history
- Check-in and check-out workflows
- Staff directory
- Reports: completed payments by guest and bookings by room type
- Responsive dark-themed interface

## Technology

- PHP 8+
- MySQL 8+
- PDO MySQL extension
- HTML5, CSS3 and JavaScript
- XAMPP (Apache + PHP) or another PHP-capable local server

## Local setup (Windows / XAMPP)

1. Install XAMPP and start **Apache**.
2. Keep your existing standalone MySQL Server running. If it already uses port `3306`, leave XAMPP's MySQL service stopped.
3. Copy the `app` folder into `C:\xampp\htdocs\` and rename it to `Hotel_booking_system_php` if needed.
4. In `app/config/`, copy `database.local.example.php` to `database.local.php`.
5. Edit `database.local.php` and enter your own local MySQL username and password. This local file is excluded by `.gitignore`.
6. Confirm that the database `hotel_booking_system` already exists.
7. Open `http://localhost/Hotel_booking_system_php/`.

The project does not automatically create, drop, or import database tables. It uses the existing database.

## Database and modelling files

- `database/hotel_booking_system.sql` — SQL dump of the current database, including sample records.
- `design/Hotel Booking and Check-In Management System.drawio` — editable draw.io ERD.
- `design/hotel.mwb` — MySQL Workbench model.

**Important:** The SQL dump contains `DROP TABLE` statements. Importing it into a database with tables of the same names can delete and recreate those tables. Back up your database before importing. The PHP app does not need this dump if your existing database is already set up.

## Existing schema notes

- Database: `hotel_booking_system`
- Tables: `guests`, `rooms`, `bookings`, `payments`, `check_ins`, `check_outs`, `staffs`
- The current schema uses AUTO_INCREMENT for guest, room and staff IDs. Booking, payment, check-in and check-out IDs are manually allocated by the app using `MAX(id) + 1`. This is suitable only for a single-user classroom demonstration; simultaneous writes can cause duplicate-ID conflicts.
- Booking creation currently selects rooms marked `Available`; it does not detect overlapping future date ranges.
- Check-in marks the booking `Checked-In` and room `Occupied`. Check-out marks the booking `Completed` and room `Available`.

## Security

- Never commit `config/database.local.php`, `.env`, passwords, API keys or other secrets.
- The committed `config/database.php` contains no password. It reads the ignored local configuration file or environment variables.
- If a real database password was previously committed to a public or shared repository, changing/removing the file is not enough: rotate that password and review the repository history.
- This project is intended for local academic demonstration. Before public production use, add authentication/authorization, CSRF protection, stronger validation, safe concurrent ID allocation and deployment-specific secret management.

## Project status

The Flask prototype is retained separately as a backup. This repository contains the PHP migration version and the database/design artefacts supplied for the project.
