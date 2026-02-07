-- Travel Booking System Database Schema
-- MySQL 5.7+ / MariaDB compatible

-- Create database (optional - uncomment if needed)
-- CREATE DATABASE IF NOT EXISTS travel_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE travel_booking;

-- Drop tables if they exist (for clean reinstall)
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS tours;
DROP TABLE IF EXISTS admins;

-- Admins table
CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tours table
CREATE TABLE tours (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    start_date DATE NOT NULL,
    duration_days INT NOT NULL DEFAULT 3,
    price INT UNSIGNED NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_location (location),
    INDEX idx_start_date (start_date),
    INDEX idx_price (price)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Bookings table
CREATE TABLE bookings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tour_id INT UNSIGNED NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    people INT UNSIGNED NOT NULL DEFAULT 1,
    total_amount INT UNSIGNED NOT NULL,
    status ENUM('PENDING', 'PAID', 'CANCELLED') NOT NULL DEFAULT 'PENDING',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tour_id) REFERENCES tours(id) ON DELETE CASCADE,
    INDEX idx_tour_id (tour_id),
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Data

-- Insert admin user
-- Email: admin@example.com
-- Password: admin123
-- Password hash generated using password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO admins (email, password_hash) VALUES
('admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Insert sample tours (using future dates relative to 2025)
INSERT INTO tours (title, location, start_date, duration_days, price, description) VALUES
(
    'Goa Beach Paradise',
    'Goa',
    '2025-12-15',
    5,
    15000,
    'Experience the stunning beaches of Goa with this 5-day package. Includes visits to Calangute Beach, Baga Beach, Fort Aguada, and Old Goa churches. Enjoy water sports, beach parties, and authentic Goan cuisine. Perfect for families and groups looking for a relaxing beach vacation.'
),
(
    'Manali Adventure Trek',
    'Manali',
    '2025-11-20',
    4,
    12000,
    'Explore the breathtaking Himalayan landscapes with our Manali adventure package. Trek through Solang Valley, visit Rohtang Pass, explore Hadimba Temple, and enjoy paragliding. Includes accommodation in cozy mountain resorts and traditional Himachali meals. Ideal for adventure enthusiasts.'
),
(
    'Jaipur Heritage Tour',
    'Jaipur',
    '2025-11-25',
    3,
    10000,
    'Discover the royal heritage of Rajasthan with our Jaipur tour package. Visit the magnificent Amber Fort, City Palace, Hawa Mahal, and Jantar Mantar. Experience traditional Rajasthani culture, cuisine, and handicrafts. Perfect for history lovers and cultural explorers.'
);

-- Insert sample bookings for testing
INSERT INTO bookings (tour_id, name, email, phone, people, total_amount, status) VALUES
(1, 'Rajesh Kumar', 'rajesh@example.com', '+91-9876543210', 2, 30000, 'PAID'),
(2, 'Priya Sharma', 'priya@example.com', '+91-9876543211', 3, 36000, 'PENDING'),
(3, 'Amit Patel', 'amit@example.com', '+91-9876543212', 1, 10000, 'PENDING');
