# Charter Bus Booking & Management System

A professional web-based system for managing charter bus bookings, fleet, and drivers.

## Features

- **Admin Panel**: Manage buses, drivers, and process booking requests. View revenue reports.
- **Customer Portal**: Browse available fleet, submit booking requests, and track booking history.
- **Driver Portal**: View assigned trips and update trip status (Start/Complete).
- **Security**: Password hashing, session-based role access, and input sanitization.

## Setup Instructions

1. **Move Files**: Copy the project folder to your web server (e.g., `C:\xampp\htdocs\charter_bus`).
2. **Database Setup**:
   - Open **phpMyAdmin**.
   - Create a new database named `bus_booking_system`.
   - Import the `database.sql` file provided in the project root.
3. **Configuration**:
   - Open `includes/config.php`.
   - Update the database credentials (`db_user`, `db_pass`) if they differ from the defaults.
   - Adjust `BASE_URL` if you rename the project folder.
4. **Access**:
   - Open your browser and go to `http://localhost/charter_bus/`.

## Demo Credentials

- **Admin**: `admin@buscompany.com` / `password123`
- **Driver**: `driver1@buscompany.com` / `password123`
- **Customer**: `customer@test.com` / `password123`

## Technical Stack

- **Frontend**: HTML5, CSS3, Bootstrap 5, FontAwesome
- **Backend**: Plain PHP
- **Database**: MySQL
