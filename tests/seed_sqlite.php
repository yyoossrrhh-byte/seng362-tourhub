<?php
// Test helper: build a fresh SQLite database with the same tables as database.sql.
// Used ONLY by the automated tests (DB_DRIVER=sqlite). The real app uses MySQL.

$dbFile = __DIR__ . '/../storage/tourhub.sqlite';
@unlink($dbFile);

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
)');

$pdo->exec('CREATE TABLE tours (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    city TEXT NOT NULL,
    duration_hours INTEGER NOT NULL,
    price REAL NOT NULL,
    description TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE bookings (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    tour_id INTEGER NOT NULL,
    tour_date TEXT NOT NULL,
    people INTEGER NOT NULL,
    notes TEXT,
    status TEXT NOT NULL DEFAULT "booked",
    created_at TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (tour_id) REFERENCES tours(id)
)');

$pdo->exec("INSERT INTO tours (name, city, duration_hours, price, description) VALUES
('AlUla Old Town and Hegra', 'AlUla', 6, 350.00, 'Guided visit to the old town and the Hegra tombs.'),
('Edge of the World Trip', 'Riyadh', 8, 280.00, 'Day trip to the Tuwaiq escarpment with sunset view.'),
('Historical Al-Balad Walk', 'Jeddah', 3, 120.00, 'Walking tour of the old town and its coral houses.'),
('Abha Mountains and Cable Car', 'Abha', 5, 220.00, 'Mountain viewpoints and the Al-Soudah cable car.'),
('Taif Rose Farms and Souq', 'Taif', 4, 150.00, 'Rose farm visit in season and the traditional market.'),
('Al-Ahsa Oasis Tour', 'Al-Ahsa', 4, 130.00, 'Palm oasis, Al-Qarah caves and the heritage souq.'),
('Farasan Islands Boat Trip', 'Jazan', 7, 400.00, 'Boat trip, beaches and snorkeling around the islands.'),
('At-Turaif Evening Tour', 'Diriyah', 2, 90.00, 'Evening walk in the UNESCO-listed At-Turaif district.')");

echo "Fresh SQLite test database ready.\n";
