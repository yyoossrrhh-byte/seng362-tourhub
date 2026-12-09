# TourHub - Local Tour Listing and Booking

SENG 362 group project (option 3: Tourism).
A small dynamic web application where visitors browse local tours and
registered users book, edit and cancel their bookings.

## Features

- Responsive front end (HTML, CSS, JavaScript validation)
- Server side in PHP with a MySQL database
- Register / log in / log out (passwords stored hashed)
- Full create / read / update / delete on the main resource (bookings)
- Public tour catalogue; bookings are private to each user

## Architecture

3-layer (MVC style):

- **Views** - `app/views/` (pages and shared layout)
- **Controllers** - `app/controllers/` + the front controller `public/index.php`
- **Models** - `app/models/` (all database access through PDO prepared statements)

```
Browser -> public/index.php (front controller)
        -> app/controllers/*  (handle the request)
        -> app/models/*       (PDO <-> MySQL)
        -> app/views/*        (HTML back to the browser)
```

## Setup (XAMPP)

1. Copy this folder into `xampp/htdocs/tourhub`.
2. Start Apache and MySQL in the XAMPP control panel.
3. Open `http://localhost/phpmyadmin`, tab **Import**, choose `database.sql`
   and press Go. This creates the `tourhub` database with the demo tours.
4. If your MySQL user/password is not `root` with an empty password, edit
   `config.php`.
5. Open `http://localhost/tourhub/public/` in the browser.

## Database script

`database.sql` creates three tables:

- `users` - registered users (email unique, password hash)
- `tours` - the tour catalogue (seeded with 8 demo tours)
- `bookings` - the bookings, linked to users and tours

## Running the tests

The test suite runs the same PHP code against a temporary SQLite database
(so it does not touch the real MySQL data):

```bash
DB_DRIVER=sqlite php tests/seed_sqlite.php
DB_DRIVER=sqlite php -S 127.0.0.1:8099 -t public &
bash tests/run_tests.sh
```

13 test cases: page loads, registration, duplicate email, wrong password,
login protection, create/read/update/delete bookings, validation rules,
price calculation and ownership checks.
