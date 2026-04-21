CREATE DATABASE IF NOT EXISTS bus_booking_system;
USE bus_booking_system;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    organization VARCHAR(100),
    role ENUM('customer', 'admin', 'driver') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS buses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bus_number VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    amenities TEXT,
    photo VARCHAR(255),
    status ENUM('available', 'on_trip', 'maintenance') DEFAULT 'available',
    hourly_rate DECIMAL(10,2) NOT NULL
);

CREATE TABLE IF NOT EXISTS drivers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    license_number VARCHAR(50),
    status ENUM('available', 'on_trip', 'off_duty') DEFAULT 'available',
    user_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    bus_id INT NOT NULL,
    driver_id INT DEFAULT NULL,
    pickup_location VARCHAR(255) NOT NULL,
    destination VARCHAR(255) NOT NULL,
    trip_date DATE NOT NULL,
    trip_time TIME NOT NULL,
    duration_hours INT NOT NULL,
    passenger_count INT NOT NULL,
    special_requests TEXT,
    status ENUM('pending', 'approved', 'rejected', 'ongoing', 'completed', 'cancelled') DEFAULT 'pending',
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (bus_id) REFERENCES buses(id) ON DELETE CASCADE,
    FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE SET NULL
);

-- Note: The passwords below are hashed with password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO users (name, email, password, phone, role, organization) VALUES
('Admin User', 'admin@buscompany.com', '$2y$10$wN1Q/X/qXGj34Nn8T9Z43.gZ1eM15S9u1Z39T9O5lQ7cZ7uY5Y3a.', '08000000000', 'admin', 'Bus Company'),
('Ali Driver', 'driver1@buscompany.com', '$2y$10$wN1Q/X/qXGj34Nn8T9Z43.gZ1eM15S9u1Z39T9O5lQ7cZ7uY5Y3a.', '08012345678', 'driver', NULL),
('Ahmed Bello', 'driver2@buscompany.com', '$2y$10$wN1Q/X/qXGj34Nn8T9Z43.gZ1eM15S9u1Z39T9O5lQ7cZ7uY5Y3a.', '08023456789', 'driver', NULL),
('John School', 'customer@test.com', '$2y$10$wN1Q/X/qXGj34Nn8T9Z43.gZ1eM15S9u1Z39T9O5lQ7cZ7uY5Y3a.', '08034567890', 'customer', 'Springfield School');

INSERT INTO buses (bus_number, capacity, amenities, photo, status, hourly_rate) VALUES
('BUS-001', 50, 'AC, WiFi, Restroom', 'bus1.png', 'available', 85.00),
('BUS-002', 60, 'AC, TV, PA System', 'bus2.png', 'available', 95.00),
('BUS-003', 55, 'AC, WiFi, Charging Ports', 'bus3.png', 'maintenance', 90.00);

-- Assuming Ali Driver user_id is 2, and Ahmed Bello user_id is 3
INSERT INTO drivers (name, phone, license_number, status, user_id) VALUES
('Ali Musa', '08012345678', 'DL12345', 'available', 2),
('Ahmed Bello', '08023456789', 'DL67890', 'available', 3);
