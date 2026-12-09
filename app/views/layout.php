<?php
// Shared page layout. $title and $content are set by each view.
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TourHub - browse local tours, book a date, and manage your bookings online.">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><rect width='16' height='16' rx='3' fill='%2314507a'/><path d='M8 2a4 4 0 0 1 4 4c0 3-4 8-4 8S4 9 4 6a4 4 0 0 1 4-4zm0 5.5A1.5 1.5 0 1 0 8 4.5a1.5 1.5 0 0 0 0 3z' fill='white'/></svg>">
    <title><?= e($title ?? 'TourHub') ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
    <h1 class="brand">TourHub</h1>
    <nav>
        <a href="index.php">Tours</a>
        <?php if (currentUserId()): ?>
            <a href="index.php?r=bookings">My bookings</a>
            <a href="index.php?r=logout">Log out</a>
        <?php else: ?>
            <a href="index.php?r=login">Log in</a>
            <a href="index.php?r=register">Register</a>
        <?php endif; ?>
    </nav>
</header>
<main class="page">
    <?= $content ?? '' ?>
</main>
<footer class="footer">SENG 362 group project - TourHub</footer>
<script src="assets/app.js"></script>
</body>
</html>
