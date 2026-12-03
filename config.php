<?php
// TourHub - configuration
// Default setup is MySQL (XAMPP). For the automated tests we use SQLite,
// chosen by the DB_DRIVER environment variable.

return [
    // 'mysql' for the real app, 'sqlite' only for the test suite
    'driver'   => getenv('DB_DRIVER') ?: 'mysql',

    // MySQL (XAMPP defaults)
    'host'     => '127.0.0.1',
    'dbname'   => 'tourhub',
    'user'     => 'root',
    'pass'     => '',

    // SQLite file used by the tests
    'sqlite'   => __DIR__ . '/storage/tourhub.sqlite',
];
