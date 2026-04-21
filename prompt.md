# Prompt for AntiGravity / AI Code Generator

Copy and paste the prompt below into your AI coding tool (AntiGravity, ChatGPT, Claude, or any code generator):

---

## Complete Prompt:

```
I need you to develop a complete, working web application for a CHARTER BUS BOOKING AND MANAGEMENT SYSTEM.

## Project Overview

This is a web-based system for bus companies (like Kano Line, Gombe Line, Borno Express) to manage their charter bus bookings. The system allows customers to book buses online and admins to manage fleet, drivers, and bookings.

## Target Users:
1. CUSTOMERS - Schools, organizations, groups wanting to book buses
2. ADMIN - Bus company staff managing operations
3. DRIVERS - Bus drivers viewing assigned trips

## Core Features Required:

### Customer Features:
- Register and login
- Browse available buses (show photos, capacity, amenities)
- Search buses by date and location
- Submit booking request (pickup, destination, date, time, passengers)
- View my booking history
- Cancel booking

### Admin Features:
- Login to admin dashboard
- Dashboard with stats (pending bookings, today's trips, revenue)
- Manage buses (add, edit, delete, view)
- Manage drivers (add, edit, delete)
- View all booking requests
- Approve/reject bookings (assign bus and driver when approving)
- View reports (bookings by date, revenue summary)

### Driver Features:
- Driver login
- View assigned trips
- Update trip status (Start Trip, Complete Trip)

## Technical Requirements:

### Frontend:
- HTML5, CSS3, JavaScript
- Bootstrap 5 for responsive design
- Responsive for mobile, tablet, desktop

### Backend:
- PHP (no framework needed, plain PHP is fine)
- MySQL database

### File Structure:
```
project/
├── index.php (homepage)
├── login.php
├── register.php
├── customer/
│   ├── dashboard.php
│   ├── book_bus.php
│   ├── my_bookings.php
│   └── cancel_booking.php
├── admin/
│   ├── dashboard.php
│   ├── manage_buses.php
│   ├── manage_drivers.php
│   ├── manage_bookings.php
│   └── reports.php
├── driver/
│   ├── dashboard.php
│   └── update_trip.php
├── includes/
│   ├── config.php (database connection)
│   ├── header.php
│   ├── footer.php
│   └── functions.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
└── database.sql
```

## Database Schema:

Create a MySQL database named "bus_booking_system" with these tables:

### users table:
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- name (VARCHAR(100))
- email (VARCHAR(100), UNIQUE)
- password (VARCHAR(255))
- phone (VARCHAR(20))
- organization (VARCHAR(100))
- role (ENUM('customer','admin','driver'))
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)

### buses table:
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- bus_number (VARCHAR(50))
- capacity (INT)
- amenities (TEXT)
- photo (VARCHAR(255))
- status (ENUM('available','on_trip','maintenance'))
- hourly_rate (DECIMAL(10,2))

### drivers table:
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- name (VARCHAR(100))
- phone (VARCHAR(20))
- license_number (VARCHAR(50))
- status (ENUM('available','on_trip','off_duty'))
- user_id (INT, FOREIGN KEY REFERENCES users.id)

### bookings table:
- id (INT, PRIMARY KEY, AUTO_INCREMENT)
- customer_id (INT, FOREIGN KEY REFERENCES users.id)
- bus_id (INT, FOREIGN KEY REFERENCES buses.id)
- driver_id (INT, FOREIGN KEY REFERENCES drivers.id, NULLABLE)
- pickup_location (VARCHAR(255))
- destination (VARCHAR(255))
- trip_date (DATE)
- trip_time (TIME)
- duration_hours (INT)
- passenger_count (INT)
- special_requests (TEXT)
- status (ENUM('pending','approved','rejected','completed','cancelled'))
- total_price (DECIMAL(10,2))
- created_at (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)

## Sample Data to Insert:

Insert these sample records:

### Users (passwords should be hashed as 'password123'):
1. admin@buscompany.com, Admin User, 'admin'
2. driver1@buscompany.com, Ali Driver, 'driver'
3. customer@test.com, John School, 'customer', Springfield School

### Buses:
1. BUS-001, 50 seats, "AC, WiFi, Restroom", bus1.jpg, available, 85.00
2. BUS-002, 60 seats, "AC, TV, PA System", bus2.jpg, available, 95.00
3. BUS-003, 55 seats, "AC, WiFi, Charging Ports", bus3.jpg, maintenance, 90.00

### Drivers:
1. Ali Musa, 08012345678, DL12345, available
2. Ahmed Bello, 08023456789, DL67890, available

## Specific Requirements:

### Styling:
- Use blue and white color scheme (trustworthy, transportation theme)
- Professional, clean design
- Cards for displaying buses
- Tables for displaying bookings
- Icons from FontAwesome (free version)

### Functionality Details:

**Registration/Login:**
- All users login through same page but redirected based on role
- Passwords must be hashed

**Customer Booking Flow:**
1. Customer sees list of available buses
2. Clicks "Book Now" on a bus
3. Fills form: pickup, destination, date, time, duration, passengers
4. System calculates estimated price (duration × hourly_rate)
5. Saves booking with status "pending"

**Admin Approval Flow:**
1. Admin sees pending bookings in dashboard
2. Clicks "Review" on a booking
3. Selects bus from dropdown (if not already assigned)
4. Selects driver from dropdown
5. Clicks "Approve" - status becomes "approved"
6. Or "Reject" with reason

**Driver Flow:**
1. Driver logs in
2. Sees trips where driver_id matches their id and status = 'approved'
3. Can click "Start Trip" (updates status to 'ongoing')
4. Can click "Complete Trip" (updates status to 'completed')

**Admin Reports:**
- Show total bookings this month
- Show total revenue this month (sum of total_price for approved/completed)
- Show bookings by status (pie chart or simple bar)
- Show recent bookings list

### Security:
- Prevent SQL injection (use prepared statements or mysqli_real_escape_string)
- Prevent XSS (htmlspecialchars)
- Session-based authentication
- Redirect to login if not authenticated
- Role-based access (customers can't access admin pages)

### Responsive Design:
- Use Bootstrap 5 grid system
- Navbar collapses on mobile
- Tables scroll horizontally on mobile

## Deliverables:

Please provide:
1. Complete code for all PHP files listed in the file structure
2. Complete database.sql file with schema and sample data
3. Simple CSS customizations file
4. README with setup instructions

## Additional Notes:

- Make it SIMPLE but PROFESSIONAL looking
- This is for a final year project, so it needs to look impressive
- Focus on making all CRUD operations work
- Error handling should be user-friendly
- Use comments in code to explain logic

Please generate the complete working code now.
```

---

## Additional Tips for AntiGravity:

1. **If the code is too long for one response**, ask:
   > "Continue generating the remaining files"

2. **If you want to build gradually**, use this shorter prompt first:
   > "First, give me the database.sql file and the config.php file"

3. **For fixing errors**, copy the error and ask:
   > "Fix this error in [filename]"

4. **For missing features**, ask:
   > "Add [feature name] to the system"

---

## Quick Setup After Code is Generated:

```bash
# 1. Save all files in your project folder
# 2. Start XAMPP/WAMP/Laragon
# 3. Import database.sql into phpMyAdmin
# 4. Update config.php with your database credentials
# 5. Open browser and go to http://localhost/your-project-folder/
# 6. Login with:
#    Admin: admin@buscompany.com / password123
#    Driver: driver1@buscompany.com / password123
#    Customer: customer@test.com / password123
```

---

Would you like me to add anything to this prompt before you paste it into AntiGravity?
