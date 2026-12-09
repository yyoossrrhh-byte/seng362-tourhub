-- TourHub database script (MySQL / XAMPP)
-- Run this in phpMyAdmin (Import tab) or with: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS tourhub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tourhub;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE tours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    city VARCHAR(100) NOT NULL,
    duration_hours INT NOT NULL,
    price DECIMAL(8,2) NOT NULL,
    description VARCHAR(255) NOT NULL
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tour_id INT NOT NULL,
    tour_date DATE NOT NULL,
    people INT NOT NULL,
    notes VARCHAR(255) DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'booked',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tour_id) REFERENCES tours(id)
);

-- Demo tours
INSERT INTO tours (name, city, duration_hours, price, description) VALUES
('AlUla Old Town and Hegra', 'AlUla', 6, 350.00, 'Guided visit to the old town and the Hegra tombs.'),
('Edge of the World Trip', 'Riyadh', 8, 280.00, 'Day trip to the Tuwaiq escarpment with sunset view.'),
('Historical Al-Balad Walk', 'Jeddah', 3, 120.00, 'Walking tour of the old town and its coral houses.'),
('Abha Mountains and Cable Car', 'Abha', 5, 220.00, 'Mountain viewpoints and the Al-Soudah cable car.'),
('Taif Rose Farms and Souq', 'Taif', 4, 150.00, 'Rose farm visit in season and the traditional market.'),
('Al-Ahsa Oasis Tour', 'Al-Ahsa', 4, 130.00, 'Palm oasis, Al-Qarah caves and the heritage souq.'),
('Farasan Islands Boat Trip', 'Jazan', 7, 400.00, 'Boat trip, beaches and snorkeling around the islands.'),
('At-Turaif Evening Tour', 'Diriyah', 2, 90.00, 'Evening walk in the UNESCO-listed At-Turaif district.');
